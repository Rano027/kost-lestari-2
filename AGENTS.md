# AGENTS.md

Laravel 10 + Breeze (Blade, Tailwind/Vite) boarding-house ("kost") booking app. PHP ^8.1; UI copy, validation messages, and routes are in Indonesian.

## Commands

- Install/setup: `composer install`, `npm install`, copy `.env.example` to `.env`, `php artisan key:generate`, `php artisan migrate --seed`.
- Dev: `php artisan serve` + `npm run dev`; production assets via `npm run build`.
- Seeder only creates 21 rooms (all `occupied`) via `RoomSeeder`; no admin user is seeded. Register at `/register` (new users get `role = admin` by DB default) or create a user manually.
- Formatting: `./vendor/bin/pint` (no lint/typecheck npm scripts; JS is only Breeze/Vite).
- Tests: `php artisan test` or `php artisan test --filter=TestName`.
- **Test DB gotcha:** `phpunit.xml` has the sqlite `:memory:` lines commented out, so tests use the real MySQL DB from `.env` and `RefreshDatabase` wipes it. Point tests at sqlite/`:memory:` or a separate test DB before running them. Existing tests only cover stock Breeze auth/profile.

## Architecture & business flow

- Routes: `routes/web.php` (all app routes), `routes/auth.php` (Breeze). No API routes beyond Sanctum default.
- Public flow (`HomeController`, `BookingController`): `/` lists only `available` rooms; booking create/store aborts 404 unless room status is `available`. Booking starts `pending`; `booking_code` format is `LK-YYYYMMDD-0000` and is assigned after insert because it uses the booking ID. `booking_code` is not in `Booking::$fillable`.
- Admin flow (`/dashboard`, `/admin/*`): guarded by `auth` + `admin` middleware (`AdminMiddleware` checks `$user->role === 'admin'`). `User::$fillable` omits `role`, while the migration defaults `users.role` to `admin` — be deliberate when changing registration/role handling.
- Booking states: `pending`, `approved`, `rejected`, `completed`. Approving sets booking `approved` and room `occupied`; reject/approve only act on `pending`.
- Tenants are created manually from an `approved` booking (`/admin/tenants/create/{booking}`); `tenants.booking_id` is unique (one tenant per booking). `RoomController::toggle` flips `available` <-> `occupied`, so it also turns `maintenance` into `occupied`.
- `Payment` and `Complaint` have models/migrations only (no controllers/routes); `DashboardController` reads `Complaint` (`status = new`), so those tables must exist for `/dashboard` to work.
- `app/Http/Controllers/Admin/*` files are empty stubs; real controllers live in `app/Http/Controllers/`.
- Room statuses: `available`, `occupied`, `maintenance`. `Room` also has `image`, but public views ignore it: `resources/views/welcome.blade.php` hardcodes `public/images/fotokamarac.jpeg` for room numbers 14–16 and `fotokamar.jpeg` for all others.

## Views

- Many public/admin Blade views (e.g. `welcome`, `admin/*`, `bookings/*`) are standalone HTML with inline CSS rather than extending `layouts/app.blade.php`; check the target view's structure before assuming shared layout/components.
- Images are served directly from `public/images/`; new uploaded/stored assets would need their own serving path.
