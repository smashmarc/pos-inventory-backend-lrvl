# Backend — Inventory API

## Stack
- Laravel 12, PHP 8.2+
- MySQL 8.3 (Docker: `mysql_83`, port 3310)
- JWT auth via `php-open-source-saver/jwt-auth`
- Permissions via `spatie/laravel-permission`
- Queue: database driver
- Cache: database driver

## Project Structure
```
app/
  Enums/           # PHP 8.1+ backed enums (e.g. Role)
  Exceptions/      # AppException, BusinessException, InsufficientStockException
  Http/
    Controllers/   # API controllers (no Blade) — thin, delegate to Services
    Requests/      # Form request validation (all validation lives here)
    Resources/     # API resource transformers
  Models/          # Eloquent models
  Policies/        # Authorization — all extend base Policy (admin bypass via before())
  Services/        # Business logic layer
database/
  migrations/
  factories/
  seeders/
routes/
  api.php          # All API routes under /api/v1/
bootstrap/
  app.php          # Centralized exception handlers registered here
```

## API Conventions
- All routes prefixed `/api/v1/`
- Response envelope for every endpoint:
  ```json
  { "status": true, "message": "", "data": {} }
  ```
- List endpoints are always paginated (`per_page`, `page` query params)
- Date fields use ISO 8601 (`YYYY-MM-DD`)
- Authentication via JWT bearer token (`Authorization: Bearer <token>`)
- Token refresh: `POST /api/v1/auth/refresh`
- Authorization via Policies (all policies extend base `Policy` with admin bypass)

## Exception Handling
Centralized in `bootstrap/app.php` `withExceptions()`:
- `AppException` (and subclasses) → HTTP status from `$e->getStatus()`, message from exception
- `ModelNotFoundException` → 404 `"Resource not found."`
- `AuthorizationException` → 403 `"This action is unauthorized."`
- 5xx errors → generic `"Server error. Please try again later."` + `Log::error()` with context
- Catch-all only fires for JSON requests; HTML routes use Laravel defaults

Throw `BusinessException` for domain rule violations (wrong state, invalid operation).
Throw `InsufficientStockException` for stock-related failures.
Never use bare `throw new \Exception(...)` — always use a typed exception.

## Roles & Permissions
- Roles defined in `App\Enums\Role` (Admin, Manager, Staff)
- Admin role bypasses all policy checks via `before()` in base `Policy`
- Permissions seeded in `RolesAndPermissionsSeeder` — format: `resource.action`
- All new resources need permissions added to the seeder

## Development
- Run (inside `php84` container): `php artisan serve --host=0.0.0.0 --port=8001`
- Shortcut: `composer run dev`
- Test: `composer run test`
- Format: `./vendor/bin/pint`
- Migrations: `php artisan migrate` (run inside `php84` container)
- Seed: `php artisan db:seed`

## Rules
- No Blade templates — API-only backend
- Validation goes in Form Requests, not controllers
- Business logic goes in Services, not controllers or models
- Controllers must call `$this->authorize()` before delegating to service
- Use conventional commits: `feat:`, `fix:`, `chore:`, `refactor:`
