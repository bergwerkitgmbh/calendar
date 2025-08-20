#!/bin/sh

set -e
cd /var/www/html/


composer install
#php agendavcli migrations:migrate --no-interaction

apache2ctl -D FOREGROUND