#!/bin/sh

mkdir database
touch database/agendav.sqlite
chown -R www-data:www-data database/

cd /var/www/agendav-2.6.0/
chown -R www-data:www-data web/
chmod -R 755 web/var/

php agendavcli migrations:migrate --no-interaction

apache2ctl -D FOREGROUND