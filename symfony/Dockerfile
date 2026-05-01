FROM php:8.5-fpm-alpine

ENV DATABASE_URL=''
ENV YARN_VERSION=4.13.0

# Essential utilities
RUN apk add --no-cache bash shadow util-linux nano jq && \
    usermod -u 1000 www-data && \
    groupmod -g 1000 www-data

RUN apk add --no-cache nodejs npm

# Install corepack (Yarn)
RUN npm install -g corepack && \
    corepack enable && \
    corepack prepare yarn@$YARN_VERSION --activate

# Install PHP extensions
RUN curl -sSLf -o /usr/local/bin/install-php-extensions \
    https://github.com/mlocati/docker-php-extension-installer/releases/latest/download/install-php-extensions && \
    chmod +x /usr/local/bin/install-php-extensions

RUN install-php-extensions @composer curl mbstring intl pcntl pdo_pgsql zip sockets gd igbinary exif

RUN rm /usr/local/bin/install-php-extensions

WORKDIR /var/www/html

# Copy everything at once (simpler for dev)
COPY . .

# Install dependencies
RUN uid=1000, gid=1000 composer install -o --no-scripts --no-autoloader --no-cache && yarn install --immutable

# Permissions
RUN chown -R www-data:www-data /var/www/html

USER www-data

CMD ["php-fpm"]
