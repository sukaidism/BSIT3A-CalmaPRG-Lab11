<?php

require_once __DIR__ . '/vendor/autoload.php';
$config = require __DIR__ . '/config.php';

use Algolia\AlgoliaSearch\Api\SearchClient;
use App\Support\Env;

$pdo = $config['pdo'];

// This will create a client to connect to Algolia
$client = SearchClient::create(
    Env::get('ALGOLIA_APP_ID'),
    Env::get('ALGOLIA_WRITE_API_KEY')
);

$indexName = Env::get('ALGOLIA_INDEX', 'index_name');
$batchSize = 500;
$offset = 0;
$totalSent = 0;

// You need to Ensure Algolia knows which attributes can be used as filters/facets.
$client->setSettings($indexName, [
    'searchableAttributes' => ['title', 'overview', 'genre'],
    'attributesForFaceting' => ['searchable(genre)', 'release_year'],
]);

while (true) {
    // This will fetch a batch of records from the MySQL database
    $stmt = $pdo->prepare("
        SELECT id, release_date, title, overview, vote_average, original_language, genre, poster_url
        FROM moviedb
        ORDER BY id ASC
        LIMIT :limit OFFSET :offset
    ");
    $stmt->bindValue(':limit', $batchSize, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();

    $rows = $stmt->fetchAll();

    if (count($rows) === 0) {
        break;
    }

    // This will transform the data from movies to the format required by Algolia
    $records = array_map(function ($row) {
        $releaseYear = null;
        if (!empty($row['release_date']) && preg_match('/^\d{4}/', (string) $row['release_date']) === 1) {
            $releaseYear = (int) substr((string) $row['release_date'], 0, 4);
        }

        $genres = [];
        if (!empty($row['genre'])) {
            $genres = array_values(array_filter(array_map('trim', explode(',', (string) $row['genre']))));
        }

        return [
            'objectID' => (string)$row['id'], // required unique id for Algolia
            'id' => (int)$row['id'],
            'release_date' => $row['release_date'],
            'release_year' => $releaseYear,
            'title' => $row['title'],
            'overview' => $row['overview'],
            'vote_average' => (float)$row['vote_average'],
            'original_language' => $row['original_language'],
            'genre' => $genres,
            'poster_url' => $row['poster_url'],
        ];
    }, $rows);

    // This will push the records from movies by batch to Algolia
    $client->saveObjects($indexName, $records);

    $totalSent += count($records);
    $offset += $batchSize;

    echo "Synced {$totalSent} records...\n";
}

echo "Done. Total synced: {$totalSent}\n";