#!/bin/sh
set -e
cd /app
# Pictures live on a volume, so uploads from the admin survive a new version.
# Only pictures that are not there yet are added; nothing is overwritten.
mkdir -p public/image/cache storage/cache storage/download storage/logs storage/session storage/upload
cp -Rn image-seed/. public/image/
chown -R www-data:www-data public/image storage/cache storage/download storage/logs storage/session storage/upload storage/modification
exec docker-php-entrypoint "$@"
