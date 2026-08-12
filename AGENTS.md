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
- **Database**: PostgreSQL 17 (Docker volume `beznlink_pgdata`) — **satu-satunya database**. SQLite sudah dihapus total (kode, config, test, docs).
- **Testing**: PHPUnit (Pest plugin listed in composer.json `allow-plugins` but not installed — use `php artisan test`)

## Setup (one-time)

```bash
composer install --ignore-platform-req=ext-fileinfo
npm install            # .npmrc has ignore-scripts=true; skips postinstall
cp .env.example .env   # NOTE: .env.example is ABSENT in this workspace — create .env by hand if missing
php artisan key:generate
php artisan migrate --seed
php artisan storage:link   # required for biolink avatar uploads / public files
npm run build
```

`composer setup` runs the same pipeline (install → .env → key → migrate → build). `ext-fileinfo` is never used; composer platform override pins it.

> **PostgreSQL adalah satu-satunya database** (SQLite sudah dihapus). Local dev dan production sama-sama pakai PostgreSQL — local: koneksi `pgsql` ke instance Postgres yang bisa dijangkau (mis. container `bezn-pgtest` port 55432, lihat `phpunit.xml`); production: Postgres 17 di Docker (`beznlink_pgdata`). `DatabaseSeeder` cukup untuk isi dasar; system domains/base_url dari `SettingSeeder` (manual lokal, otomatis di Docker).

## Running

```bash
./start.sh [PORT] [--build] [--fresh]  # one-shot Docker+Postgres bootstrap: installs Docker
                                       # (sudo, once), creates .env.docker (+ random DB_PASSWORD),
                                       # builds image, up db/app/nginx/worker/scheduler/backup,
                                       # migrates + SettingSeeder + AdminSeeder, then serves
                                       # nginx on 0.0.0.0:<PORT> (default 9090)
./stop.sh                              # docker compose down (data volumes preserved)
./backup.sh                            # manual pg_dump on-demand → backups/
./restore.sh <file>                    # restore from a .dump.gz backup
composer dev                           # local dev loop (artisan serve + queue + pail + vite)
```

## Testing

```bash
composer test                          # config:clear + php artisan test
php artisan test                       # full suite (PostgreSQL — needs a reachable PG, lihat phpunit.xml) — 283 tests, all passing
php artisan test --filter=Name         # single test class
```

