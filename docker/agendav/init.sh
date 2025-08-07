#!/bin/sh

set -e
mkdir -p database
touch database/agendav.sqlite
chown -R www-data:www-data database/

cd /var/www/html/
chown -R www-data:www-data web/
chmod -R 755 web/var/
cd web/
composer install
cd ..
php agendavcli migrations:migrate --no-interaction

apache2ctl -D FOREGROUND