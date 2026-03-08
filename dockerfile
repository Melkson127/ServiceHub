FROM php:8.4-cli

# Dependências do sistema
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    libpq-dev \
    libzip-dev \
    curl \
    nodejs \
    npm \
    && docker-php-ext-install pdo pdo_pgsql zip \
    && pecl install xdebug \
    && docker-php-ext-enable xdebug \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

# Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer


WORKDIR /workspace/ServiceHub
COPY ./workspace/ServiceHub/ /workspace/ServiceHub/


# Instala dependências PHP
RUN composer install --no-interaction --prefer-dist --optimize-autoloader

# Instala dependências Node.js
RUN npm install --legacy-peer-deps && npm run build || true

# Roda as migrations do Laravel
RUN php artisan migrate --force || true

EXPOSE 8000
EXPOSE 5173