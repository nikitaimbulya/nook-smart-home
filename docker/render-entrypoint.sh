#!/bin/sh
set -eu

PORT="${PORT:-10000}"

# Render передаёт порт через PORT; Apache должен слушать именно его.
sed -ri "s/^Listen 80$/Listen ${PORT}/" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \\*:80>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

# Для Render PostgreSQL таблицы и демонстрационный каталог создаются автоматически.
if [ "${DB_DRIVER:-mysql}" = "pgsql" ]; then
    php /var/www/html/scripts/init_postgres.php
fi

exec "$@"
