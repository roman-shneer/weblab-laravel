# Laboratory Experiment Record Platform

This web application records laboratory experiments as user-owned task entries and groups them by experiment number. It also manages related print records with images, imports and exports records, and provides administrator tools for user roles, image storage, and quotas.

## Technology

| Area | Technology | Version or repository configuration |
| --- | --- | --- |
| Runtime | PHP | `^8.2` in `composer.json`; the standalone Apache image uses `php:8.4-apache` |
| Backend | Laravel | `^12.0` |
| Database | MongoDB | `mongodb/laravel-mongodb ^5.5`; `Dockerfile.mongo` uses the unpinned `mongo:latest` image |
| SQL compatibility | MySQL/MariaDB and SQLite | Laravel connection definitions exist; the commented Compose example uses MariaDB `10.4` |
| Frontend | Inertia Laravel / Inertia Vue | `^2.0` / `^2.0.8` |
| Frontend | Vue, TypeScript, Vite | `^3.2.37`, `^5.8.3`, `^6.4.1` |
| UI and build | Tailwind CSS, Bootstrap, Sass | `^4.0.0`, `^5.2.3`, `^1.56.1` |
| Authorization | Spatie Laravel Permission | `^6.23` |
| Cache/queue option | Redis | Laravel connection configuration only; no Redis version or service is declared |
| Containers | Docker Compose | `compose.yaml` defines MongoDB only and publishes port `27017`; it does not define an app or Redis service |

Other direct Composer requirements are Laravel Tinker (`^2.10.1`), Laravel UI (`^4.6`), and Ziggy (`^2.5`). Development requirements are Debugbar (`^3.16`), Faker (`^1.23`), Pail (`^1.2.2`), Pint (`^1.13`), Sail (`^1.41`), Mockery (`^1.6`), Collision (`^8.6`), and PHPUnit (`^11.5.3`). The frontend also declares Axios (`^1.8.2`), Bootstrap (`^5.2.3`), Driver.js (`^1.4.0`), the MongoDB Node driver (`^7.0.0`), Sass (`^1.56.1`), Vue Router (`^4.5.1`), and `vue-tsc` (`^2.2.10`). See [`composer.json`](composer.json) and [`package.json`](package.json) for all direct dependencies.

Redis connection settings exist in Laravel configuration, but the example environment selects database-backed cache and queues. No Redis service or Redis PHP client is configured by Compose. The Dockerfile's PHP image installs `pdo_mysql`, but that does not make MySQL the Compose database.

## Features

- Create and edit experiment task records, associate them with experiment numbers, and search grouped records by experiment number, title, status, source, and date.
- Link print records to tasks and organize print records using their `parents` field.
- Upload print images, store them under Laravel's public local storage, and track per-user disk usage against a configurable quota.
- Import and export task and print data through JSON files.
- Register, sign in, sign out, and request or complete password resets through Laravel's session-based authentication flow.
- Provide an administrator page for user roles and quotas, viewing unregistered user images, and deleting images.
- The experiment pages read a status-list value from the `MIX_EXPERIMENT_STATUSES` environment setting.

## Architecture

The browser uses Vue with Inertia. Laravel routes and controllers delegate domain work to services and MongoDB-backed repositories. Image bytes are stored on the local public filesystem; MongoDB stores their relative paths. The sample configuration uses database-backed sessions, cache, and queues.

```mermaid
flowchart LR
    Browser["Browser: Vue + Inertia"] --> Routes["Laravel web routes"]
    Routes --> Controllers["Controllers"]
    Controllers --> Domain["Domain services"]
    Domain --> Repositories["MongoDB repositories / Eloquent models"]
    Repositories --> MongoDB["MongoDB"]
    Controllers --> Images["Image service"]
    Images --> Storage["Local public storage"]
    Laravel["Laravel runtime"] --> Sessions["Custom database session handler"]
    Sessions --> MongoDB
    Laravel --> Queue["Database queue configuration"]
    Laravel --> Mail["Laravel mailer; sample uses log transport"]
```

See [docs/ARCHITECTURE.md](docs/ARCHITECTURE.md) for the data model, authentication flow, and repository-specific setup caveats.

## Quick start

### Current repository limitations

The checked-in Compose configuration is not currently a clean-clone quick start:

- The only Compose service is `mongodb`; it has no application container. Its build uses `Dockerfile.mongo`, which copies several JSON files that are not present in the repository (only `mongo/data/roles.json` is present).
- The standalone `Dockerfile` also references `docker-files/xdebug.ini`, which is absent.
- Migrations include duplicate `Schema::create` definitions for `roles`, `sessions`, and `cache`. Reconcile those definitions before relying on a fresh migration.

These are repository-state observations, not tested workarounds. In particular, `docker compose up` and fresh database migration are not claimed to succeed as-is.

### Intended local workflow

Use PowerShell from the repository root:

```powershell
if (-not (Test-Path .env)) { Copy-Item .env.example .env }
composer install
npm ci
php artisan key:generate
```

Configure the local `.env` to match the MongoDB instance you use. The current Compose command and published database port are:

```powershell
docker compose -f compose.yaml up -d mongodb
```

The command above currently encounters the missing `Dockerfile.mongo` build inputs described above. Once the Docker build inputs and duplicate migrations are reconciled, the migration and seeder commands are:

```powershell
php artisan migrate
php artisan db:seed
```

`DatabaseSeeder` calls all project seeders. In the current tree, the user seeder creates two demonstration users and the roles seeder creates the `admin` role; the task, print, setting, and role-assignment seeders are empty. The seeders do not assign an administrator to a user.

The Compose file publishes MongoDB on host port `27017`. It does not publish an application port. To run the app from the host after the database and migrations are ready, start these in separate terminals:

```powershell
npm run dev
php artisan serve
```

Laravel's development server defaults to port `8000`; Vite's development server uses its configured default. The standalone Dockerfile exposes port `80`, but it is not wired into `compose.yaml`.

## API

The routes are session-authenticated web routes, not a stateless token API. Notably, `routes/web.php` includes `routes/api.php` directly, so most paths have no `/api` prefix. See [docs/API.md](docs/API.md) for every route, access requirements, request fields, and representative response shapes.

## Project structure

```text
app/
  Domain/                 Services, repository contracts, DTOs, and infrastructure
  Http/Controllers/       Page and request handlers
  Http/Requests/          Form request validation
  Http/Middleware/        Administrator and Inertia middleware
  Models/                 MongoDB-backed Eloquent models
  Providers/              Event and session provider registration
  Session/                MongoDB-compatible session handler
database/
  migrations/             MongoDB/Laravel schema definitions
  seeders/                DatabaseSeeder and feature seeders
resources/
  js/Pages/               Inertia/Vue pages
  js/components/          Vue forms and reusable UI
routes/                   Web and included data routes
mongo/                    MongoDB initialization scripts and available seed JSON
tests/                    PHPUnit feature and unit tests
docs/                     Architecture and API references
```

Business services live under `app/Domain`; this repository does not contain an `app/Services` directory.

## Testing

PHP tests are configured in `phpunit.xml` and use the `mongodb_test` connection with the `weblab_test` database. Feature tests also expect seeded demonstration users and an available MongoDB test instance.

```powershell
composer test
# or
php artisan test
npm run ts-check
npm run build
```

Create and configure local test environment values as needed; do not commit `.env` or `.env.testing`.
