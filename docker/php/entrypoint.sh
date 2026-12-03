#!/bin/sh
set -e

# Align writable directories for bind-mounted deployments before PHP-FPM starts.
mkdir -p /var/www/storage/logs \
    /var/www/storage/framework/cache/data \
    /var/www/storage/framework/sessions \
    /var/www/storage/framework/views \
    /var/www/bootstrap/cache \
    /var/www/plugins

chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache /var/www/plugins
chmod -R ug+rwX /var/www/storage /var/www/bootstrap/cache /var/www/plugins

# Keep the bind-mounted source directory owned by the developer. Taking ownership
# of /var/www prevents host tools from preparing their workspace on the next run.
# The entrypoint creates the installer environment file below when needed.
if [ ! -f /var/www/.env ] && [ -f /var/www/.env.example ]; then
    cp /var/www/.env.example /var/www/.env
    chown www-data:www-data /var/www/.env
    chmod ug+rw /var/www/.env
fi

exec "$@"
