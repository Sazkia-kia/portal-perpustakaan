# syntax=docker/dockerfile:1
# Portal Perpustakaan Cendekia — Laravel on Vercel (Container Runtime) + FrankenPHP
# Docs: https://vercel.com/docs/functions/runtimes/container
#       https://frankenphp.dev/docs/laravel/
# The container must listen on port 80 (Vercel routes traffic to 80 by default).
#
# NOTE: "Dockerfile.vercel" is an IDENTICAL copy of this file. Vercel prefers
# Dockerfile.vercel so the Container preset always wins over framework
# detection (this is what prevents .php files from being served as downloads).
# If you edit this file, copy it over Dockerfile.vercel so they stay in sync.

########################################################
# Stage 1 — Build Vite assets (public/build)
########################################################
FROM node:24-alpine AS assets
WORKDIR /app

COPY package.json package-lock.json ./
RUN npm ci --no-audit --no-fund

COPY . .
RUN npm run build

########################################################
# Stage 2 — Composer dependencies (production, no dev)
########################################################
FROM composer:2 AS vendor
WORKDIR /app

# Copy dependency manifests first so this layer is cached until they change.
COPY composer.json composer.lock ./
RUN composer install \
    --no-dev \
    --no-scripts \
    --no-autoloader \
    --prefer-dist \
    --no-interaction \
    --ignore-platform-reqs

# Copy the application source so the optimized autoloader can map PSR-4 classes.
COPY . .
RUN composer dump-autoload --optimize --no-dev --no-scripts

########################################################
# Stage 3 — Runtime (FrankenPHP / Caddy)
########################################################
# Pin to PHP 8.4: satisfies composer's "php": "^8.3" and matches local dev
# (8.4.1), while avoiding untested major jumps (e.g. PHP 8.6 dropped mbstring).
# Tag pattern: dunglas/frankenphp:<frankenphp-version>-php<php-version>-<os>
FROM dunglas/frankenphp:1-php8.4

# PHP extensions required by Laravel + Supabase PostgreSQL.
# pdo_pgsql is needed for Supabase; mbstring ships in PHP 8.4 but is listed
# explicitly (install-php-extensions is idempotent and skips what exists).
RUN install-php-extensions pdo_pgsql mbstring zip bcmath

WORKDIR /app

# Application source (vendor and built assets are overlaid below).
# .dockerignore excludes .env, node_modules, vendor, public/build, tests, docs.
COPY . .
COPY --from=vendor /app/vendor ./vendor
COPY --from=assets /app/public/build ./public/build

# Recreate the public/storage symlink (git-ignored, so not present in the build
# context). Needed so files under storage/app/public are served at /storage/...
RUN mkdir -p storage/app/public \
        storage/framework/cache/data \
        storage/framework/sessions \
        storage/framework/testing \
        storage/framework/views \
        storage/logs \
        bootstrap/cache \
    && ln -sfn ../storage/app/public public/storage \
    && chmod -R 775 storage bootstrap/cache

# FrankenPHP's default CMD runs: frankenphp run --config /etc/frankenphp/Caddyfile
# /etc/frankenphp/Caddyfile is a symlink to /etc/caddy/Caddyfile, so drop our
# Laravel Caddyfile there. Environment variables are read at runtime (no
# config:cache) so Vercel project env vars are honoured.
COPY Caddyfile /etc/caddy/Caddyfile

EXPOSE 80

# Explicit full command: the entrypoint does `exec "$@"`, so it must be the
# complete `frankenphp run ...` invocation (flags alone would not work).
CMD ["frankenphp", "run", "--config", "/etc/caddy/Caddyfile", "--adapter", "caddyfile"]

# Probe Laravel's own health endpoint (/up) using PHP only.
# The base image is debian-slim based and does NOT ship `curl`, so a curl-based
# probe would fail with "command not found" and mark the container unhealthy.
HEALTHCHECK --interval=30s --timeout=5s --start-period=15s \
    CMD php -r 'exit(@file_get_contents("http://127.0.0.1:80/up", false, stream_context_create(["http" => ["timeout" => 3]])) === false ? 1 : 0);'
