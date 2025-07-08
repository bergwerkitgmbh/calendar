FROM debian:latest

WORKDIR /var/www/

RUN apt-get update -y && apt-get upgrade -y && apt-get install -y php && apt-get install -y php-sqlite3 && apt-get install -y apache2

COPY 000-default.conf /etc/apache2/sites-available/000-default.conf
EXPOSE 80

COPY agendav-2.6.0.tar.gz /var/www/agendav-2.6.0.tar.gz
RUN tar -xf agendav-2.6.0.tar.gz

COPY settings.php /var/www/agendav-2.6.0/web/config/settings.php
COPY init.sh /var/www/init.sh
RUN chmod u+x /var/www/init.sh
RUN a2enmod rewrite
ENTRYPOINT [ "/var/www/init.sh" ]
