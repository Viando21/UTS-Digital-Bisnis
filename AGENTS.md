# AGENTS.md — 24.12.3248_LaravelApp

## Stack
- Laravel 13, PHP ^8.3, SQLite default (`.env.example`), MySQL in `.env`
- Vite + Tailwind CSS 4 via `@tailwindcss/vite` plugin
- Testing: PHPUnit 12 via `composer test` (SQLite `:memory:` forced in phpunit.xml)

## Commands
| Task | Command |
|------|---------|
| Dev servers | `composer dev` (concurrently: artisan serve + queue:listen + pail + Vite) |
| Tests | `composer test` (runs `config:clear` then `php artisan test`) |
| Single test | `php artisan test --filter=TestName` |
| Fresh setup | `composer setup` (install, copy .env, key:generate, migrate, npm install & build) |
| Build assets | `npm run build` |
| Lint | `./vendor/bin/pint` |

## Architecture

### Models
- `Event` → `belongsTo(Category::class)` — FK `category_id`
- `Category` → `hasMany(Event::class)`
- `Transaction` → `belongsTo(Event::class)` — FK `event_id`, has `$fillable`, `$casts`, and `$event` relationship defined
- `User` → standard Authenticatable; `role` column (default `'user'`), **`role` IS fillable** (`#[Fillable(['name', 'email', 'password', 'role'])]`)
- `Partner` → image upload accessor `$partner->image_url` (same pattern as Event)

### Routes (`routes/web.php`)
- **Public**: `/` (HomeController), `/event/{event}` (EventController@show), `/checkout` (EventController@checkout), `/checkout/{event}` (CheckoutController create/store), `/my-ticket`
- **Admin** (`/admin`): `login` (AuthController), `dashboard` (DashboardController), resource `events`, `categories`, `partners`, `transactions` (TransactionController@index only, paginated 20)

### Admin auth
- Custom `admin` middleware alias registered in `bootstrap/app.php`
- Checks `Auth::user()->role === 'admin'` — see `app/Http/Middleware/AdminMiddleware.php`
- Admin routes wrapped in `['auth', 'admin']` middleware group

### Controllers
- `App\Http\Controllers\EventController` — public show/checkout/ticket
- `App\Http\Controllers\CheckoutController` — create/store (generates order ID, saves transaction)
- `App\Http\Controllers\Admin\AuthController` — custom login/logout
- `App\Http\Controllers\Admin\EventController` — full CRUD
- `App\Http\Controllers\Admin\CategoryController` — full CRUD (auto-generates slug)
- `App\Http\Controllers\Admin\PartnerController` — full CRUD (file upload via `store('logos', 'public')`)
- `App\Http\Controllers\Admin\TransactionController` — index only, eager-loads `event`
- `App\Http\Controllers\Admin\DashboardController` — dashboard view

## Gotchas
- **`$event->image_url` / `$partner->image_url` are accessors** resolving `poster_path`/`logo_url` from `storage/app/public/`. Requires `php artisan storage:link` to serve uploaded files.
- **Layouts use CDN Tailwind** — both `layouts/app.blade.php` and `layouts/admin.blade.php` load Tailwind via CDN script tag, NOT from Vite build. Vite entrypoints (`resources/css/app.css`, `resources/js/app.js`) are unused in these layouts.
- **No factories for Category, Event, Transaction** — only `UserFactory` exists. Create factories before testing with seed data.
- **Seeder** creates: 1 admin user (`admin@amikom.ac.id` / `password`), 2 categories, 3 events (hardcoded, no factories).
- **`.env` uses MySQL** (DB: `eventtiket_db`), `.env.example` defaults to SQLite. phpunit.xml forces SQLite `:memory:` for tests.
- **Session/Queue/Cache drivers** all set to `database` in `.env` — ensure `sessions`, `jobs`, `cache` tables exist (migrations provided).
- **Feature tests don't use `RefreshDatabase`** in the example test — add it when tests touch the DB.