- 283 tests total, all passing on PostgreSQL (satu-satunya DB; SQLite sudah dihapus dari `phpunit.xml` dan repo).
- PHPUnit menargetkan PostgreSQL langsung (`phpunit.xml`): butuh Postgres yang bisa dijangkau dengan DB `beznlink_test` (mis. `docker run -d -p 55432:5432 -e POSTGRES_USER=beznlink -e POSTGRES_PASSWORD=testpass -e POSTGRES_DB=beznlink_test -e POSTGRES_INITDB_ARGS='encoding=UTF8 locale=C' postgres:17-alpine`; host perlu `ext-pgsql`).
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
  - Admin can **CRUD users** (create, edit, delete, toggle role — the `plan` field is no longer editable/admin-settable, it stays `free` by default), moderate all shortlinks, **manage system domains** (`/admin/domains`), **moderate user reports** (`/admin/reports` — abuse AND bug reports, filterable by type and status), edit **app-wide settings** (`/admin/settings`: app name, tagline, base URL, **splash ad code** — anonymous TTL is hardcoded and shown read-only), view **site analytics** (`/admin/analytics`), read the **developer documentation** (`/admin/docs`, 16 multi-page topics), and manage **database backups** (`/admin/backups`: create/list/download/restore/delete; legacy stream `/admin/backup`).
  - **Site analytics** (`/admin/analytics`): anonymous visitor tracking via `track-visit` middleware (`app/Http/Middleware/TrackSiteVisit.php`) on public GET-200 pages — bot UAs skipped, IP anonymized via `IpAnonymizer::anonymize()`, device/browser/OS parsed by `ClickTracker::parseUserAgent()`, rows in `site_visits` (ordered UUIDs, index `[path, created_at]`). Dashboard shows today/this-week visits & registrations (with % change vs previous period), 30-day Chart.js trend, devices, browsers, hourly, top pages & referrers.
  - **Backup manager** (`/admin/backups`): dumps live in `storage/app/backups` (volume `beznlink_backups`, shared with the `backup` container, mirrored to `./backups/`). `createBackup()` = `pg_dump -Fc` + gzip; restore requires typing the filename, creates a `pre-restore-*` safety dump first, then `pg_restore --clean --if-exists` + `optimize:clear`. Path traversal guarded by `resolveBackupPath()`. The `app` compose service mounts `beznlink_backups` at `storage/app/backups` and `docker/php/entrypoint.sh` mkdir+chowns it.
  - **Log viewer** (`/admin/logs`, 4 tabs): **Error** reads ALL `storage/logs/laravel-*.log` files server-side via `App\Support\LogInspector` (parses multi-line stack traces + extracts the exception message from the trailing JSON context — not just today's file, not browser console); **Sistem** = `site_visits`; **Login** = `login_logs`; **Aktivitas** = `activity_logs`. The view is hard-locked to the **14-day retention window** (no range selector) and each tab has an "Unduh Log (.log)" button (`admin.logs.download` → `AdminController::downloadLogs`). **The WAF-style `security_logs` feature was removed (v1.4.2)** — no Keamanan tab, no `LogSecurityEvents` middleware, no `SecurityLogger`; WAF handling is left to the reverse proxy/edge layer, and the table is dropped by `2026_08_12_000005_drop_security_logs_table`. **Retention: all logs (login/activity/site_visits tables + `laravel-*.log` files) auto-delete after 14 days via `beznlink:prune-logs` scheduled daily 03:40** — noted in the UI.
  - **Splash ads**: ad script is managed from `/admin/ads` (sidebar **Iklan**). Only Google AdSense script is supported. The script is rendered ONLY on `public/splash.blade.php` (trusted admin input; empty = off). No other page loads ads. Analytics (impressions/clicks) are tracked via the `ads` table. ToS/Privacy include the ad + cookie disclosure.
  - **Developer docs** (`/admin/docs`): content in `resources/views/admin/docs/pages/*.blade.php` (16 topics, sourced from `docs-dev/README.md`), listed from the `AdminController::DEV_DOCS` const.
  - **Admins never use the user dashboard**: login redirects admins to `/admin`, `EnsureUserDashboard` redirects them away from any `/dashboard/*`, and `redirectUsersTo` (bootstrap/app.php) sends an already-authenticated admin on `/login` straight to `/admin`. The user dashboard is for regular users only.
- **No `app/Http/Kernel.php`** — Laravel 13; middleware aliases live in `bootstrap/app.php`.
- **Console commands** are defined in `routes/console.php` (default `inspire` + `beznlink:make-admin`). No `app/Console/Commands/` directory.

## Production (Docker)

- Multi-container deployment: `db` (PostgreSQL 17), `app` (php-fpm), `nginx` (**port `9090:80`**), `worker` (queue:work), `scheduler` (schedule:work), `backup` (daily pg_dump).
- `./start.sh` (or `docker compose up -d --build`) → `http://localhost:9090`. See `Dockerfile`, `docker-compose.yml`, `docker/nginx/`.
- **Data lives in volumes**: `beznlink_pgdata` (PostgreSQL data), `beznlink_storage` (uploads, logs, `APP_KEY` at `storage/.app_key`, published build assets), `beznlink_backups` (dump archive). `docker compose down` preserves all three.
- **Autobackup**: `backup` service runs `docker/php/backup-loop.sh` — `pg_dump -Fc` daily at `BACKUP_AT` (default `02:00`), gzipped into `beznlink_backups` + mirrored to `./backups/` on the host, keeping only the newest `BACKUP_KEEP` files (default **5** — the oldest are deleted in full every run, so the folder always holds the 5 newest backups, safety `pre-restore-*` dumps included). Manual: `./backup.sh`; restore: `./restore.sh <file>`.
- Migrations + `SettingSeeder` + `AdminSeeder` run only on the `app` container (`RUN_SETUP=true`); worker/scheduler/backup skip DB setup.
- Override the host port via `PORT` (`.env.docker`): `docker compose up` uses `PORT=9090` by default.
- **Admin bootstrap gate**: while either `ADMIN_EMAIL` or `ADMIN_PASSWORD` is empty in `.env.docker`, `/login` and `/register` (GET & POST) answer HTTP 503 with `errors.admin-not-configured`. Landing page, anonymous shortener, shortlink redirects and biolink pages keep working. Set both values, then `./stop.sh && ./start.sh` (or `docker compose up -d app`).
- **nginx resolver**: `docker/nginx/default.conf` uses a `resolver 127.0.0.11` + `set $upstream_app app:9000` so nginx re-resolves the app container on each request instead of caching a dead IP after an `app` restart/rebuild.
- **Live production = `https://bezn.me`** (Cloudflare in front, Flexible SSL). On this server the aaPanel host nginx (`/www/server/panel/vhost/nginx/bezn.me.conf`) proxies `bezn.me` → `127.0.0.1:9090`; Docker stays on `9090`. Cloudflare sends `X-Forwarded-Proto`, so Laravel (`trustProxies at: '*'` + `fastcgi_param HTTPS $http_x_forwarded_proto`) detects HTTPS correctly — do not override `X-Forwarded-Proto` in a proxy in front of Cloudflare.
- **Portability**: no native PHP/Postgres/nginx install is required — the whole stack is Docker. On a fresh server with nothing on port 80, `PORT=80 ./start.sh` serves the site directly (no reverse proxy needed); then point `bezn.me` (Cloudflare, Flexible) at the new IP. Full move-server tutorial: `docs-dev/README.md` → *Pindah Server (migrasi dengan Docker)*.

## Base Domain & Custom Domains

- **Effective base URL is resolved at runtime by `SiteSettings::baseUrl()`** (app/Support/SiteSettings.php):
  1. Verified custom domain attached to the link (`domain_id`)
  2. Primary system domain (`is_primary` + `is_verified` + `user_id IS NULL`)
  3. `settings` table key `base_url`
  4. `config('shortlink.base_url')` → `SHORTLINK_BASE_URL` env → `APP_URL`
- Admin manages **system domains** at `/admin/domains` (add with empty "Pemilik" → system domain; "Utama" checkbox → primary; verify or manually toggle). The **`base_url`, app name, tagline, and anonymous TTL** are edited at `/admin/settings`. `config('shortlink.base_url')`/`SHORTLINK_BASE_URL` is only the final fallback — the admin panel is the source of truth in production.
- `migrate:fresh --seed` runs only `DatabaseSeeder`. The **`bezn.me`** (primary) / `beznlink.xyz` system domains + `base_url` setting come from **`SettingSeeder`**, which is not auto-run locally — invoke `php artisan db:seed --class=SettingSeeder` to get them (Docker runs it automatically). `SettingSeeder` syncs `base_url` to the primary domain's URL (`https://bezn.me`).
- **Custom domains are not yet released to end users.** `/dashboard/domains` and `/admin/domains` are **admin-only** and list **system domains only** (`user_id IS NULL`); the legacy `/dashboard/domains` page 403s non-admins. **User-owned domains** (from accepted requests) are managed on the admin **Domain User** page (`/admin/domain-requests`, sidebar "Domain User" — `AdminDomainRequestController::index` lists them with inline edit). **Verified system domains are selectable by every user** when creating/editing a shortlink (a "Domain" dropdown on the dashboard forms, `ShortlinkController::verifiedDomains()`); users whose plan is in `custom_domain_plans` can also pick their own verified domains. `SHORTLINK_AUTO_VERIFY_DOMAINS=true` auto-verifies without a DNS TXT check.
- **Req Domain (donation-gated custom domains)** — end users request a personal custom domain via `/dashboard/domain-requests` (sidebar link "Req Domain"; `DomainRequestController`, routes in `routes/web.php`). The form collects name/email/phone/donor name/host/target + mandatory TOS/privacy/donation checkboxes; duplicates against `domain_requests.requested_host` and `domains.host` are rejected; a user who already owns a domain **or** has a pending request cannot submit (`store` guard, `create` view shows an info card). Statuses: `pending` → `accepted`/`declined` (admin review at `/admin/domain-requests`, `AdminDomainRequestController`; the admin-written subject/body are **stored** in `mail_subject`/`mail_body`, **no email is sent** — a "Kirim via Email" mailto button on the review page opens the admin's mail client; user sees the stored message as "Pesan dari admin") → `verified` (user performs DNS verification themselves via the copy-paste CNAME+TXT guide in `dashboard/domain-requests/_dns-guide.blade.php` — CNAME target is the bare host, no scheme). The show page does a **live check first** (`Domain::dnsStatus()` via `app/Support/DnsResolver.php`, public DNS + an HTTP probe) and the **verify button only appears once the domain is both delegated AND TXT-valid globally**: delegation = a literal CNAME pointing at `Domain::cnameTarget()`, OR the host actually reaching the BeznLink origin (`DnsResolver::reachesOrigin()` — GET `https://`/`http://` root: 302→base host counts, 200 with `build/assets/` marker counts; cached 60s; apex domains behind a proxied CDN/Cloudflare flatten the CNAME into A records so the probe is the reliable signal). TXT must still hold the ownership token. `POST /dashboard/domain-requests/{r}/verify` runs `Domain::verifyWithDns()` which requires `Domain::allDnsRecordsValid()`. Accepting creates a user-owned, unverified `Domain` (`target_type` = `biolink`|`redirect` from `DomainRequest`; a `biolink` domain renders the user's biolink at the bare root via `ResolveCustomDomain`). **Each user is limited to 1 domain** — enforced on user `store`, admin `accept`, and admin `storeDomain`/`updateDomain`. Admin can also delete requests. A **free user with an accepted/verified request can use their own domains** (`ShortlinkController::userMayUseOwnDomains()`), even without a paid plan. `DomainRequest` uses `HasFactory`; tests in `tests/Feature/DomainRequestTest.php`. **`base_url` resolution note:** `SiteSettings::baseUrl()` falls back to `config('app.url')` when `SHORTLINK_BASE_URL` is empty; `config/shortlink.php` uses `env('SHORTLINK_BASE_URL') ?: env('APP_URL', 'http://localhost')` so an empty `SHORTLINK_BASE_URL=` in `.env` doesn't break public pages.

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
- **Primary keys are ordered UUIDs** (`app/Models/Concerns/UsesOrderedUuids` = `HasUuids` + `Str::orderedUuid()`) on all app tables (`users`, `shortlinks`, `biolinks`, `biolink_items`, `clicks`, `domains`, `reports`, `settings`). FK columns are `uuid`; ordered UUIDs keep `orderBy('id')` chronological. Framework tables (`jobs`, `failed_jobs`, `job_batches`, `sessions`, `cache`) keep Laravel defaults. **Do not cast ids to int.** To convert a legacy bigint database in place: `php artisan beznlink:convert-ids-to-uuid` (idempotent, `--dry-run`, transactional; restores FKs/nullability/indexes, rewrites the polymorphic `clicks.link_id` once, drops only clicks whose target link was deleted).
- **Shortlink codes**: `ShortcodeGenerator` produces lowercase `Str::random(6)`; codes are matched case-insensitively (`LOWER()`). Reserved codes hardcoded in `ShortcodeGenerator::reserved()`. Suggestions append incrementing integers, then random suffixes.
- **Registration requires a unique `username`** (min 3, `[A-Za-z0-9_.]+`); a biolink is auto-provisioned from it. The register form runs a **live availability check** (`GET /username/check`, `RegisteredUserController@checkUsername`, Alpine `usernameChecker` in `resources/js/app.js`) that rejects taken usernames before submit.
- **Username freed on account deletion**: both `ProfileController::destroy` and `AdminController::destroyUser` explicitly delete the user's biolink + shortlinks before the user (not relying on FK cascade) so the username is reusable immediately. If a legacy DB still holds orphaned biolinks (account deleted but row left, e.g. migrated from SQLite), free them via `php artisan beznlink:cleanup-orphaned-biolinks` (`--dry-run` to preview).
- **Profile image**: PNG only, validated by extension + magic bytes (not MIME) in `BiolinkController::storeProfileImage()`; stored `storage/app/public/biolink/avatars/{random40}.png`; old file deleted on replace. Needs `storage:link`.
- **Biolink item types** (`BiolinkItem::TYPES`): only `link`, `social`, `contact`, `donate`. Retired types (`video`, `gallery`, `product`) are removed from the editor; a migration deletes legacy rows, and `_biolink_render` skips any type outside the list (defense in depth). Unknown types submitted to the controller fall back to `link`. **All social buttons** render as one horizontal `flex flex-wrap` row at the top of the page (right below the header, above the cards) — no matter where they sit in the editor (`$socials`/`$cards` split in `_biolink_render`). Link/donate cards use `border-2` (transparent unless `outline`) so every button style shares one height.
- **Biolink button alignment**: `biolinks.buttons_align` (`center` default | `left`) set in the editor ("Posisi Tombol") controls the header alignment plus link/donate card, contact card, and social-row justification via `public._biolink_render`.
- **Biolink link spacing**: the item list container uses `space-y-5` (20px) in `_biolink_render` so stacked buttons never look cramped.
- **Email**: `log` mailer default; set SMTP in `.env` for real delivery.
- **Public docs route `/docs`** renders the `public.docs` view — unrelated to `docs/README.md` or `docs-dev/`. `docs-dev/README.md` is the live developer manual (setup, env, deploy, troubleshooting); source for the admin docs pages at `/admin/docs`.
- **SEO**: `/sitemap.xml` (`public.sitemap`) lists the public marketing pages (shortlinks/biolinks excluded) using `SiteSettings::baseUrl()`; `public/robots.txt` references it. The public layout (`public/_layout.blade.php`) ships meta description, canonical, Open Graph + Twitter Card tags (og image `public/og-image.png`).
- **Splash enabled**: clicking a shortlink (active, or password-protected after unlock) shows `public/splash.blade.php` — 3s countdown via Alpine (`x-data="{ seconds: 3 }"`, `Alpine.start()` is required and now called in `resources/js/app.js`) before `window.location.href` redirect. `<noscript>` meta-refresh fallback included. Clicks are still recorded before the splash. A "Laporkan tautan ini" link (→ `/report`) is shown on the splash.
- **Report/abuse**: `/report` (`ReportController`) is reachable from the public navbar, public footer, dashboard sidebar + dashboard footer, and the splash page (all link to `route('report')`, flag icon `x-icon name="flag"`).
- **Bug/error reports**: `/report/bug` (`ReportController@createBug`/`storeBug`) — public form (guest or logged-in) with `type='bug'`, bug-specific categories (`shortlink`, `biolink`, `analytics`, `dashboard`, `auth`, `qr`, `other`). Reuses the `reports` table; admin reviews/solves at `/admin/reports` with the same status flow and a `type` filter (abuse/bug). Linked from the public footer (`x-icon name="bug"`).
- **User dashboard reports**: `/dashboard/reports` (`DashboardController@reports` + `storeReport`) — authenticated users create reports and track progress. Status stepper maps DB enum `open`/`reviewing`/`resolved` to labels **Open/Review/Solved**; admin updates at `/admin/reports` flow through to the user view. `Report` uses `HasFactory`; tests in `tests/Feature/UserReportTest.php`.
- **Pricing** (`/pricing`, `public.pricing`) offers exactly 2 tiers:
  - **Gratis Rp 0** — all core features (shortlinks, biolink, analytics, QR, password/expiry, splash).
  - **Donasi** — supports development; as a thank-you the donor gets a **custom domain** (via the Req Domain flow, donation-gated). The donation button uses `config('shortlink.donate_url')` (`SHORTLINK_DONATE_URL`, default `https://teer.id/beznproject`) and is wired into the public navbar/footer, splash page, dashboard sidebar, pricing, home, and the biolink marketing page (`/bio`).
  - **Self-hosting was removed as a product tier** (no `/self-hosting` or `/self-hosting/docs` routes/views, no admin docs page). If someone wants the source code, they contact `support@beznproject.com` directly — nothing in the app markets it anymore.
- **Auth pages**: login accepts **email OR username** (case-insensitive) via `LoginRequest` + `User::findByLogin()` scope (no separate username field in the form, one `login` field); no "Remember me" checkbox; login shows a "Daftar Gratis" button, register shows a "Masuk" button (cross-links).
- **Turnstile**: protected by env `TURNSTILE_ENABLED` (default `true`; `false` in `phpunit.xml`). `TURNSTILE_SITE_KEY` is public in `.env.example`; `TURNSTILE_SECRET` must come from env only, never committed. Rule registered via `Validator::extendImplicit('turnstile')` in `AppServiceProvider` so missing tokens are rejected too. Widget = `components/turnstile.blade.php`; siteverify canonical `https://challenges.cloudflare.com/turnstile/v0/siteverify`.
- **Rate limits**: `POST /shorten`, `POST /report`, `POST /report/bug`, `POST /register`, `POST /login` semua `throttle:30,1`; `POST /{code}` (unlock) `throttle:30,1`; `GET /s/check` & `GET /username/check` `throttle:60,1`; signed `verify-email` & `verification.send` `throttle:15,1`. Plus per-email `RateLimiter` (10 percobaan) in `LoginRequest`.
- **Username & email are two distinct entities**: both are unique columns (the PK is `id`); `username` is **never derived from email**. Registration requires an explicit username; the admin user form requires an explicit username (no email-prefix fallback); `beznlink:make-admin` requires `--username` for new accounts; `AdminSeeder` only sets a username/biolink when `ADMIN_USERNAME` env is provided (admin without it gets no username/biolink).
- **Admin bootstrapping**: `database/seeders/AdminSeeder.php` upserts the admin from `ADMIN_NAME/ADMIN_EMAIL/ADMIN_USERNAME/ADMIN_PASSWORD` env (skips when password empty; username optional but never derived from email); auto-run by `start.sh` and `docker/php/entrypoint.sh` after `SettingSeeder`. Fallback without env: `php artisan beznlink:make-admin <email> --username=<nama>` (promotes existing user, keeps password unless `--password`; creates new admin + biolink if email unknown — `--username` required) — closure command in `routes/console.php`.
- **Backup**: `./backup.sh` → `backups/beznlink-<stamp>.dump.gz` (`pg_dump -Fc` via the `db` container, retain `BACKUP_KEEP` default **5** — always the newest 5, oldest deleted in full, `pre-restore-*` safety dumps pruned too). Restore: `./restore.sh <file>`. Automatic daily backups run in the `backup` container (`docker/php/backup-loop.sh`, `BACKUP_AT` default `02:00`). Admin bisa unduh backup langsung dari panel admin (`/admin/backup`) — streaming `pg_dump` dari container app (`AdminController::downloadBackup`).
- **Dev docs**: `docs-dev/` is the live developer manual (setup, env, rate limits, Turnstile, AdminSeeder, SMTP, deploy, troubleshooting). `docs/README.md` is stale Indonesian docs.
- **No CI**: no `.github/` or `.gitlab-ci.yml`.
- **Push notification**: none. No web push / transactional email; `Notifiable` trait only.

## Git

- Repo is **initialized** (branch `main`), remote `origin = git@gitlab.com:bezn.project/beznlink.git`.
- Developer identity: `nafiurohman` / `nafiurohman@beznproject.com`.
- SSH key registered: `ssh -T git@gitlab.com` → `Welcome to GitLab, @bezn.project!` (push works).
- Production live at `https://bezn.me`; full move-server workflow in `docs-dev/README.md` → *Pindah Server*.
