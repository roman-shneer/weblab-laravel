# API Reference

## Routing and request context

`routes/web.php` includes `routes/api.php` with `require_once`; `bootstrap/app.php` registers only the web route file. Consequently, the data endpoints below use the literal paths shown here (most do not have an `/api` prefix) and run in Laravel's web/session context. They use session authentication, not bearer-token authentication. POST requests need the applicable web CSRF token.

The route table includes page routes and the health endpoint as well as data endpoints. The health endpoint `/up` is registered in `bootstrap/app.php`, not in either route file.

Access labels:

- **Public** — no route-level `auth` middleware.
- **Authenticated** — the route is in the `auth` group.
- **Admin** — the route is in the `auth` and `admin.requests` groups. The custom middleware permits only a user whose role resolves to `admin`.

## Routes

| Method | Path | Handler | Access | Description |
| --- | --- | --- | --- | --- |
| GET | `/` | `routes/web.php` closure | Public | Renders the home page with role and authentication props. |
| GET | `/tips_prints` | `routes/web.php` closure | Public | Renders print instructions. |
| GET | `/tips_experiments` | `routes/web.php` closure | Public | Renders experiment instructions and passes the status-list environment value to the page. |
| GET | `/experiments` | `routes/web.php` closure | Authenticated | Renders the experiment/task page. |
| GET | `/prints` | `routes/web.php` closure | Authenticated | Renders the print page. |
| GET | `/admin_users` | `routes/web.php` closure | Admin | Renders the administrator page. |
| POST | `/login-api` | `AuthController::loginApi` | Public | Validates credentials and starts a session. |
| POST | `/register-api` | `AuthController::registerApi` | Public | Validates and creates a user account. |
| POST | `/reset-password-api` | `AuthController::resetApi` | Public | Requests a password reset link. |
| GET | `/password/reset/{token}` | `routes/web.php` closure | Public | Renders the password-reset page; reads `email` from the query string. |
| POST | `/change-password-api` | `AuthController::passwordUpdate` | Public | Validates a reset token and changes the password. |
| POST | `/logout` | `AuthController::logout` | Authenticated | Ends the session. |
| GET | `/tasks_grouped` | `ExperimentsController::getAll` | Authenticated | Returns tasks grouped by experiment number and the next number. |
| GET | `/tasks` | `ExperimentsController::getForExpNumber` | Authenticated | Returns all task records for the `exp_number` query value. |
| GET | `/task/{id}` | `ExperimentsController::getOne` | Authenticated | Returns one task and its related prints. |
| POST | `/task` | `ExperimentsController::save` | Authenticated | Creates or updates task records. Comma-separated experiment numbers create entries for each number. |
| DELETE | `/task` | `ExperimentsController::delete` | Authenticated | Deletes the task identified by the request `id`. |
| DELETE | `/api/tasks_delete_all` | `ExperimentsController::deleteAll` | Authenticated | Deletes the current user's tasks. |
| POST | `/print_save` | `PrintsController::save` | Authenticated | Validates and saves a print and its image reference. |
| POST | `/print_delete` | `PrintsController::delete` | Authenticated | Deletes the print identified by request `id` and schedules its image removal through the event listener. |
| GET | `/get_prints` | `PrintsController::getAll` | Authenticated | Returns the current user's prints with image URLs and formatted dates. |
| POST | `/import_prints` | `PrintsController::import` | Authenticated | Imports print records and reports imported, updated, skipped, and quota-skipped counts. |
| POST | `/import_tasks` | `ExperimentsController::import` | Authenticated | Imports task entries from the request `items` array. |
| POST | `/api/print_delete_all` | `PrintsController::deleteAll` | Authenticated | Deletes the current user's prints and associated image files. |
| GET | `/get_quota` | `PrintsController::getQuota` | Authenticated | Returns image usage and the user's quota. |
| GET | `/get_exp_number` | `PrintsController::getExpNumber` | Authenticated | Returns the next print experiment number. |
| POST | `/export_tasks` | `ExperimentsController::exportUserData` | Authenticated | Exports the current user's task entries. |
| POST | `/api/users` | `AdminController::getUsers` | Admin | Lists users with roles, quota, and image usage. |
| POST | `/api/admin_user_save` | `AdminController::saveUser` | Admin | Updates a user's admin role and quota. |
| POST | `/api/admin_user_images` | `AdminController::showUserImages` | Admin | Lists user images not referenced by print records. |
| POST | `/api/admin_user_image_delete` | `AdminController::deleteUserImage` | Admin | Deletes the supplied image URL for a user. |
| GET | `/up` | Laravel health route | Public | Framework health-check endpoint. |

## Request and response details

### Grouped task search

`GET /tasks_grouped` accepts optional query parameters:

