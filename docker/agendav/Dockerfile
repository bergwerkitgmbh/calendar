FROM debian:trixie

# Install Apache, PHP and other dependencies
RUN apt-get update -y && \
    apt-get upgrade -y && \
    apt-get install -y \
        apache2 \
        curl \
        wget \
        php \
        php-simplexml

# Install Symfony-CLI
RUN mkdir -p /symfony-cli && \
    cd /symfony-cli && \
    wget https://github.com/symfony-cli/symfony-cli/releases/download/v5.12.0/symfony-cli_linux_amd64.tar.gz && \
    tar -xvf ./symfony-cli_linux_amd64.tar.gz && \
    rm symfony-cli_linux_amd64.tar.gz README.md LICENSE

# Install composer
COPY --from=composer:latest /usr/bin/composer /usr/local/bin/composer

# Copy Configs and Init Script
COPY 000-default.conf /etc/apache2/sites-available/000-default.conf
COPY settings.php /var/www/agendav-2.6.0/web/config/settings.php
COPY init.sh /var/www/init.sh
COPY dev.env /var/www/.env
RUN chmod u+x /var/www/init.sh

WORKDIR /var/www/
EXPOSE 80

RUN a2enmod rewrite
ENTRYPOINT [ "/var/www/init.sh" ]
