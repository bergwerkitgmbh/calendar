#!/bin/sh

set -e

cd /var/www/html/
#chown -R www-data:www-data web/
#chmod -R 755 web/var/
composer install
#php agendavcli migrations:migrate --no-interaction

apache2ctl -D FOREGROUND