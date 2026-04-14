<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

final class Movie
{
    public function __construct(private PDO $pdo)
    {
    }

    public function paginate(int $limit, int $offset): array
    {
        $stmt = $this->pdo->prepare("
            SELECT id, release_date, title, overview, vote_average, original_language, genre, poster_url
            FROM moviedb
            ORDER BY id ASC
            LIMIT :limit OFFSET :offset
        ");
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public static function toAlgoliaRecord(array $row): array
    {
        $releaseYear = null;
        if (!empty($row['release_date']) && preg_match('/^\d{4}/', (string) $row['release_date']) === 1) {
            $releaseYear = (int) substr((string) $row['release_date'], 0, 4);
        }

        $genres = [];
        if (!empty($row['genre'])) {
            $genres = array_values(array_filter(array_map('trim', explode(',', (string) $row['genre']))));
        }

        return [
            'objectID' => (string) $row['id'],
            'id' => (int) $row['id'],
            'release_date' => $row['release_date'],
            'release_year' => $releaseYear,
            'title' => $row['title'],
            'overview' => $row['overview'],
            'vote_average' => (float) $row['vote_average'],
            'original_language' => $row['original_language'],
            'genre' => $genres,
            'poster_url' => $row['poster_url'],
        ];
    }
}
