#!/bin/sh

# immediately stop on error
set -e

# install composer packages
cd /var/www/html/
composer install

# run apache webserver
apache2ctl -D FOREGROUND