# Portal Perpustakaan Cendekia — Deployment Guide (Vercel + Supabase)

This guide covers deploying the Laravel 13 application to **Vercel** using the
**Container Runtime (Docker + FrankenPHP)** with **Supabase PostgreSQL** as the
production database and **Supabase Storage** for images.

- Vercel Container docs: https://vercel.com/docs/functions/runtimes/container
- FrankenPHP Laravel docs: https://frankenphp.dev/docs/laravel/

---

## Project Overview

Public pages: Homepage, Katalog, Book Detail, Berita, Pengumuman, Fasilitas,
Profil, Visi-Misi, Program Studi, Kontak.
Admin panel: Login, Dashboard, Buku, Permintaan Buku, Berita, Pengumuman,
Profil Institusi.

---

## What Was Prepared (summary)

| Area | Change |
|------|--------|
| Vercel runtime | Old `@vercel/php`/`@vercel/static-build` `vercel.json` replaced with `{"version": 2}` + root `Dockerfile` (Container preset). |
| Container | 3-stage `Dockerfile` (Vite build → Composer prod deps → FrankenPHP runtime), `Caddyfile`, `.dockerignore`. |
| PostgreSQL | `config/database.php` pgsql block fully env-driven, `sslmode`, pooler notes. `books` migration `year` → `integer`. |
| Storage | `league/flysystem-aws-s3-v3` installed; `supabase` S3 disk in `config/filesystems.php`. Controllers now write to `config('filesystems.default')`. |
| Helpers | `app/helpers.php`: `imageUrl()`, `getNewsImage()`, `getBookImage()`, `getAnnouncementImage()` — local-or-cloud resolution with fallbacks. |
| Views | Public + admin views now use the shared helpers; broken placeholder fixed. |
| Migration tool | `php artisan storage:sync` copies existing local images → Supabase Storage. |
| Admin login | Created missing `resources/views/admin/auth/login.blade.php` (was never committed; `/admin/login` returned 500). |

---

## Prerequisites

- PHP 8.3+ (local dev)
- Composer
- Node.js 20+ (24 used in the Docker build)
- A **Vercel** account
- A **Supabase** account (PostgreSQL + Storage)
- **Docker** (only needed to build/verify the image locally — not required on Vercel)

---

## Step 1 — Supabase Database Setup

1. Create a new project at https://supabase.com
2. Open **Connect → Connection string** and copy:
   - `DB_HOST` — e.g. `db.<project-ref>.supabase.co`
   - `DB_PORT` — `5432` (session pooler / direct) **or** `6543` (transaction pooler)
   - `DB_DATABASE` — `postgres`
   - `DB_USERNAME` — e.g. `postgres.<project-ref>`
   - `DB_PASSWORD` — your Supabase database password
3. Always set `DB_SSLMODE=require` (Supabase requires TLS).

> The `pgsql` config in `config/database.php` reads all of these from
> environment variables — nothing is hard-coded.

### Choosing a pooler port

| Mode | DB_PORT | Notes |
|------|---------|-------|
| Session pooler / direct | `5432` | Simple; use for migrations and admin work. |
| Transaction pooler | `6543` | Recommended for serverless/long-lived connections; pair with `DB_SSLMODE=require`. |

---

## Step 2 — Supabase Storage Setup (images)

1. In Supabase Dashboard → **Storage**, create a bucket (e.g. `portal-perpustakaan`).
   Make it **public** if you want images publicly readable, or use signed URLs.
2. Open **Storage → Settings → S3 compatibility** (or the API keys page) and copy:
   - Access Key ID → `SUPABASE_STORAGE_KEY`
   - Secret Access Key → `SUPABASE_STORAGE_SECRET`
   - Endpoint → `SUPABASE_STORAGE_ENDPOINT` (e.g. `https://<project-ref>.supabase.co/storage/v1`)
   - Public/base URL → `SUPABASE_STORAGE_URL`
     (e.g. `https://<project-ref>.supabase.co/storage/v1/object/public/<bucket>`)
