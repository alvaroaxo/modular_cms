## Modular CMS – Media & Article Module (Challenge)

- Media domain, repositories, and services are under `app/Modules/Media`.
- Article domain and media resolver live under `app/Modules/Article`.
- Service bindings are configured in `app/Providers/MediaServiceProvider.php` and enabled via `bootstrap/providers.php`.
- Configuration for media types and repository path is in `config/media.php`.

### Setup

Requirements:

- PHP 8.2+
- Composer
- Node.js 18+ and npm (for Vite/dev UI tooling)

Steps (local dev):

1) Install PHP dependencies

```
composer install
```

2) Environment file

```
cp .env.example .env
php artisan key:generate
```

3) Database (SQLite example)

```
touch database/database.sqlite
php artisan migrate
```

4) Choose Media repository driver (optional)

- JSON file (default): no extra setup. Data stored at `storage/app/media.json`.
- SQLite: set in `.env`:

```
MEDIA_REPOSITORY=sqlite
MEDIA_SQLITE_PATH=storage/app/media.sqlite
```

Then create the file if it does not exist:

```
touch storage/app/media.sqlite
```

### Supported Media Fields

- `uuid`, `type`, `title`, `description`, `source_url`, `uploaded_at`, `metadata` (array)

### Artisan Commands

- `php artisan media:upload --type=image --title="Cover" --description="..." --source="https://..." --metadata='{"tag":"hero"}'`
- `php artisan media:enrich {uuid}`
- `php artisan media:search --type=image --title=Cover`
- `php artisan article:show --headline="Hello" --content="..." --images=uuid1,uuid2 --attachments='{"video":["uuid3"],"audio":["uuid4"]}'`

Media entries are persisted to a JSON file at `storage/app/media.json` (configurable via `MEDIA_JSON_PATH`).

To use SQLite instead, set the driver and path in your environment:

```
MEDIA_REPOSITORY=sqlite
MEDIA_SQLITE_PATH=storage/app/media.sqlite
```

### Repository Drivers

- Driver selection via env/config: set `MEDIA_REPOSITORY` to `json_file` (default) or `sqlite`.
- Paths:
  - JSON: `MEDIA_JSON_PATH` (default `storage/app/media.json`)
  - SQLite: `MEDIA_SQLITE_PATH` (default `storage/app/media.sqlite`)
 

### Tests

Run unit tests:

```
php artisan test --testsuite=Unit
```

Covered areas:

- Media storage and validation
- Metadata enrichment
- Article media resolution
