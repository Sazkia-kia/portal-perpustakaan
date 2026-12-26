# syntax=docker/dockerfile:1
# Portal Perpustakaan Cendekia — Laravel on Vercel (Container Runtime) + FrankenPHP
# Docs: https://vercel.com/docs/functions/runtimes/container
#       https://frankenphp.dev/docs/laravel/
# The container must listen on port 80 (Vercel routes traffic to 80 by default).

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
FROM dunglas/frankenphp:latest

# PHP extensions required by Laravel + Supabase PostgreSQL.
# Note: PHP 8.6 images no longer bundle mbstring/PECL, so install explicitly.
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

HEALTHCHECK --interval=30s --timeout=5s --start-period=10s \
    CMD curl -fsS http://localhost:80/images/news-placeholder.svg >/dev/null 2>&1 || exit 1
