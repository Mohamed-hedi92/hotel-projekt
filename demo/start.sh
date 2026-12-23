#!/bin/bash
set -euo pipefail

source demo/mariadb.sh
start_mariadb

# Nach einem Neustart auf Render ist die Datenbank wieder leer
# und bekommt frische Beispieldaten.
if [[ $(mariadb -N royal_hotel -e 'SELECT COUNT(*) FROM buchungen') == 0 ]]; then
    DB_USER=root php bin/seed-demo.php
fi

# Ohne ADMIN_PASSWORD gibt es keinen Admin und der Bereich bleibt zu.
if [[ -n "${ADMIN_PASSWORD:-}" ]]; then
    DB_USER=root php bin/create-admin.php "${ADMIN_EMAIL:-admin@example.com}"
fi
unset ADMIN_PASSWORD

# Render gibt den Port über PORT vor.
sed -i "s/^Listen .*/Listen ${PORT:-80}/" /etc/apache2/ports.conf
sed -i "s/<VirtualHost .*>/<VirtualHost *:${PORT:-80}>/" /etc/apache2/sites-available/000-default.conf

exec apache2-foreground
