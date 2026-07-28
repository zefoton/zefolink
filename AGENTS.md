# BeznLink — AGENTS.md

URL shortener + biolink platform with analytics. Laravel 13, Blade, Tailwind CSS, Alpine.js, Chart.js, SortableJS.

## Stack

- **Backend**: Laravel 13 (PHP 8.3+), Breeze for auth
- **Frontend**: Vite, Tailwind CSS (dark mode forced via `class="dark"` on `<html>`), Alpine.js, Chart.js, SortableJS
- **Database**: SQLite (dev file), SQLite `:memory:` (tests)
- **Testing**: PHPUnit (Pest plugin installed in composer.json but not configured — use `php artisan test`)

## Setup (one-time)

```bash
composer install --ignore-platform-req=ext-fileinfo
npm install            # .npmrc has ignore-scripts=true; skips postinstall
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate:fresh --seed
npm run build
```

`ext-fileinfo` is not used and is excluded via composer platform override.

## Running the App

```bash
./start.sh [PORT]      # background php artisan serve, PID in storage/beznlink.pid
./stop.sh              # kills the PID or falls back to pkill artisan serve
```

`start.sh` auto-creates `.env`, generates `APP_KEY`, creates SQLite file if missing, and clears config/route cache before starting.

Alternative full dev stack:
```bash
composer dev           # concurrently: serve, queue:listen, pail, npm run dev
```

## Testing

```bash
php artisan test                    # full suite (SQLite :memory:)
php artisan test --filter=Name      # single test class
php artisan test tests/Path/Test.php # single file
```

- 25 tests total, 24 passing.
- **Pre-existing failure**: `RegistrationTest::test_new_users_can_register` ("The user is not authenticated"). Do not touch unless modifying registration flow.

## Architecture

- **`routes/web.php`** contains all application routes. `routes/auth.php` is `require`d at the bottom.
- **Public resolution routes** (`/{code}` and `/@{username}`) are **last** in `web.php` to avoid shadowing app routes.
  - `/{code}` has regex constraint `[A-Za-z0-9_-]+`
  - `RedirectController::resolve()` scopes lookups to verified custom domains, then falls back to a global match so links never 404 unexpectedly.
- **Admin panel** at `/admin` is gated by `auth` + `admin` middleware aliased in `bootstrap/app.php`.
  - Admin can **CRUD users** (create, edit, delete, toggle role).
  - Admin can manage **base domain** setting at `/admin/settings` (stored in `settings` table, overrides `.env`).
- **No `app/Http/Kernel.php`** — this is Laravel 13; middleware and route configuration live in `bootstrap/app.php`.
- **Console commands** are defined in `routes/console.php`, not `app/Console/Kernel.php`.

## Key Directories

| Path | Purpose |
|---|---|
| `app/Services/` | `ShortcodeGenerator`, `ClickTracker`, `AnalyticsService`, `QRCodeGenerator`, `GeoipService` |
| `app/Http/Controllers/` | All HTTP controllers |
| `app/Models/` | `User`, `Shortlink`, `Biolink`, `BiolinkItem`, `Click`, `Domain`, `Report`, `Setting` |
| `routes/web.php` | Main web routes |
| `routes/auth.php` | Breeze auth routes |
| `routes/console.php` | Artisan commands |
| `config/shortlink.php` | Base URL (overridable via admin settings), anonymous TTL, custom domain plans, auto-verify flag |
| `resources/views/` | `admin/`, `auth/`, `dashboard/`, `public/`, `components/` |

## UI / Design Conventions

- **Dark mode only**: theme switcher removed. `<html>` always has `class="dark"`. Do not add theme toggles or light-mode variants.
- **Lucide icons only**: all icons use `<x-icon name="...">` component from `resources/views/components/icon.blade.php`. No emoji allowed in views. Add missing icons to that component's `$paths` array.
- **Color palette**: `nature` (greens/browns), `bio` (earthy darks), `morph` (purples), `brand` (indigo), `accent` (pink).
- **Animations**: `animate-blob-morph`, `animate-morph`, `animate-float`, `animate-fade-up`, `animate-pulse-soft`, `animate-gradient-shift` defined in `tailwind.config.js` and `app.css`.
- **Textures**: `bg-leaf-pattern`, `bg-water-ripple`, `.grain-overlay` available in `app.css`.
- **Glassmorphism cards**: `.organic-card`, `.morphic-card`, `.glass-morphism` classes in `app.css`.

## Repo-Specific Conventions

- **IP anonymization**: Last octet (IPv4) / segment (IPv6) zeroed before storage. Done in `ClickTracker::anonymizeIp()` and `PublicShortlinkController::anonymizeIp()`.
- **User-agent parsing**: `ClickTracker` uses its own lightweight regex parser — no external library.
- **GeoIP**: `GeoipService` returns nulls by default (privacy-first). Only localhost/private ranges map to "ID / Localhost".
- **Shortlink codes**: `ShortcodeGenerator` produces lowercase `Str::random`. Reserved codes are hardcoded in `ShortcodeGenerator::reserved()`. Suggestions append incrementing integers, then random suffixes.
- **Tailwind safelist**: Dynamic dark-mode and biophilic color classes are safelisted in `tailwind.config.js` — safe to use in Blade conditionals without purging.
- **Email**: Defaults to `log` mailer. Set SMTP in `.env` for real delivery.
- **Custom domains**: Restricted to plans listed in `config/shortlink.php` `custom_domain_plans` (currently `['business']`).
  - **Coming Soon**: custom domain feature is not yet released. Admin sees management UI; non-admin users see a "Coming Soon" notice.
  - `SHORTLINK_AUTO_VERIFY_DOMAINS=true` in `.env` for local/demo use.
- **Base domain**: Website utama dapat diatur lewat admin panel di `/admin/domains`. Tersedia 2 TLD sistem: `beznlink.xyz` (utama) dan `bezn.me`. Admin bisa mengganti mana yang jadi domain utama kapan saja. Default fallback via `.env` (`SHORTLINK_BASE_URL`).
- **Profile image**: Admin can upload PNG profile images for biolink. Stored in `storage/app/public/biolink/avatars/`. Validated by extension and magic bytes, not MIME type.
- **Splash disable**: Coming Soon. Badge shown on splash page.
- **No CI**: No `.github/workflows/`.

## Git

- Remote: `git@gitlab.com:bezn.project/beznlink.git`
- Identity: `nafiurohman` / `nafiurohman25@gmail.com`