3. Region is usually `us-east-1` (`SUPABASE_STORAGE_REGION`).
4. Path-style endpoint is typically required → `SUPABASE_STORAGE_USE_PATH_STYLE=true`.

Set `FILESYSTEM_DISK=supabase` in production so **new uploads** go to Supabase
Storage. Locally it stays `public` (unchanged behavior).

---

## Step 3 — Environment Variables (Vercel)

Set these in **Vercel → Project Settings → Environment Variables**.
**Never commit real credentials.**

### A. Application

```
APP_NAME="Portal Perpustakaan Cendekia"
APP_ENV=production
APP_DEBUG=false
APP_KEY=base64:<generate with: php artisan key:generate --show>
APP_URL=https://<your-project>.vercel.app
APP_MAINTENANCE_DRIVER=file
```

### B. PostgreSQL (Supabase)

```
DB_CONNECTION=pgsql
DB_HOST=db.<project-ref>.supabase.co
DB_PORT=6543
DB_DATABASE=postgres
DB_USERNAME=postgres.<project-ref>
DB_PASSWORD=<supabase-db-password>
DB_SSLMODE=require
DB_CHARSET=utf8
```

### C. Supabase Storage (S3-compatible)

```
FILESYSTEM_DISK=supabase
SUPABASE_STORAGE_KEY=<s3-access-key-id>
SUPABASE_STORAGE_SECRET=<s3-secret-access-key>
SUPABASE_STORAGE_BUCKET=<bucket-name>
SUPABASE_STORAGE_ENDPOINT=https://<project-ref>.supabase.co/storage/v1
SUPABASE_STORAGE_URL=https://<project-ref>.supabase.co/storage/v1/object/public/<bucket-name>
SUPABASE_STORAGE_REGION=us-east-1
SUPABASE_STORAGE_USE_PATH_STYLE=true
```

### D. Session / Cache / Queue (database-backed — no Redis needed)

```
SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database
```

> `SESSION_DRIVER=database`, `CACHE_STORE=database` and `QUEUE_CONNECTION=database`
> all use tables created by the standard Laravel migrations
> (`create_cache_table`, `create_jobs_table`), so they work on Supabase PostgreSQL
> without extra services.

---

## Step 4 — Run Migrations (once, against Supabase)

Run migrations against the Supabase database **before** the first deploy.
This creates the schema only — it does **not** delete or reset existing data.

```bash
# Point your local .env at Supabase temporarily, or run from a machine with access:
DB_CONNECTION=pgsql DB_HOST=... DB_PORT=6543 DB_DATABASE=postgres \
DB_USERNAME=... DB_PASSWORD=... DB_SSLMODE=require \
php artisan migrate --force
```

All migrations are PostgreSQL-compatible (the `books` migration `year` column
was corrected to `integer`).

> Do **not** run `migrate:fresh` — it would wipe data.

---

## Step 5 — Migrate Existing Images to Supabase Storage

The old images live locally under `storage/app/public/` and are **not tracked
by git**, so they will not be in Vercel's build context. Two options:

**Option A — sync them to Supabase Storage (recommended):**

```bash
# with Supabase Storage env vars set (locally or in Vercel)
php artisan storage:sync --dry-run --to=supabase   # preview
php artisan storage:sync --to=supabase             # copy
```

This copies every file from the local `public` disk to the `supabase` disk
without deleting anything.

**Option B — commit them to git:**

```bash
git add storage/app/public
git commit -m "Add existing uploaded images"
```

Either way, the image helpers resolve local files first, then fall back to the
cloud disk, so old images keep working.

---

## Step 6 — Deploy to Vercel (Container Runtime)

1. Push the repository to GitHub (or import the local folder).
2. In Vercel, **create/import the project**.
3. Make sure Vercel uses the **Container** preset. The root `Dockerfile`
   selects it automatically; if Vercel detects another framework, force it:

   ```bash
   vercel project update --framework container --yes
   ```

   (Alternatively rename `Dockerfile` → `Dockerfile.vercel`, which always wins.)
4. Set all environment variables from **Step 3** (Production + Preview + Development
   as needed).
