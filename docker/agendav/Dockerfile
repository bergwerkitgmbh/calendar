FROM debian:bookworm

# Install prerequisites and add PHP 7.2 repository
RUN apt-get update -y && \
    apt-get install -y \
        curl \
        wget \
        gnupg2 \
        ca-certificates \
        lsb-release \
        git \
        apt-transport-https && \
    wget -qO- https://packages.sury.org/php/apt.gpg | apt-key add - && \
    echo "deb https://packages.sury.org/php/ $(lsb_release -sc) main" | tee /etc/apt/sources.list.d/php.list && \
    apt-get update -y

# Install Apache, PHP 7.2, and PHP extensions
RUN apt-get install -y \
        apache2 \
        php7.2 \
        php7.2-sqlite3 \
        php7.2-ctype \
        php7.2-curl \
        php7.2-mbstring \
        php7.2-mcrypt \
        php7.2-tokenizer \
        php7.2-xml \
        php7.2-xmlreader \
        php7.2-xmlwriter \
        php7.2-pdo \
        php7.2-mysql

# Install composer
COPY --from=composer:latest /usr/bin/composer /usr/local/bin/composer

# Copy Configs and Init Script
COPY 000-default.conf /etc/apache2/sites-available/000-default.conf
COPY settings.php /var/www/agendav-2.6.0/web/config/settings.php
COPY init.sh /var/www/init.sh
RUN chmod u+x /var/www/init.sh

WORKDIR /var/www/
EXPOSE 80

RUN a2enmod rewrite
ENTRYPOINT [ "/var/www/init.sh" ]
