# --- Stage 1: Node.js for asset building ---
FROM node:22-alpine AS node-builder

WORKDIR /var/www/html

# Copy package files first to leverage cache
COPY package*.json ./
RUN npm ci

# Copy remaining files needed for build and build assets
COPY vite.config.* tsconfig.* ./
COPY resources resources
COPY public public
RUN npm run build

# --- Stage 2: PHP-FPM for the Laravel application ---
FROM php:8.4-fpm-alpine AS php-stage

# Install system dependencies
RUN apk add --no-cache \
    git bash curl libpng-dev libxml2-dev zip unzip \
    libzip-dev oniguruma-dev \
    postgresql-dev \
    freetype-dev libjpeg-turbo-dev libwebp-dev zlib-dev autoconf g++ make

# Configure and install PHP extensions
RUN docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp \
    && docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd zip

# Set working directory
WORKDIR /var/www/html

# Copy application code from host
COPY . .

# Copy built assets from the node-builder stage
COPY --from=node-builder /var/www/html/public /var/www/html/public

# Install Composer
COPY --from=composer:2.6 /usr/bin/composer /usr/bin/composer

# Install PHP dependencies
RUN composer install --no-dev --optimize-autoloader

# Expose the default HTTP port
EXPOSE 8000
CMD ["php", "artisan", "serve", "--host=0.0.0.0"]
