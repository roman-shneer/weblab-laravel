# Architecture

## System overview

The application is a Laravel web application with a Vue/Inertia browser client. `routes/web.php` serves Inertia pages and includes `routes/api.php`; the latter's endpoints therefore run in the web/session context rather than as an independently registered stateless API.

```mermaid
flowchart LR
    Client["Browser<br/>Vue + TypeScript"] -->|HTTP / Inertia| Web["Laravel web middleware and routes"]
    Web --> Controllers["HTTP controllers"]
    Controllers --> Services["app/Domain services"]
    Services --> Repositories["Domain infrastructure repositories"]
    Repositories --> Models["MongoDB Laravel Eloquent models"]
    Models --> Mongo["MongoDB"]
    Controllers --> Images["ImageService"]
    Images --> LocalFiles["storage/app/public/images"]
    LocalFiles --> PublicLink["public/storage link"]
    Web --> SessionProvider["SessionServiceProvider"]
    SessionProvider --> SessionHandler["MongoSessionHandler"]
    SessionHandler --> Mongo
    Web --> Cache["Laravel cache configuration"]
    Cache --> Mongo
    Web --> Queue["Laravel queue configuration"]
    Queue --> Mongo
    Web --> Mail["Laravel mailer"]
    Mail -. "sample environment: log transport" .-> Logs["Application logs"]
```

The example environment selects MongoDB, database-backed sessions, database-backed cache, database-backed queues, and the log mailer. The session provider replaces Laravel's `database` session driver with `MongoSessionHandler`, which reads session payloads from the configured database connection and decodes the stored payload.

`compose.yaml` defines only a MongoDB container and maps port `27017`. It does not define the Laravel app, a Redis service, or a mail service. Redis appears in Laravel's configuration but is not selected by the example environment and is not provisioned by Compose. MySQL/MariaDB connections exist in `config/database.php`, and the separate PHP Dockerfile installs `pdo_mysql`; the corresponding MariaDB Compose service is commented out.

## Application layers

### Routes and controllers

- `routes/web.php` renders the `Home`, `TipsPrints`, `TipsExperiments`, `Experiments`, `Prints`, `Admin`, and `ResetPassword` Inertia pages. Authenticated and administrator pages are grouped with middleware.
- `routes/api.php` declares the task, print, and administrator data operations. `web.php` includes this file directly.
- `ExperimentsController` delegates task reads, grouping, writes, import, export, and deletion to `TaskService`.
- `PrintsController` coordinates `ImprintService`, `ImageService`, and `UserService` for print CRUD, imports, image quota checks, and image cleanup.
- `AdminController` uses user, image, and print services for administrator operations.
- `AuthController` uses Laravel's session authentication, validation, hashing, and password broker.

Most data controllers derive the user scope from the authenticated session through `Controller::uid()`. An administrator may supply `test_user_session` to act against another user's data; this is also used by the administrator UI's test-session controls.

### Domain services and repositories

Domain code is under `app/Domain`, not `app/Services`.

- `TaskService` converts request data into task domain objects and delegates reads/writes to `TaskRepository`. The repository performs MongoDB queries and aggregation, including grouping records by `exp_number`.
- `ImprintService` creates print domain objects and delegates MongoDB persistence to `ImprintRepository`.
- `UserService` resolves the current role and quota, and coordinates `UserRepository` and `ImageService`.
- `ImageService` validates base64 image data, calculates disk usage and quota, and delegates filesystem operations to `ImageRepository`.
- Repository interfaces are present, but the services construct/inject concrete repository classes. `AppServiceProvider` does not register interface bindings.

### Providers and events

`bootstrap/providers.php` registers `AppServiceProvider`, `EventServiceProvider`, `SessionServiceProvider`, and the MongoDB Laravel service provider.

`EventServiceProvider` maps `ImageChanged` to `ImageSave`. The image service emits this event when saving a new image or replacing one; the listener stores the new image and removes a replaced image through the image repository. Images are kept in local public storage rather than in MongoDB documents.

## Data model

