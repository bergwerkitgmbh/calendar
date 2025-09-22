FROM debian:trixie

# configure APT package manager to be non-interactive
ENV DEBIAN_FRONTEND=noninteractive

# Install Apache, PHP and other dependencies
RUN apt-get update -y && \
    apt-get upgrade -y && \
    apt-get install -y \
        apache2 \
        curl \
        wget \
        git \
        unzip \
        php \
        php-simplexml \
        php-zip \
        php-mbstring \
        php-pdo \
        php-intl \
        php-pgsql

# Install Symfony-CLI
RUN wget https://github.com/symfony-cli/symfony-cli/releases/download/v5.12.0/symfony-cli_linux_amd64.tar.gz && \
    tar -xvf ./symfony-cli_linux_amd64.tar.gz && \
    rm symfony-cli_linux_amd64.tar.gz README.md LICENSE

# Copy composer executable from the composer:latest docker image
COPY --from=composer:latest /usr/bin/composer /usr/local/bin/composer

# Copy Configs and Init Script
COPY 000-default.conf /etc/apache2/sites-available/000-default.conf

COPY init.sh /var/www/init.sh
RUN chmod u+x /var/www/init.sh

# enable url rewriting
RUN a2enmod rewrite

ENTRYPOINT [ "/var/www/init.sh" ]
