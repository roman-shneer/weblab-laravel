# Laboratory Experiment Record Platform

A web application for recording laboratory experiments as user-owned task entries grouped by experiment number. It also manages related print records and images, supports JSON import/export, and provides administrator tools for user roles, image storage, and quotas.

## Technology

| Area | Stack |
| --- | --- |
| Backend | PHP 8.2+, Laravel 12 |
| Database | MongoDB with `mongodb/laravel-mongodb` |
| Frontend | Inertia, Vue 3, TypeScript, Vite |
| Styling | Tailwind CSS |
| Authorization | Spatie Laravel Permission |
| Local infrastructure | Docker Compose |

## Features

- Create and edit experiment task records, associate them with experiment numbers, and search grouped records by experiment number, title, status, source, and date.
- Link print records to tasks and organize print records using their `parents` field.
- Upload print images, store them under Laravel's public local storage, and track per-user disk usage against a configurable quota.
- Import and export task and print data through JSON files.
- Register, sign in, sign out, and request or complete password resets through Laravel's session-based authentication flow.
- Provide an administrator page for user roles and quotas, viewing unregistered user images, and deleting images.

## Architecture

The Vue client uses Inertia to communicate with Laravel routes and controllers. Domain services coordinate MongoDB repositories and local image storage; authentication and application sessions use Laravel's web session flow.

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

See [docs/ARCHITECTURE.md](docs/ARCHITECTURE.md) for the data model, authentication flow, and component details.

## Quick start

1. Copy the environment template and install dependencies:

   ```powershell
   if (-not (Test-Path .env)) { Copy-Item .env.example .env }
   composer install
   npm ci
   php artisan key:generate
   ```

2. Start MongoDB with Docker Compose:

   ```powershell
   docker compose up -d mongodb
   ```

3. Prepare the database:

   ```powershell
   php artisan migrate --seed
   ```

4. Start the Laravel app and Vite in separate terminals:

   ```powershell
   php artisan serve
   ```

   ```powershell
   npm run dev
   ```

Compose publishes MongoDB on port `27017`. The Laravel development server uses port `8000`.

## API

The routes use session authentication rather than a stateless token API. `routes/web.php` includes `routes/api.php` directly, so most data routes do not have an `/api` prefix. See [docs/API.md](docs/API.md) for routes, access requirements, request fields, and response examples.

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
mongo/                    MongoDB initialization scripts and seed JSON
tests/                    PHPUnit feature and unit tests
docs/                     Architecture and API references
```

## Testing

```powershell
composer test
php artisan test
npm run ts-check
npm run build
```