5. Deploy. Vercel builds the image and runs its `CMD`
   (`frankenphp run --config /etc/caddy/Caddyfile --adapter caddyfile`), which
   listens on **port 80**.

> **No `config:cache` is run during the build** — it would freeze build-time
> values and ignore Vercel's runtime environment variables.

### Build context note

`.dockerignore` excludes `.env*`, `node_modules`, `vendor`, `public/build`,
`tests`, and `docs` — secrets and local artifacts are never baked into the image.

---

## Step 7 — Verify Deployment

1. Visit the deployed URL → public homepage renders.
2. Check `/books`, `/books/1`, `/news`, `/announcements`, `/fasilitas`,
   `/profil`, `/visi-misi`, `/program-studi`, `/kontak`.
3. Log in at `/admin/login` with an admin account.
4. Test admin CRUD (books, news, announcements, profile) — uploads should land
   in Supabase Storage and images should display.
5. Verify old images still display.

---

## Environment Variables — Complete Reference

| Group | Variable | Purpose |
|-------|----------|---------|
| **APP** | `APP_NAME`, `APP_ENV`, `APP_KEY`, `APP_DEBUG`, `APP_URL`, `APP_MAINTENANCE_DRIVER` | Core Laravel settings |
| **PostgreSQL** | `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`, `DB_SSLMODE`, `DB_CHARSET` | Supabase database |
| **Storage** | `FILESYSTEM_DISK`, `SUPABASE_STORAGE_KEY`, `SUPABASE_STORAGE_SECRET`, `SUPABASE_STORAGE_BUCKET`, `SUPABASE_STORAGE_ENDPOINT`, `SUPABASE_STORAGE_URL`, `SUPABASE_STORAGE_REGION`, `SUPABASE_STORAGE_USE_PATH_STYLE` | Supabase Storage (S3) |
| **Session** | `SESSION_DRIVER` | `database` |
| **Cache** | `CACHE_STORE` | `database` |
| **Queue** | `QUEUE_CONNECTION` | `database` |

---

## Local Development (unchanged)

Local development keeps **MySQL**:

1. `.env` → `DB_CONNECTION=mysql` with your local credentials.
2. `composer install`
3. `npm install && npm run build`
4. `php artisan storage:link`
5. `php artisan serve`

Local uploads still go to the `public` disk (`storage/app/public`), served via
the `/storage` symlink — exactly as before.

---

## Database Migration Details (PostgreSQL-compatible)

1. `0001_01_01_000000_create_users_table.php`
2. `0001_01_01_000001_create_cache_table.php`
3. `0001_01_01_000002_create_jobs_table.php`
4. `2026_12_26_150420_create_institution_profiles_table.php`
5. `2026_12_26_150421_create_director_messages_table.php`
6. `2026_12_26_150422_create_vision_missions_table.php`
7. `2026_12_26_150423_create_study_programs_table.php`
8. `2026_12_26_150424_create_facilities_table.php`
9. `2026_12_26_150425_create_news_table.php`
10. `2026_12_26_150426_create_announcements_table.php`
11. `2026_12_26_150427_create_books_table.php` (**fixed** `year` → `integer`)
12. `2026_12_26_150435_create_book_requests_table.php`
13. `2026_12_26_153036_add_role_to_users_table.php`

---

## Important Files

- `vercel.json` — Vercel config (`{"version": 2}` for Container preset)
- `Dockerfile` — 3-stage FrankenPHP image build
- `Caddyfile` — FrankenPHP/Caddy config (serves `public/`, `try_files` → `index.php`)
- `.dockerignore` — excludes secrets/deps/build output from the image
- `config/database.php` — PostgreSQL (Supabase) connection, fully env-driven
- `config/filesystems.php` — `supabase` S3 disk + default disk
- `app/helpers.php` — `imageUrl()`, `getNewsImage()`, `getBookImage()`, `getAnnouncementImage()`
- `app/Console/Commands/SyncStorageToSupabase.php` — `storage:sync` command
- `.env.example` — documented template (no real credentials)
- `docs/deployment/DEPLOYMENT-REPORT.md` — full audit + test report
