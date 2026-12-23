#!/bin/sh
set -e
# Seed the SQLite demo database on first start only.
if [ "${DB_DRIVER:-sqlite}" = "sqlite" ] && [ ! -f "/var/www/html/${DB_SQLITE_PATH:-sql/event_registration.sqlite}" ]; then
    su -s /bin/sh www-data -c "php /var/www/html/sql/seed_sqlite.php"
fi
exec "$@"
