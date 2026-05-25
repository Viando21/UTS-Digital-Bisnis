# AGENTS.md — 24.12.3248_LaravelApp

## Stack
- Laravel 13, PHP ^8.3, SQLite default, MySQL in `.env`
- Vite + Tailwind CSS 4 (via `@tailwindcss/vite` plugin)
- Testing: PHPUnit 12 via `composer test` (SQLite `:memory:` in phpunit.xml)

## Commands
| Task | Command |
|------|---------|
| Dev servers (concurrently) | `composer dev` |
| Tests | `composer test` (runs `config:clear` then `php artisan test`) |
| Build assets | `npm run build` |
| Lint | `./vendor/bin/pint` |

## Architecture

### Models & Relationships
- `Event` → `belongsTo(Category::class)` — FK `category_id` in `events`
- `Category` → `hasMany(Event::class)`
- `Transaction` → `belongsTo(Event::class)` intended (FK `event_id` exists), but **no relationships defined in model yet**
- `User` → standard Authenticatable; `role` column in migration (`default: 'user'`)

### Routes (`routes/web.php`)
- **Public**: `/` (HomeController), `/event/{event}` (EventController@show), `/checkout`, `/my-ticket`
- **Admin** (`/admin`): resource `events` (Admin\EventController), `/`, `/transactions`

### Controllers
- `App\Http\Controllers\EventController` — public (show, checkout, ticket)
- `App\Http\Controllers\Admin\EventController` — full CRUD for admin
- `App\Http\Controllers\Admin\DashboardController` — admin dashboard views

## Gotchas
- **`Transaction` model is empty** — no `$fillable`, no `$casts`, no relationships. Must add these when working with transactions.
- **`role` not fillable on User** — `User` model uses PHP 8 `#[Fillable(['name', 'email', 'password'])]` attribute; `role` column exists in DB but is NOT mass-assignable.
- **No factories for Category, Event, Transaction** — only `UserFactory` exists. Create factories before writing tests that need seed data.
- **`$event->image_url` is an accessor** (`getImageUrlAttribute`) resolving `poster_path` from `storage/app/public/`. Requires `php artisan storage:link` to serve uploaded posters.
- **Layouts use CDN Tailwind** — both `layouts/app.blade.php` and `layouts/admin.blade.php` load Tailwind via `<script src="https://cdn.tailwindcss.com">`, NOT from Vite build.
- **`.env` uses MySQL** but `.env.example` defaults to SQLite. phpunit.xml forces SQLite `:memory:` for tests.
- **Session/Queue/Cache drivers** all set to `database` in `.env` — ensure `sessions`, `jobs`, `cache` tables exist (migrations provided).
