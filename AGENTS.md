# BeznLink — AGENTS.md

URL shortener + biolink platform with analytics. Laravel 13, Blade, Tailwind CSS, Alpine.js, Chart.js, SortableJS.

## AI Operating Manual

Read **`CLAUDE.md`** — the everything-claude-code–based manual for AI agents
(`https://github.com/worldflowai/everything-claude-code`). It defines the workflow:
plan → do → verify, TDD (RED-GREEN-REFACTOR), security/coding/testing/git rules, subagent
delegation, and the verification loop. If `CLAUDE.md` and this file disagree, `CLAUDE.md`
governs *how* we work and this file governs *what/where* the code lives.

## Stack

- **Backend**: Laravel 13 (PHP 8.3+), Breeze for auth
- **Frontend**: Vite, Tailwind CSS (dark mode forced via `class="dark"` on `<html>`), Alpine.js, Chart.js, SortableJS
- **Database**: SQLite (dev file), SQLite `:memory:` (tests)
- **Testing**: PHPUnit (Pest plugin listed in composer.json `allow-plugins` but not installed — use `php artisan test`)

## Setup (one-time)

```bash
composer install --ignore-platform-req=ext-fileinfo
npm install            # .npmrc has ignore-scripts=true; skips postinstall
cp .env.example .env   # NOTE: .env.example is ABSENT in this workspace — create .env by hand if missing
php artisan key:generate
touch database/database.sqlite
php artisan migrate:fresh --seed
php artisan storage:link   # required for biolink avatar uploads / public files
npm run build
```

`composer setup` runs the same pipeline (install → .env → key → migrate → build). `ext-fileinfo` is never used; composer platform override pins it.

`start.sh` auto-creates `.env`, generates `APP_KEY`, creates the SQLite file if missing, and clears config/route cache before starting. If `.env.example` is absent, `start.sh` will fail at the `cp` step — create `.env` manually first.

## Running

```bash
./start.sh [PORT] [--build] [--fresh]  # one-shot bootstrap: installs PHP 8.3+exts/Node (sudo, once),
                                       # composer deps, builds frontend, creates .env/SQLite, migrates
                                       # + SettingSeeder, then backgrounds `php artisan serve` on 0.0.0.0
./stop.sh                              # kills the PID, falls back to pkill artisan serve
composer dev                           # concurrently: serve, queue:listen, pail, npm run dev
```

## Testing

```bash
composer test                          # config:clear + php artisan test
php artisan test                       # full suite (SQLite :memory:)
php artisan test --filter=Name         # single test class
php artisan test tests/Feature/...php  # single file
```

- 21 tests total, all passing. (Forgot-password flow + its 4 tests were removed — auth routes use `routes/auth.php` only; see "Forget Password" section.)
- **Auth note**: forget-password is removed. Login page points to `/contact` instead (`support@beznproject.com`). `routes/auth.php` no longer registers the reset routes.

## Forget Password

- Removed entirely: no `/forgot-password`, no password-reset routes/tests, no emails.
- Login page (`resources/views/auth/login.blade.php`) tells users to contact support via `/contact` (`support@beznproject.com`) instead.
- If re-enabled, the routes must be registered in `routes/auth.php` and the reset views restored in `resources/views/auth/`.

## Architecture

- **`routes/web.php`** contains all app routes; `routes/auth.php` is `require`d at the bottom.
- **Public resolution routes** (`/{code}` and `/@{username}`) are **last** in `web.php` to avoid shadowing app routes.
  - `/{code}` has regex constraint `[A-Za-z0-9_-]+`.
  - `RedirectController::resolve()` scopes to verified custom domains when the request host matches, else `domain_id IS NULL`, then falls back to a global match so links never 404 unexpectedly. Codes can be reused per-domain.
- **Admin panel** at `/admin` gated by `auth` + `admin` middleware aliased in `bootstrap/app.php` (`EnsureUserIsAdmin`).
  - Admin can **CRUD users** (create, edit, delete, toggle role — the `plan` field is no longer editable/admin-settable, it stays `free` by default), moderate all shortlinks, **manage system domains** (`/admin/domains`), **moderate user reports** (`/admin/reports`), and edit **app-wide settings** (`/admin/settings`: app name, tagline, base URL, anonymous TTL).
- **No `app/Http/Kernel.php`** — Laravel 13; middleware aliases live in `bootstrap/app.php`.
- **Console commands** are defined in `routes/console.php` (only the default `inspire`).

## Production (Docker)

