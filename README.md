# Movieit — Lab 11

A movie search UI powered by [Algolia InstantSearch](https://www.algolia.com/doc/guides/building-search-ui/what-is-instantsearch/js/). The PHP side syncs records from a MySQL database into an Algolia index; the frontend queries that index directly using a search-only API key.

## Live Demo

GitHub Pages: `https://<your-username>.github.io/<repo-name>/`

> GitHub Pages is static hosting, so it serves `index.html` (not `index.php`). Only the read-only search UI runs there.

## Requirements

- PHP 8.1+
- [Composer](https://getcomposer.org/)
- MySQL (via XAMPP or standalone)
- An [Algolia](https://www.algolia.com/) account (free tier is fine)

## Setup

### 1. Clone the repo

```bash
git clone https://github.com/<your-username>/<repo-name>.git
cd <repo-name>
```

### 2. Install PHP dependencies

The `vendor/` folder is **not** committed. Install it with Composer:

```bash
composer install
```

### 3. Configure environment variables

Copy `.env.example` to `.env` and fill in your values:

```bash
cp .env.example .env
```

Edit `.env`:

```
APP_NAME="Movieit"
APP_ENV=local
APP_DEBUG=true

DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=movies_db
DB_USERNAME=root
DB_PASSWORD=

ALGOLIA_APP_ID=your_app_id
ALGOLIA_WRITE_API_KEY=your_admin_key
ALGOLIA_SEARCH_API_KEY=your_search_only_key
ALGOLIA_INDEX=movies
```

You can find these keys in your Algolia dashboard under **Settings → API Keys**.

### 4. Set up the database

The SQL dump used by this project comes from [bocaletto-luca/Movies-Database](https://github.com/bocaletto-luca/Movies-Database).

1. Start MySQL (e.g., through the XAMPP control panel).
2. Create a database named `movies_db`.
3. Download the `.sql` file from the [Movies-Database repo](https://github.com/bocaletto-luca/Movies-Database) and import it, e.g.:
   - **phpMyAdmin**: select `movies_db` → **Import** → choose the `.sql` file → **Go**.
   - **CLI**: `mysql -u root movies_db < path/to/movies.sql`

### 5. Sync MySQL data into Algolia

Run once (and re-run whenever the DB changes):

```bash
php sync.php
```

This uses the **write** API key to push records from MySQL into the Algolia index and configure `searchableAttributes` and `attributesForFaceting`.

### 6. Run the app locally

Place the project inside `htdocs/` (XAMPP), start Apache, then open:

```
http://localhost/<folder-name>/index.php
```

Or use PHP's built-in server:

```bash
php -S localhost:8000
```

Then visit `http://localhost:8000/index.php`.

## Deploying to GitHub Pages

`index.html` is a static version of the UI for GitHub Pages. Before deploying:

1. Open `index.html` and update `window.APP_CONFIG` with your **search-only** key and index name.
2. In the Algolia dashboard, restrict the search-only key:
   - **Allowed referrers**: `https://<your-username>.github.io/*`
   - **Allowed indices**: `movies`
3. Push to GitHub and enable Pages (Settings → Pages → deploy from `main` branch, root).

> Never commit the `ALGOLIA_WRITE_API_KEY`. The search-only key is safe to expose in the browser when restricted by referrer.

## Project Structure

```
.
├── index.php          # PHP entry point (local dev)
├── index.html         # Static entry point (GitHub Pages)
├── script.js          # InstantSearch widgets + UI logic
├── style.css          # Custom styling
├── sync.php           # MySQL → Algolia sync script
├── config.php         # PDO / config bootstrap
├── src/               # App\Support\Env, App\Models, etc.
├── composer.json
└── .env.example
```

## Notes

- `.env` and `vendor/` are gitignored.
- Only the **search-only** API key is ever used client-side; all write operations happen server-side in `sync.php`.