| Parameter | Meaning |
| --- | --- |
| `exp_number` | Match an experiment number. |
| `title` | Regular-expression title filter in the aggregation query. |
| `status` | Filter grouped records by status. |
| `source` | Filter grouped records by source. |
| `date` | Filter grouped results to records on the requested date. |

Representative response body:

```json
{
  "items": [
    {
      "amount": 2,
      "datetime": "2025-01-15",
      "title": "Example",
      "description": "Example task",
      "status": 1,
      "source": "sample",
      "dates": [],
      "countDates": 0,
      "exp_number": 1
    }
  ],
  "max_id": 2
}
```

`GET /tasks` reads the `exp_number` query parameter and returns `{"items":[...]}`. `GET /task/{id}` returns `{"task":{...}}`; task objects include their `prints` relation.

### Create or update tasks

`POST /task` accepts the fields consumed by `TaskService`: `id`, `exp_number`, `title`, `description`, `status`, `source`, and optionally `created_at`, `updated_at`, and `prints`. `exp_number` may contain comma-separated numbers.

```json
{
  "id": 0,
  "exp_number": "1,2",
  "title": "Example",
  "description": "Example task",
  "status": 1,
  "source": "sample"
}
```

Success body:

```json
{"result":"ok"}
```

The controller does not attach a `FormRequest` to this route; do not infer validation rules from the unused `StoreExperimentRequest`.

### Save a print

`POST /print_save` uses `StorePrintRequest`. Required fields and rules are:

| Field | Rule |
| --- | --- |
| `id` | Required. |
| `title` | Required; 1–15 characters. |
| `photo` | Required; minimum length 43. |
| `date` | Required; exactly 10 characters. |
| `parents` | Required; minimum length 1. |
| `task_id` | Required numeric value. |
| `exp_number` | Required numeric value. |

`description` is consumed by the service but has no required rule in this request class.

```json
{
  "id": 0,
  "title": "Example print",
  "description": "Example description",
  "photo": "data:image/png;base64,<base64-image-data>",
  "date": "2025-01-15",
  "parents": "0",
  "task_id": 0,
  "exp_number": 1
}
```

Success body:

```json
{"result":"ok"}
```

If the quota check fails, the controller returns a body containing `{"error":"Disc quota reached"}`. This response is not normalized through a shared JSON error handler.

### Prints, quota, and imports

- `GET /get_prints` returns a JSON array of print records. The controller formats `date` as `YYYY-MM-DD` and converts stored image paths to public storage URLs.
- `GET /get_quota` returns `{"used":"<formatted MB>","quota":10}` (the quota is user-specific; `10` is the service default when no setting exists).
- `GET /get_exp_number` returns `{"exp_number":<number>}`.
- `POST /import_prints` expects `items` to be an array of print objects. Its response includes `imported`, `updated`, `size`, `skipped`, `skippedQuota`, and `total`.
- `POST /import_tasks` expects `items` to be an array of task objects and returns `{"result":"ok"}` when processed.
- `POST /export_tasks` returns the current user's task records as an array.
- `DELETE /task` and `POST /print_delete` take an `id` request field.

### Administrator requests

- `POST /api/users` takes no required body fields in the controller and returns a `users` array. Each user entry contains its ID, email, timestamps, image usage, roles, and quota.
- `POST /api/admin_user_save` expects `id`, boolean-like `admin`, and `quota`.
- `POST /api/admin_user_images` expects `id`; `POST /api/admin_user_image_delete` expects `userId` and an `image` URL.

### Authentication

`POST /login-api` expects `email`, `password`, and optional boolean `remember`. JSON success response:

```json
{
  "status": true,
  "message": "Logged in successfully",
  "user": {},
  "redirect_url": "/"
}
```

`POST /register-api` requires `name`, `email`, `password`, and `password_confirmation` at the Vue form, but the controller validates and persists only `email` and `password`; on success it redirects back with a flashed `result` value rather than returning a JSON success body.

`POST /reset-password-api` expects `email`. On success it returns `status`, `message`, and `redirect_url`. `POST /change-password-api` expects `token`, `email`, `password`, and `password_confirmation`; on success it returns a status/message/redirect object. Both use Laravel's password broker.

## Errors and status codes

There is no application-wide API error envelope in `bootstrap/app.php`. Laravel validation exceptions are used by auth handlers and `StorePrintRequest`; for JSON requests they follow Laravel's validation response format (HTTP 422 with `message` and `errors`). Browser/Inertia form submissions can receive validation errors through the session/redirect flow.

Other controller responses are inconsistent: several return `json_encode(...)`, `register-api` redirects on success, `print_delete` does not explicitly return a response body, and the print quota failure is a body with an `error` property. The admin middleware redirects unauthorized users to `/` with a flash message rather than returning a custom JSON 403 response.
