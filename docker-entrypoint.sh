#!/bin/sh
set -e
cd /var/www/html
# Install PHP dependencies if vendor is missing or incomplete
if [ ! -f vendor/autoload.php ] || [ ! -d vendor/dompdf ] || [ ! -d vendor/phpoffice ] || [ ! -d vendor/phpmailer ]; then
    echo "Installing PHP dependencies (composer install)..."
    composer install --no-interaction --prefer-dist --no-dev 2>/dev/null || true
fi
exec "$@"
