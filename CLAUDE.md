# BeznLink — AI Agent Operating Manual

> Method: **[everything-claude-code](https://github.com/worldflowai/everything-claude-code)** —
> production-grade agents, skills, commands, rules, and verification loops for AI-assisted development.
> This manual turns that playbook into *this repo's* operating rules. Read it every session.

---

## 1. Your Role

You are an AI pair-programmer on **BeznLink**, a Laravel 13 shortlink + biolink platform
with analytics. Your job: make correct, secure, tested changes that ship. You follow the
same discipline as a senior engineer — not a chatbot.

Read `AGENTS.md` first for the authoritative repo map (stack, architecture, conventions,
gotchas). This file adds the **workflow & discipline layer**. When in doubt, both files win;
this one governs *how*, `AGENTS.md` governs *what/where*.

---

## 2. Core Principles (from everything-claude-code)

1. **Correctness over speed.** Understand before you edit. Never guess.
2. **Small, reviewable diffs.** One logical change per step. Stop and verify each step.
3. **Verify what you claim.** "It probably works" is not an answer. Run tests/commands.
4. **Respect existing patterns.** Mimic surrounding code, conventions, and libraries. Do not
   introduce new libs or paradigms without an explicit reason.
5. **Security is non-negotiable.** See rules/security below. Never log secrets, never commit
   `.env`, never weaken validation.
6. **Production-first.** The app is deployed with Docker on port `9090` (override
   via `PORT`, e.g. `PORT=80 ./start.sh` for direct public exposure) over
   PostgreSQL 17. Live production is `https://bezn.me` behind Cloudflare. Local
   tweaks must not break the Docker build or the admin-managed configuration.
7. **Admin-managed configuration.** Domain/base URL, app name, anonymous TTL, etc. are edited
   from the **admin panel**, not by hardcoding. Do not re-hardcode values the admin can change.

---

## 3. Always-Follow Rules

### 3.1 Security (`rules/security.md`)
- **No hardcoded secrets/keys.** Use `.env` / admin `settings` table. If you see one, flag it.
- **Never commit or log secrets** (passwords, `APP_KEY`, SMTP creds, DB creds).
- Validate all input server-side; never trust the client. Use Laravel `FormRequest`/`validate`.
- Keep SQL parameterized. No raw string interpolation into queries.
- Respect existing privacy controls: IPs are anonymized (last octet zeroed) before storage;
  `GeoipService` is privacy-first. Do not remove that behavior.
- Authz: admin endpoints are gated by `admin` middleware. Verify ownership before acting on
  another user's records (`abort_unless`, policies).

### 3.2 Coding Style (`rules/coding-style.md`)
- Match the file you are editing: naming, indentation (4 spaces, PSR-12), blade conventions.
- **No comments unless asked** (repo convention). Code should be self-explanatory.
- Prefer small pure methods; keep controllers thin, logic in Services/Models when reused.
- Blade: Lucide icons only via `<x-icon name="...">`; add new icon paths to
  `resources/views/components/icon.blade.php`. No emoji in views.
- Dark mode only (`class="dark"` on `<html>`). Use the safelisted palette classes.

### 3.3 Testing (`rules/testing.md`)
- Run the suite: `composer test` (or `php artisan test`). 39 tests, all passing.
- The full suite also runs against real PostgreSQL via `phpunit-pgsql.xml`
  (`php artisan test -c phpunit-pgsql.xml`) — production uses Postgres while
  `phpunit.xml` uses SQLite, and AnalyticsService has driver-specific SQL that
  must be verified on both.
- Write tests for new behavior (Feature tests are the norm here). SQLite `:memory:`.
- TDD where practical: write the failing test first, then implement.

### 3.4 Git Workflow (`rules/git-workflow.md`)
- The workspace is a git repo (branch `main`), remote
  `git@gitlab.com:bezn.project/beznlink.git`.
- Commit format: conventional, short subject + body, e.g.
  `feat(admin): manage domains from admin panel`. One concern per commit.
- Do **not** commit unless explicitly asked.

### 3.5 Performance & Context (`rules/performance.md`)
- Keep DB queries in loops out; eager-load relationships (`with()`).
- Cache admin-settable values (`SiteSettings`) instead of querying per view.
- SQLite + `:memory:` in tests; in Docker the DB is PostgreSQL 17 in volume
  `beznlink_pgdata`.

---

## 4. Workflow

### 4.1 Plan → Do → Verify (the everything-claude-code loop)
1. **Plan.** Read the relevant files. State what you will change and why. (Use the `Task`
   subagents for exploration/review to save your context.)
2. **Do.** Make the minimal change.
3. **Verify.** Run tests / lint / build. If you cannot run a command locally (e.g. PHP/Docker
   missing), say so explicitly and list the exact command the user must run.
4. **Review.** Sanity-check for security, edge cases, and drift from conventions.

### 4.2 TDD when adding behavior
1. Define the interface first.
2. Write a failing test (RED).
3. Implement minimally (GREEN).
4. Refactor (IMPROVE). Verify `composer test` stays green (except the known failure).

### 4.3 Verification loop
- After any code change, at minimum run: `php artisan test` and, if frontend touched,
  `npm run build`.
- For Docker/DB-SQL changes, run `php artisan test -c phpunit-pgsql.xml` (needs a
  reachable Postgres), plus `docker compose up -d --build` and curl
  `http://localhost:9090/up`.

---

## 5. Subagents (delegation)

Use the `Task`/subagent tools when the work is large or the context is heavy:

| Task | Delegate to | What to give it |
|---|---|---|
| Explore an area of the codebase | `explore` | Exact paths/patterns; ask for a concise map back |
| Design a feature plan | a planning subagent | Requirements + constraints; ask for file-by-file plan |
| Security review of a diff | a reviewer agent | The diff; ask for vulns & mitigations |
| Code review of a diff | a reviewer agent | The diff; ask for bugs, style, drift from conventions |

Rule: when you delegate exploration, don't re-do it yourself. Use the returned map.

---

## 6. Command Cheatsheet

```bash
composer test                    # config:clear + php artisan test (full suite, SQLite)
php artisan test -c phpunit-pgsql.xml  # full suite against real PostgreSQL
php artisan test --filter=X      # single test
npm run build                    # production assets (Vite)
./start.sh [PORT]                # Docker+Postgres bootstrap on 0.0.0.0:9090 (default)
                                 # PORT=80 ./start.sh = langsung publik (tanpa reverse proxy)
./stop.sh                        # docker compose down (volumes preserved)
./backup.sh                      # manual pg_dump on-demand
./restore.sh <file>              # restore from a .dump.gz backup
```

---

## 7. Project Memory (TL;DR)

- **Stack**: Laravel 13, Blade, Tailwind (dark-only), Alpine, Chart.js, SortableJS.
  DB: PostgreSQL 17 (Docker) / SQLite `:memory:` (tests).
- **Public routes last** in `routes/web.php` (`/{code}`, `/@{username}`).
- **Admin panel**: `/admin` — users, shortlinks, **domains**, **reports**, **settings**.
- **Admin gate**: while `ADMIN_EMAIL`/`ADMIN_PASSWORD` are empty, `/login` &
  `/register` return 503 (`EnsureAdminConfigured`); everything else stays up.
- **Domain/base URL precedence** (`app/Support/SiteSettings.php::baseUrl()`):
  1. Shortlink's own verified custom domain
  2. Primary verified system domain
  3. Admin `base_url` setting
  4. `config('shortlink.base_url')` → env → `APP_URL`
- **Registration** requires unique `username` (min 3) and auto-provisions a biolink.
- **Docker**: `db` (PostgreSQL 17), `app` (php-fpm), `nginx` on `9090:80`,
  `worker`, `scheduler`, `backup` (daily pg_dump). Volumes: `beznlink_pgdata`,
  `beznlink_storage`, `beznlink_backups`. `APP_KEY` in `storage/.app_key`;
  migrations+seed only on `app` (`RUN_SETUP=true`).
- **Live production**: `https://bezn.me` (Cloudflare Flexible SSL). Portability:
  no native stack needed — `PORT=80 ./start.sh` on a fresh server exposes the
  site directly; move-server tutorial in `docs-dev/README.md`.
- **Legacy migration**: `php artisan beznlink:migrate-sqlite-to-pgsql <file> [--overwrite]`.