- Multi-container deployment: `app` (php-fpm), `nginx` (**port `9090:80`**), `worker` (queue:listen), `scheduler` (schedule:work).
- `docker compose up -d --build` → `http://localhost:9090`. See `Dockerfile`, `docker-compose.yml`, `docker/nginx/`.
- SQLite lives at `storage/database.sqlite` (named volume `beznlink_storage`). `APP_KEY` persists in `storage/.app_key` and is shared across containers.
- Migrations + `SettingSeeder` run only on the `app` container (`RUN_SETUP=true`); worker/scheduler skip DB setup.
- Override the host port via `PORT` (`.env`): `docker compose up` uses `PORT=9090` by default.

## Base Domain & Custom Domains

- **Effective base URL is resolved at runtime by `SiteSettings::baseUrl()`** (app/Support/SiteSettings.php):
  1. Verified custom domain attached to the link (`domain_id`)
  2. Primary system domain (`is_primary` + `is_verified` + `user_id IS NULL`)
  3. `settings` table key `base_url`
  4. `config('shortlink.base_url')` → `SHORTLINK_BASE_URL` env → `APP_URL`
- Admin manages **system domains** at `/admin/domains` (add with empty "Pemilik" → system domain; "Utama" checkbox → primary; verify or manually toggle). The **`base_url`, app name, tagline, and anonymous TTL** are edited at `/admin/settings`. `config('shortlink.base_url')`/`SHORTLINK_BASE_URL` is only the final fallback — the admin panel is the source of truth in production.
- `migrate:fresh --seed` runs only `DatabaseSeeder`. The `beznlink.xyz`/`bezn.me` system domains + `base_url` setting come from **`SettingSeeder`**, which is not auto-run locally — invoke `php artisan db:seed --class=SettingSeeder` to get them (Docker runs it automatically).
- **Custom domains are not yet released.** `/dashboard/domains` is **admin-only** (non-admin gets 403 — the old "Coming Soon" notice page was removed). Admin manages system domains via `/admin/domains`. `SHORTLINK_AUTO_VERIFY_DOMAINS=true` auto-verifies without a DNS TXT check.

## Key Directories

| Path | Purpose |
|---|---|
| `app/Services/` | `ShortcodeGenerator`, `ClickTracker`, `AnalyticsService`, `QRCodeGenerator`, `GeoipService` |
| `app/Support/` | `SiteSettings` — admin-managed config (base URL, app name, tagline, anonymous TTL), cached |
| `app/Http/Controllers/` | All HTTP controllers |
| `app/Models/` | `User`, `Shortlink`, `Biolink`, `BiolinkItem`, `Click`, `Domain`, `Report`, `Setting` |
| `routes/web.php` | Main web routes (all app routes) |
| `routes/auth.php` | Breeze auth routes |
| `config/shortlink.php` | Base URL, anonymous TTL, custom domain plans, auto-verify flag |
| `resources/views/` | `admin/`, `auth/`, `dashboard/`, `public/`, `components/` |
| `docs/README.md` | Indonesian dev docs — useful but partially stale (claims `/admin/domains`, `ShortlinkTest.php`) |

## UI / Design Conventions

