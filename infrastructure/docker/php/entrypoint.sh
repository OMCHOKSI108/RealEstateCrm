#!/usr/bin/env sh
set -eu
cd /var/www/server
if [ ! -f vendor/autoload.php ]; then
    mkdir -p vendor
    cp -a /opt/insulacrm-vendor/. vendor/
    chown -R www-data:www-data vendor
fi
mkdir -p storage/logs storage/framework/cache/data storage/framework/sessions storage/framework/views bootstrap/cache plugins public/build
chown -R www-data:www-data storage bootstrap/cache plugins public/build
chmod -R ug+rwX storage bootstrap/cache plugins public/build
if [ ! -f /var/www/.env ]; then
    cp /var/www/.env.example /var/www/.env
fi
# Read the current file on every Laravel request rather than pinning an old key in FPM's environment.
unset APP_KEY
if ! grep -Eq '^APP_KEY=.+$' /var/www/.env; then
    php artisan key:generate --force
fi
chown -R www-data:www-data storage bootstrap/cache plugins public/build
case "$1" in
    php-fpm) exec "$@" ;;
    *) exec gosu www-data "$@" ;;
esac
