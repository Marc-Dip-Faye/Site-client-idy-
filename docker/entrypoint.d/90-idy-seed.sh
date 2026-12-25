#!/bin/sh
set -e

if [ "${AUTORUN_ENABLED:-false}" = "true" ]; then
    echo "🌱 Running idempotent production seed (admin + avis + parametres)..."
    php /var/www/html/artisan db:seed --force --no-interaction
fi
