# Portal Perpustakaan Cendekia — Deployment Preparation Report

**Scope:** Prepare the Laravel 13 + Vite application for deployment on **Vercel**
using the **Container Runtime (Docker + FrankenPHP)**, with **Supabase
PostgreSQL** as the production database and **Supabase Storage** for images —
without touching the public/admin design, features, or existing data.

**Date:** 2026-12-27

---

## 1. Executive Summary

The project was audited end-to-end and prepared for deployment. All blockers
were fixed:

- ✅ Vercel config switched from the deprecated `@vercel/php` runtime to the
  **Container Runtime** (root `Dockerfile` + `Caddyfile` + `{"version":2}`).
- ✅ Supabase PostgreSQL connection made fully environment-driven (host, port,
  pooler, TLS) — no hard-coded credentials.
- ✅ Supabase Storage (S3-compatible) wired in; uploads now go to the configured
  default disk (Supabase in production, `public` locally).
- ✅ Image helpers (`imageUrl()`, `getNewsImage()`, `getBookImage()`,
  `getAnnouncementImage()`) implemented and used everywhere.
- ✅ Missing admin login view created (`/admin/login` previously returned **500**).
- ✅ `books` migration `year` → `integer` (PostgreSQL compatibility).
- ✅ Existing local images can be migrated to Supabase Storage via a new
  `storage:sync` artisan command.

**No data was deleted. No `migrate:fresh` was run. No GitHub push or Vercel
deployment was performed.** Local `.env` still uses MySQL (unchanged).

---

## 2. Files Modified

| File | Change |
|------|--------|
| `vercel.json` | Replaced old `@vercel/php` / `@vercel/static-build` config with `{"version": 2}` (Container preset). |
| `composer.json` | Added `league/flysystem-aws-s3-v3: ^3.35`; registered `app/helpers.php` in `autoload.files`. |
| `composer.lock` | Updated by Composer. |
| `config/database.php` | `pgsql` block documented + fully env-driven; Supabase pooler (5432/6543) and `sslmode` notes. |
| `config/filesystems.php` | `supabase` S3 disk: `region`, `use_path_style_endpoint` now env-driven. |
| `database/migrations/2026_12_26_150427_create_books_table.php` | `year` column → `integer` (PostgreSQL-compatible). |
| `app/Http/Controllers/Admin/BookController.php` | Uploads/deletes use `config('filesystems.default')`; added `deleteImage()` (cleans local + configured disk). |
| `app/Http/Controllers/Admin/NewsController.php` | Same as above. |
| `app/Http/Controllers/Admin/AnnouncementController.php` | Same as above. |
| `app/Http/Controllers/Admin/InstitutionProfileController.php` | Same as above (logo). |
| `resources/views/public/home.blade.php` | Local `$imageUrl` closure → delegates to global `imageUrl()`. |
| `resources/views/public/katalog.blade.php` | Local `$getBookImage` closure → delegates to `getBookImage()`. |
| `resources/views/public/daftar-berita.blade.php` | Local `$getNewsImage` closure → delegates to `getNewsImage()`. |
| `resources/views/public/detail-buku.blade.php` | Fixed broken `public/images/placeholder-book.jpg` → `asset('images/book-placeholder.svg')`. |
| `resources/views/admin/news/{index,create,edit}.blade.php` | `Storage::url(...)` / inline logic → `imageUrl(...)`. |
| `resources/views/admin/books/{index,create,edit}.blade.php` | Same. |
| `resources/views/admin/announcements/{index,create,edit}.blade.php` | Same. |
| `resources/views/admin/institution-profile/edit.blade.php` | Same (logo). |
| `.env.example` | Full documented Supabase template (APP / PostgreSQL / Storage / Session / Cache / Queue) — no real credentials. |
| `.gitignore` | Confirms `.env` is ignored. |

---

## 3. Files Added

| File | Purpose |
|------|---------|
| `Dockerfile` | 3-stage build: Vite assets → Composer prod deps → FrankenPHP runtime (listens on port 80). |
| `Caddyfile` | FrankenPHP/Caddy config: `root /app/public`, `php_server { try_files {path} index.php }`. |
| `.dockerignore` | Excludes `.env*`, `node_modules`, `vendor`, `public/build`, `tests`, `docs` from the image. |
| `app/helpers.php` | Global helpers: `imageUrl()`, `getNewsImage()`, `getBookImage()`, `getAnnouncementImage()`. |
| `app/Console/Commands/SyncStorageToSupabase.php` | `storage:sync` — copies local public-disk files → Supabase Storage. |
| `resources/views/admin/auth/login.blade.php` | **Missing view restored** — `/admin/login` previously threw `View [admin.auth.login] not found` (500). |
| `public/images/book-placeholder.svg` | Book cover placeholder. |
| `public/images/news-placeholder.svg` | News/health-check placeholder. |
| `docs/deployment/DEPLOYMENT-GUIDE.md` | Full step-by-step deployment guide. |
| `docs/deployment/DEPLOYMENT-REPORT.md` | This report. |

---

## 4. Dependencies Installed

- **`league/flysystem-aws-s3-v3` `^3.35`** (+ transitive `aws/aws-sdk-php`,
  `flysystem`) — required for the Supabase S3-compatible disk.
- Verified present in `composer.json` `require` and `vendor/`.
- `composer dump-autoload -o` and `package:discover` ran successfully.

