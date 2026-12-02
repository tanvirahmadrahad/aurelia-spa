#!/bin/sh
set -e

mkdir -p \
    /tmp/storage/framework/views \
    /tmp/storage/framework/cache/data \
    /tmp/storage/framework/sessions \
    /tmp/storage/logs \
    /tmp/storage/app/public \
    /tmp/caddy/data \
    /tmp/caddy/config

if [ ! -f /tmp/database.sqlite ] && [ -f /app/database/seed.db ]; then
    cp /app/database/seed.db /tmp/database.sqlite
    chmod 666 /tmp/database.sqlite
fi

export PORT="${PORT:-80}"

exec frankenphp run --config /etc/caddy/Caddyfile
