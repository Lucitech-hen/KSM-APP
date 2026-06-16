# AGENTS.md

## Cursor Cloud specific instructions

This is a Laravel 13 + Laravel Fortify finance dashboard ("KSM Dashboard") with a
Bootstrap 5 / Vite frontend. There is a single web service.

### Stack / environment (already provisioned in the VM snapshot)
- PHP 8.3 (CLI) with `mbstring, xml, curl, sqlite3, bcmath, zip, gd, intl`, plus Composer.
- Node 22 / npm for the Vite frontend.
- Database is SQLite (`database/database.sqlite`), configured via `.env` (`DB_CONNECTION=sqlite`).
  Sessions, cache, and queue all use the `database` driver.

The startup update script only refreshes dependencies (`composer install`, `npm install`).
It intentionally does NOT create `.env`, generate the app key, or run migrations/seed — do
those once per fresh environment (see below), since the SQLite DB is gitignored.

### First-run setup (per fresh environment)
```
cp -n .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --force
php artisan db:seed --force
```
Seeded login accounts (password is `password`):
- Admin: `admin@example.com` (sees `/admin/dashboard`, `/admin/users`, can impersonate users)
- User:  `user@example.com` (sees `/dashboard`)

### Run (development)
- All-in-one: `composer dev` (runs `php artisan serve`, queue listener, `pail` logs, and `npm run dev` via concurrently).
- Or separately: `php artisan serve --host=0.0.0.0 --port=8000` and `npm run dev` (Vite on :5173).
- `/` redirects to `/login`; Fortify provides `/login`, `/register`, password reset, etc.

### Lint / test / build
- Lint: `./vendor/bin/pint` (use `--test` to check without writing).
- Test: `php artisan test` (PHPUnit). Note: feature tests intentionally disable Vite, so the
  frontend does not need to be built for the suite to pass.
- Build: `npm run build` (Vite). Production-style asset build; not required for `npm run dev`.
