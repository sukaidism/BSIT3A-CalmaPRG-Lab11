<?php

declare(strict_types=1);

require_once __DIR__ . '/vendor/autoload.php';

use App\Support\Env;

Env::load(__DIR__ . '/.env');

$appName = Env::get('APP_NAME', 'CinemaSearch');
$algoliaAppId = Env::get('ALGOLIA_APP_ID', '');
$algoliaSearchApiKey = Env::get('ALGOLIA_SEARCH_API_KEY', '');
$algoliaIndex = Env::get('ALGOLIA_INDEX', 'movies');
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($appName, ENT_QUOTES, 'UTF-8'); ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/instantsearch.css@8.5.1/themes/satellite-min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="topbar">
        <div class="topbar-inner">
            <div class="brand"><?php echo htmlspecialchars($appName, ENT_QUOTES, 'UTF-8'); ?></div>
            <div class="search-wrap">
                <div id="searchbox"></div>
            </div>
            <div class="top-actions">
                <span class="badge">FN</span>
            </div>
        </div>
    </header>

    <main class="layout">
        <section class="content full-width">
            <div class="content-head">
                <h1>Discover New Movies</h1>
                <div id="stats"></div>
            </div>

            <section class="filters-inline">
                <div id="genre-list" class="chip-filter"></div>
                <div class="meta-filters">
                    <span class="year-label">Year Released</span>
                    <div id="year-list"></div>
                </div>
            </section>

            <div id="hits"></div>
            <div id="pagination"></div>
        </section>
    </main>

    <script>
        window.APP_CONFIG = {
            appId: <?php echo json_encode($algoliaAppId); ?>,
            searchApiKey: <?php echo json_encode($algoliaSearchApiKey); ?>,
            indexName: <?php echo json_encode($algoliaIndex); ?>
        };
    </script>
    <script src="https://cdn.jsdelivr.net/npm/algoliasearch@4.24.0/dist/algoliasearch-lite.umd.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/instantsearch.js@4.75.5"></script>
    <script src="script.js"></script>
</body>
</html>
