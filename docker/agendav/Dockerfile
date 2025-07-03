FROM debian:latest

WORKDIR /root

RUN apt-get update -y && apt-get upgrade -y && apt-get install -y php && apt-get install -y php-sqlite3 && apt-get install -y apache2

COPY 000-default.conf /etc/apache2/sites-available/000-default.conf
EXPOSE 80

COPY agendav-2.6.0.tar.gz /root/agendav-2.6.0.tar.gz
RUN tar -xf agendav-2.6.0.tar.gz

COPY settings.php /root/agendav-2.6.0/web/config/settings.php
COPY init.sh /root/init.sh
RUN chmod u+x /root/init.sh
ENTRYPOINT [ "/root/init.sh" ]