The application models use the MongoDB Laravel Eloquent driver. Collections and their links below describe application-level relations; they should not be read as proof of relational foreign-key enforcement.

```mermaid
erDiagram
    USERS ||--o{ TASKS : owns
    USERS ||--o{ PRINTS : owns
    USERS ||--o{ SETTINGS : has
    USERS ||--o{ ROLE_USER : assigned
    ROLES ||--o{ ROLE_USER : assigned
    TASKS ||--o{ PRINTS : associated_by_task_id
```

| Collection/table | Main fields and purpose |
| --- | --- |
| `users` | User name, unique email, password hash, verification timestamp, and remember token. `User` is a MongoDB-authenticatable model. |
| `tasks` | User-owned experiment entries: `exp_number`, title, description, status, source, user ID, and timestamps. The application groups multiple entries by `exp_number`. |
| `prints` | User-owned print/image metadata: title, description, date, photo path, parents, task ID, and experiment number. `Prints::task()` belongs to `Task`; `Task::prints()` is the inverse relation. |
| `roles` and `role_user` | Custom role records and user-role assignments. `RoleUser` relates a user to a role. |
| `settings` | User-specific key/value settings. `user_quota` is read by `UserService`; the default application quota is 10 MB when no setting is present. |
| `sessions` | Session records used by the custom database session handler. |
| `permissions`, `model_has_permissions`, `model_has_roles`, `role_has_permissions` | Tables/collections declared by the Spatie permission migration. |
| `password_reset_tokens`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs` | Laravel framework persistence declared by the standard migrations. |

### Migration caveat

There are repeated schema declarations for `roles`, `sessions`, and `cache`: the standard or Spatie migrations create these names, and project-specific migrations create them again. Reconcile these definitions before relying on a fresh `php artisan migrate`. The repository also contains SQL-oriented migration definitions alongside MongoDB-specific schema builders; the MongoDB driver is the configured primary connection.

## Authentication and authorization

- The default guard is Laravel's `web` session guard and its user provider is `App\Models\User`.
- `AuthController` validates credentials, calls `Auth::attempt`, regenerates the session after login, and invalidates it on logout. Password reset uses Laravel's password broker. The sample mail transport is `log`, so it does not configure a real mail delivery provider.
- Authenticated routes use the `auth` middleware. POST requests are handled in the web middleware context and are subject to Laravel's CSRF protection except for the configured `stripe/*`, `login`, and `register` patterns.
- `AdminRequests` checks that `UserService::getRole()` returns `admin`; otherwise it redirects to `/` with a flash message.
- `RolesSeeder` creates a role named `admin`. `RoleUserSeeder` is empty in the current tree, so the seeder set does not assign that role to any user. `UserSeeder` creates two demonstration users but does not set their passwords.
- The `User` model also uses Spatie's `HasRoles` trait, and Spatie middleware aliases and schema are configured. The current administrator route gate is the project's `admin.requests` middleware and its `role_user` lookup.

## Technical choices visible in the code

- MongoDB is selected through `DB_CONNECTION=mongodb`; repositories convert user and record IDs to BSON `ObjectId` values before querying.
- Experiment records are grouped by `exp_number` with a MongoDB aggregation pipeline. Filters include title, status, source, and date.
- Print image bytes are decoded from accepted JPEG/PNG data URLs and written to per-user directories in public local storage. MongoDB stores the relative image path; quota calculations inspect stored files.
- The application uses Laravel's Inertia integration to pass page props and Vue components to the browser. The frontend bundles through Vite.
- JSON import/export is implemented in the task and print screens and their corresponding controllers.
- The `SessionServiceProvider` extends Laravel's `database` session driver so the configured session collection can be used with MongoDB.

## Container and clean-install status

The current Compose file builds MongoDB using `Dockerfile.mongo`. That Dockerfile copies `prints.json`, `role_user.json`, `sessions.json`, `settings.json`, `tasks.json`, and `users.json`, but those files are absent from the repository; only `mongo/data/roles.json` exists. The import script also references all of the missing files. The separate PHP Dockerfile references an absent `docker-files/xdebug.ini`. A clean container build is therefore not documented as successful.