- **Dark mode only**: `<html>` always has `class="dark"`. No theme toggles. (README.md's "Dark/Light mode" bullet is stale; only per-biolink pages have their own theme.)
- **Lucide icons only**: all icons use `<x-icon name="...">` from `resources/views/components/icon.blade.php` (`$paths` array). No emoji in views. Add missing icons to that array.
- **Color palette**: `nature` (greens/browns), `bio` (earthy darks), `morph` (purples), `brand` (indigo), `accent` (pink).
- **Animations**: `animate-blob-morph`, `animate-morph`, `animate-float`, `animate-fade-up`, `animate-pulse-soft`, `animate-gradient-shift` in `tailwind.config.js` + `app.css`.
- **Textures/effects**: `bg-leaf-pattern`, `bg-water-ripple`, `.grain-overlay`, `.organic-card`, `.morphic-card`, `.glass-morphism` in `app.css`.
- **Tailwind safelist**: dynamic dark-mode and palette color classes are safelisted in `tailwind.config.js` — safe to use in Blade conditionals without purging.

## Repo-Specific Conventions

- **IP anonymization**: last octet (IPv4) / segment (IPv6) zeroed before storage — `ClickTracker::anonymizeIp()` and `PublicShortlinkController::anonymizeIp()`.
- **User-agent parsing**: `ClickTracker` has its own lightweight regex parser, no external library.
- **GeoIP**: `GeoipService` returns nulls by default (privacy-first); only localhost/private ranges map to "ID / Localhost".
- **Shortlink codes**: `ShortcodeGenerator` produces lowercase `Str::random(6)`; codes are matched case-insensitively (`LOWER()`). Reserved codes hardcoded in `ShortcodeGenerator::reserved()`. Suggestions append incrementing integers, then random suffixes.
- **Registration requires a unique `username`** (min 3, `[A-Za-z0-9_.]+`); a biolink is auto-provisioned from it.
- **Profile image**: PNG only, validated by extension + magic bytes (not MIME) in `BiolinkController::storeProfileImage()`; stored `storage/app/public/biolink/avatars/{random40}.png`; old file deleted on replace. Needs `storage:link`.
- **Email**: `log` mailer default; set SMTP in `.env` for real delivery.
- **Public docs route `/docs`** renders the `public.docs` view — unrelated to `docs/README.md`.
- **Splash enabled**: clicking a shortlink (active, or password-protected after unlock) shows `public/splash.blade.php` — 3s countdown via Alpine (`x-data="{ seconds: 3 }"`, `Alpine.start()` is required and now called in `resources/js/app.js`) before `window.location.href` redirect. `<noscript>` meta-refresh fallback included. Clicks are still recorded before the splash. A "Laporkan tautan ini" link (→ `/report`) is shown on the splash.
- **Report/abuse**: `/report` (`ReportController`) is reachable from the public navbar, public footer, dashboard sidebar + dashboard footer, and the splash page (all link to `route('report')`, flag icon `x-icon name="flag"`).
- **User dashboard reports**: `/dashboard/reports` (`DashboardController@reports` + `storeReport`) — authenticated users create reports and track progress. Status stepper maps DB enum `open`/`reviewing`/`resolved` to labels **Open/Review/Solved**; admin updates at `/admin/reports` flow through to the user view. `Report` uses `HasFactory`; tests in `tests/Feature/UserReportTest.php`.
- **Pricing** (`/pricing`, `public.pricing`) offers exactly 2 tiers: **Gratis Rp 0** (current features) and **Self-Hosting & Source Code** (contact `support@beznproject.com` / `nafiurohman@beznproject.com`). Linked from public navbar + footer.
- **Auth pages**: login has no "Remember me" checkbox; login shows a "Daftar Gratis" button, register shows a "Masuk" button (cross-links).
- **Turnstile**: protected by env `TURNSTILE_ENABLED` (default `true`; `false` in `phpunit.xml`). `TURNSTILE_SITE_KEY` is public in `.env.example`; `TURNSTILE_SECRET` must come from env only, never committed. Rule registered via `Validator::extendImplicit('turnstile')` in `AppServiceProvider` so missing tokens are rejected too. Widget = `components/turnstile.blade.php`; siteverify canonical `https://challenges.cloudflare.com/turnstile/v0/siteverify`.
- **Rate limits**: `POST /shorten` `throttle:10,1`, `POST /report` `throttle:5,1` (web.php); `POST /register` `throttle:5,1`, `POST /login` `throttle:10,1` (auth.php) + per-email `RateLimiter` in `LoginRequest`.
- **Admin bootstrapping**: `database/seeders/AdminSeeder.php` upserts the admin from `ADMIN_NAME/ADMIN_EMAIL/ADMIN_PASSWORD` env (skips when password empty); auto-run by `start.sh` and `docker/php/entrypoint.sh` after `SettingSeeder`. Fallback without env: `php artisan beznlink:make-admin <email>` (promotes existing user, keeps password unless `--password`; creates new admin + biolink if email unknown) — closure command in `routes/console.php`.
- **Backup**: `./backup.sh` → `backups/beznlink-<stamp>.sqlite.gz` (sqlite3 `.backup`, retain `BACKUP_KEEP` default 14). Cron: `0 2 * * * cd /var/www/beznlink && ./backup.sh`.
- **Dev docs**: `docs-dev/` is the live developer manual (setup, env, rate limits, Turnstile, AdminSeeder, SMTP, deploy, troubleshooting). `docs/README.md` is stale Indonesian docs.
- **No CI**: no `.github/` or `.gitlab-ci.yml`.
- **Push notification**: none. No web push / transactional email; `Notifiable` trait only.

## Git

- Repo is **initialized** (branch `main`), one commit (production-readiness), remote `origin = git@gitlab.com:bezn.project/beznlink.git`.
- Developer identity: `nafiurohman` / `nafiurohman25@gmail.com`.
- Push currently **blocked**: `/root/.ssh/id_ed25519.pub` is not registered in the GitLab account yet (`ssh -T git@gitlab.com` → Permission denied (publickey)). Add the pubkey to GitLab, then `git push -u origin main`.
