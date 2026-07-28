# AGENTS.md — AmikomEventHub

## Stack
- Laravel 13, PHP ^8.3, Midtrans ^2.6, Laravel Socialite ^5.29
- DB: SQLite default (`.env.example`), MySQL in `.env` (`eventtiket_db`), SQLite `:memory:` in phpunit.xml
- Session/Queue/Cache drivers = `database` in `.env`
- Tailwind 4 via CDN — custom `city-blue` (#6CABDD) and `city-navy` (#1C2F5B) colors defined in layout `<script>` tags (Manchester City theme)
- Alpine.js 3.x CDN in admin layout (`[x-cloak]` CSS)
- Chart.js 4.4.7 CDN in admin dashboard analytics view

## Commands
| Task | Command |
|------|---------|
| Dev servers | `composer dev` (artisan serve + queue:listen + pail + Vite via concurrently) |
| Test all | `composer test` (config:clear → `php artisan test`) |
| Single test | `php artisan test --filter=TestName` |
| Fresh setup | `composer setup` |
| After clone | `composer install && php artisan migrate && php artisan db:seed` |
| Lint | `./vendor/bin/pint` |
| Storage link | `php artisan storage:link` (needed for poster/logo images) |

## Models
Only `User` has a factory (`UserFactory`). All other models lack factories.
- `User` — Authenticatable; `role` column (`user`/`organizer`/`admin`/`super_admin`); uses PHP 8 attribute syntax `#[Fillable]`/`#[Hidden]`; helpers: `isSuperAdmin()` (accepts `admin` or `super_admin`), `isOrganizer()`, `isAdminOrOrganizer()`
- `Event` — accessor `image_url` resolves `poster_path` from `storage/app/public/` (needs `storage:link`)
- `Transaction` — `total_price` cast to `integer`
- `Review` — unique per `(event_id, user_id)` at DB level; `rating` cast to `integer`
- `Organization` — `is_active` boolean; new registrations default to inactive until SuperAdmin approves; has `reviews()` via `hasManyThrough(Review::class, Event::class)`
- `Withdrawal` — `belongsTo Organization`; `scopePending`

## Routes (`routes/web.php`)
- **Public**: `/` (HomeController), `/event/{event}` (show + reviews), `/organizer/{organization}` (organizer profile with ratings), `/checkout/{event}`, `/payment/{order_id}`, `/success/{order_id}`, `/my-ticket`
- **SSO**: `/auth/google`, `/auth/google/callback` (SocialiteController) — Google login button in nav bar (guests) and checkout page
- **Admin** (`/admin`, behind `['auth', 'organizer']`): dashboard, resource CRUD, `organizations` (super_admin only), `transactions` (index-only), organizer registration, withdrawals
- **Admin Analytics**: `/admin/dashboard/analytics` (AdminDashboardController), `/admin/dashboard/analytics/event-revenue` (API), `/admin/dashboard/analytics/org-revenue` (API)
- **PWA**: `/manifest.json`, `/service-worker.js`, `/img/icons/icon-{192,512}.svg`
- **Midtrans webhook**: `POST /admin/midtrans/callback` — CSRF exempt, no auth middleware

## Middleware
- `admin` (`AdminMiddleware`) — checks `isSuperAdmin()`. **Not used by any route** — reserved.
- `organizer` (`OrganizerMiddleware`) — checks `isAdminOrOrganizer()`. Also verifies `Organization::is_active` for non-superadmin users, logs out inactive organizers. Redirects guest to login, non-org to home with logout + flash error.
- Aliased in `bootstrap/app.php`.

## Multi-tenant scoping
All admin controllers branch on `isSuperAdmin()`:
- SuperAdmin → unrestricted queries across all organizations.
- Everyone else → scope by `Auth::user()->organization_id`.
- New organizers auto-set `is_active = false`. SuperAdmin must activate via organization edit form.

## Midtrans integration
- `config/midtrans.php` defines `server_key`, `is_production` from `env()`.
- Controllers use `config('midtrans.server_key')` and `config('midtrans.is_production')` — safe after `config:cache`.
- Free events (`price === 0`) skip Midtrans entirely: admin fee waived, success transaction created, stock decremented, E-Ticket sent.
- `CheckoutController::store()` hardcodes 5000 admin fee (waived for free events).
- `CheckoutController::store()` free-event bypass: when `$event->price === 0`, skip Midtrans, create success transaction, decrement stock, send E-Ticket via Mail, redirect success.
- `CheckoutController::success()` hardcodes `isProduction = false`.
- Webhook prevents reprocessing if status already `settlement`/`success`.

## PWA
- `public/manifest.json` — PWA manifest with icons, theme_color `#1C2F5B`
- `public/service-worker.js` — caches static pages, network-first strategy
- `public/img/icons/icon-{192,512}.svg` — SVG icon placeholders (AE monogram on navy)
- Head meta tags + SW registration in `resources/views/layouts/app.blade.php`

## Dashboard Admin (Chart.js)
- `app/Http/Controllers/Admin/AdminDashboardController.php` — summary cards, chart data (daily/weekly/monthly), event drill-down, organization revenue, pending approvals
- `resources/views/admin/admin-dashboard.blade.php` — Chart.js bar+line combo chart, doughnut per-organisasi, horizontal bar per-event with org filter, pending approval cards
- Sidebar link "Analitik" added after Dashboard in admin layout

## Dead code
- `EventController` (public) has `checkout()`, `store()`, `update()` — unreachable (`show()` and `ticket()` are reachable).
- `DashboardController::indexEvent()` and `indexTransaction()` — unreachable.
- `checkout.blade.php` and `admin/events.blade.php` and `admin/transactions.blade.php` — static templates, not rendered by any route.
- `JabatanController` and `PengurusController` — routes exist but sidebar links removed (dead resources).

## Seeder
`DatabaseSeeder` creates: 1 org (`Amikom Pusat`, `is_active = true`), 1 super_admin, 1 organizer, 2 categories, 3 events.

## Tests
- phpunit.xml uses SQLite `:memory:`, array cache, sync queue.
- Always use `RefreshDatabase` trait in tests that touch DB.
- Only 2 tests exist — no controller/model/middleware tests.

## Manchester City Theme
Primary colors defined via `tailwind.config` in all layout files:
- `city-blue`: #6CABDD (sky blue) — text accents, subtle backgrounds
- `city-navy`: #1C2F5B (navy) — primary buttons, sidebar, footer, dark backgrounds
- Standard Tailwind `blue-*` / `sky-*` used for hover states and secondary elements
- Admin index tables use `bg-gradient-to-r from-sky-500 to-blue-900` headers

## Environment
Add to `.env` for Google SSO:
```
GOOGLE_CLIENT_ID=
GOOGLE_CLIENT_SECRET=
GOOGLE_REDIRECT_URI=${APP_URL}/auth/google/callback
```

## Known Issues
- Shell broken: all artisan/CLI commands fail with `EPERM: uv_spawn PowerShell` — cannot run `php artisan *`
- `SESSION_DRIVER=database` — if session table not migrated, file fallback causes cross-tab session conflict
- `fix_user.php` exists to link alecks@gmail.com to first active org (requires CLI)

## Recent Fixes (Jul 28)
- `env()` → `config()` in `CheckoutController` (was breaking after `config:cache`)
- `checkout/create.blade.php`: conditional admin fee/total for free events, "Gratis" label, null-safe `$event->date`
- `admin.blade.php`: `@yield('title')` for per-page titles; removed sidebar Jabatan & Pengurus links
- `routes/web.php`: logout route now has `->middleware('auth')`
- `admin-dashboard.blade.php`: `window.eventChart` → local `let eventChart`
