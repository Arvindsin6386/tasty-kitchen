FROM php:8.3-cli

# Install system dependencies and PHP extensions Laravel needs.
RUN apt-get update && apt-get install -y \
    git \
    curl \
    zip \
    unzip \
    libpq-dev \
    libonig-dev \
    libxml2-dev \
    && docker-php-ext-install pdo pdo_pgsql mbstring xml bcmath \
    && rm -rf /var/lib/apt/lists/*

# Install Composer (PHP package manager).
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Install Node.js (needed for npm run build -- Tailwind/Vite assets).
RUN curl -fsSL https://deb.nodesource.com/setup_20.x | bash - \
    && apt-get install -y nodejs

WORKDIR /var/www/html

# Copy the entire project into the container.
COPY . .

# Install PHP dependencies (production only, no dev tools).
RUN composer install --no-dev --optimize-autoloader

# Install and build frontend assets.
RUN npm install && npm run build

# Render tells the container which port to listen on via $PORT.
EXPOSE 10000

# On container start: run pending migrations, cache config,
# then start Laravel's built-in server on the assigned port.
CMD php artisan migrate --force && php artisan db:seed --class=AdminSeeder --force && php artisan config:cache && php artisan serve --host=0.0.0.0 --port=${PORT:-10000}