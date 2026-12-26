#!/bin/sh
set -e

[ -f .env ] || cp .env.docker .env
composer install --no-interaction --prefer-dist
chmod -R 777 writable
php spark migrate --all

exec docker-php-entrypoint "$@"