**npm:** no new dependencies. `npm run build` succeeds.

---

## 5. Test Results

| Test | Result |
|------|--------|
| `php -l` on all changed/added PHP files | ✅ No syntax errors (9/9) |
| `composer validate` | ✅ `./composer.json is valid` |
| `composer dump-autoload -o` | ✅ 8471 classes |
| `npm ci --dry-run` (lock sync) | ✅ up to date |
| `npm run build` | ✅ built in ~881 ms |
| `php artisan view:cache` | ✅ all Blade templates compile |
| `php artisan route:list` | ✅ 45 routes |
| `php artisan migrate:status` | ✅ 13 migrations, all **Ran** |
| Helper functions loaded | ✅ `imageUrl`, `getNewsImage`, `getBookImage`, `getAnnouncementImage` = YES |
| Public page render (`/`, `/books`, `/books/1`, `/news`, `/announcements`, `/fasilitas`, `/profil`, `/visi-misi`, `/program-studi`, `/kontak`) | ✅ all **200** |
| Admin login page render (`/admin/login`) | ✅ **200** (was 500 before fix) |
| Admin login POST (bad credentials) | ✅ **302** redirect (graceful, no 500) |
| `storage:sync --dry-run --to=supabase` | ✅ found 7 files, no writes |
| `storage:sync` same-disk guard | ✅ refuses (exit 1) |
| Data integrity | ✅ Books=12, News=3, Announcements=3, Profiles=1, Users=1 (unchanged) |
| Production-mode helper resolution (simulated `default=supabase`) | ✅ cloud uploads → Supabase URL; bare filenames → fallback; old local files → local URL |
| **Docker build** | ⚠️ **Not run — Docker is not installed on this machine (`DOCKER_NOT_FOUND`)** |

> **Docker build was NOT verified.** The Dockerfile follows the official
> FrankenPHP + Vercel Container patterns, but it has not been built here.

---

## 6. Environment Variables to Fill in Vercel

Set in **Vercel → Project Settings → Environment Variables**.
**Never commit real credentials.**

### A. Application
```
APP_NAME="Portal Perpustakaan Cendekia"
APP_ENV=production
APP_DEBUG=false
APP_KEY=base64:<php artisan key:generate --show>
APP_URL=https://<your-project>.vercel.app
APP_MAINTENANCE_DRIVER=file
```

### B. PostgreSQL (Supabase)
```
DB_CONNECTION=pgsql
DB_HOST=db.<project-ref>.supabase.co
DB_PORT=6543                 # transaction pooler (or 5432 for session/direct)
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

### D. Session / Cache / Queue (database-backed, no Redis)
```
SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database
```

---

## 7. Manual Deployment Steps

1. **Supabase DB** — create project; copy connection string values (host, port,
   database, username, password).
2. **Supabase Storage** — create a bucket; copy S3 access key, secret, endpoint,
   public URL.
3. **Run migrations once** against Supabase:
   ```bash
   DB_CONNECTION=pgsql DB_HOST=... DB_PORT=6543 DB_DATABASE=postgres \
   DB_USERNAME=... DB_PASSWORD=... DB_SSLMODE=require \
   php artisan migrate --force
   ```
   (Schema only — does **not** delete data. Never run `migrate:fresh`.)
4. **Migrate existing images** (they are not in git):
   ```bash
   php artisan storage:sync --dry-run --to=supabase   # preview
   php artisan storage:sync --to=supabase             # copy
   ```
   (or `git add storage/app/public && git commit` them instead).
5. **Push to GitHub** (if not already) — with `.env` excluded.
6. **Import the project into Vercel.** Ensure the **Container** preset:
   ```bash
   vercel project update --framework container --yes
   ```
   (The root `Dockerfile` normally auto-selects it.)
7. **Set all env vars** from Section 6 (Production + Preview).
8. **Deploy.** Vercel builds the image and runs
   `frankenphp run --config /etc/caddy/Caddyfile --adapter caddyfile` on **port 80**.
9. **Verify:** public pages, `/admin/login`, admin CRUD, image upload → Supabase
   Storage, old images still display.

---

## 8. Explicitly Not Done (per constraints)

- ❌ No `migrate:fresh`
- ❌ No MySQL local DB deletion/reset (`.env` still MySQL, unchanged)
- ❌ No GitHub push
- ❌ No Vercel deployment (requires your approval)
- ❌ No real credentials in source or docs
- ❌ No Docker build (Docker unavailable here)
- ✅ Public/admin design, features, and existing data preserved

---

## 9. Known Caveats / Follow-ups

1. **Docker build unverified** — run `docker build -t portal-perpustakaan .`
   once Docker is available, or let Vercel build it.
2. **Old images** — 7 files under `storage/app/public/` are not git-tracked.
   Either run `storage:sync --to=supabase` (with Supabase Storage creds) or
   `git add storage/app/public` before pushing.
3. **Book covers** — DB references `book-1.jpg`…`book-12.jpg`, but those files do
   not exist locally; they currently fall back to `featured-book-1.jpg` / the
   placeholder. Unchanged behavior.
4. **`storage:link`** — recreated automatically inside the Docker image; run it
   locally if needed.
5. **Supabase credentials** — must be supplied by you (Supabase project +
   Storage keys); they are intentionally not in any file.
