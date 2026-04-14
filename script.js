const config = window.APP_CONFIG || {};

if (!config.appId || !config.searchApiKey || !config.indexName) {
    throw new Error("Missing Algolia config. Set ALGOLIA_APP_ID, ALGOLIA_SEARCH_API_KEY, and ALGOLIA_INDEX in .env.");
}

const searchClient = algoliasearch(config.appId, config.searchApiKey);

const search = instantsearch({
    indexName: config.indexName,
    searchClient: searchClient,
});

search.addWidgets([
    instantsearch.widgets.searchBox({
        container: "#searchbox",
        placeholder: "Search movies...",
        showReset: true,
        showSubmit: true,
    }),

    instantsearch.widgets.stats({
        container: "#stats",
        templates: {
            text({ nbHits, query }) {
                if (!query) {
                    return `${nbHits} movies available`;
                }
                return `${nbHits} result(s) for "${query}"`;
            },
        },
    }),

    instantsearch.widgets.refinementList({
        container: "#genre-list",
        attribute: "genre",
        limit: 10,
        searchable: false,
        sortBy: ["name:asc"],
    }),

    instantsearch.widgets.menuSelect({
        container: "#year-list",
        attribute: "release_year",
        sortBy: ["name:desc"],
        templates: {
            defaultOption: "All years",
        },
    }),

    instantsearch.widgets.hits({
        container: "#hits",
        templates: {
            empty(results, { html }) {
                return html`No movies found for "<strong>${results.query}</strong>".`;
            },
            item(hit, { html, components }) {
                const poster = hit.poster_url || "https://via.placeholder.com/400x600?text=No+Image";
                const genre = hit.genre || "Unknown";
                const rating = hit.vote_average !== undefined && hit.vote_average !== null
                    ? Number(hit.vote_average).toFixed(1)
                    : "N/A";

                return html`
                    <article class="movie-card">
                        <img class="movie-poster" src="${poster}" alt="${hit.title || "Movie poster"}" loading="lazy" />
                        <div class="movie-meta">
                            <h3 class="movie-title">${components.Highlight({ hit, attribute: "title" })}</h3>
                            <div class="meta-row">
                                <span>${genre}</span>
                                <span class="movie-rating"><i class="fa-solid fa-star" aria-hidden="true"></i> ${rating}</span>
                            </div>
                            <p class="movie-overview">${components.Snippet({ hit, attribute: "overview" })}</p>
                        </div>
                    </article>
                `;
            },
        },
    }),

    instantsearch.widgets.pagination({
        container: "#pagination",
        totalPages: 20,
        padding: 2,
    }),
]);

search.start();
