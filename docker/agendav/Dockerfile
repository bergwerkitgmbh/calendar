FROM debian:trixie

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

# Install composer
COPY --from=composer:latest /usr/bin/composer /usr/local/bin/composer

# Set git name and email
#RUN git config --global user.email "foo@bar.com" && git config --global user.name "baz"

# Copy Configs and Init Script
COPY 000-default.conf /etc/apache2/sites-available/000-default.conf
#COPY init.sh /var/www/init.sh
#RUN chmod u+x /var/www/init.sh

RUN a2enmod rewrite

ENTRYPOINT [ "/var/www/init.sh" ]
