#!/bin/sh
set -e

mkdir -p /tmp/views \
         /tmp/bootstrap/cache \
         /tmp/storage/framework/views \
         /tmp/storage/framework/cache/data \
         /tmp/storage/framework/sessions \
         /tmp/storage/logs

# Default aman untuk runtime serverless bila vercel.json env tidak diinjeksi ke container.
# Semua variabel dari Vercel Dashboard / Project Env tetap diprioritaskan.
export APP_NAME="${APP_NAME:-Portal TRPL SV IPB}"
export APP_ENV="${APP_ENV:-production}"
export APP_DEBUG="${APP_DEBUG:-false}"
export APP_TIMEZONE="${APP_TIMEZONE:-Asia/Jakarta}"
export APP_LOCALE="${APP_LOCALE:-id}"
export APP_FALLBACK_LOCALE="${APP_FALLBACK_LOCALE:-id}"
export APP_CONFIG_CACHE="${APP_CONFIG_CACHE:-/tmp/bootstrap/cache/config.php}"
export APP_EVENTS_CACHE="${APP_EVENTS_CACHE:-/tmp/bootstrap/cache/events.php}"
export APP_ROUTES_CACHE="${APP_ROUTES_CACHE:-/tmp/bootstrap/cache/routes.php}"
export VIEW_COMPILED_PATH="${VIEW_COMPILED_PATH:-/tmp/views}"
export CACHE_STORE="${CACHE_STORE:-array}"
export SESSION_DRIVER="${SESSION_DRIVER:-cookie}"
export QUEUE_CONNECTION="${QUEUE_CONNECTION:-sync}"
export LOG_CHANNEL="${LOG_CHANNEL:-stderr}"
export MAIL_MAILER="${MAIL_MAILER:-log}"

# Mode demo SQLite: salin database bawaan ke /tmp agar writable di container serverless.
# Untuk persistensi produksi permanen, gunakan DB eksternal (MySQL/Postgres) lewat Vercel Env.
if [ "${DB_CONNECTION:-sqlite}" = "sqlite" ] && [ -f /app/database/database.sqlite ]; then
    export DB_CONNECTION="sqlite"
    if [ ! -f /tmp/database.sqlite ]; then
        cp /app/database/database.sqlite /tmp/database.sqlite
    fi
    chmod 666 /tmp/database.sqlite || true
    export DB_DATABASE=/tmp/database.sqlite
fi

exec frankenphp run --config /etc/caddy/Caddyfile --adapter caddyfile
