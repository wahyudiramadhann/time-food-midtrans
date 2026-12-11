FROM php:8.3-apache

# 1. Install library sistem, sertifikat SSL (wajib untuk TiDB Cloud), dan Node.js (untuk build Vite/CSS)
RUN apt-get update && apt-get install -y \
    git unzip curl ca-certificates \
    libzip-dev libpng-dev libonig-dev libxml2-dev \
    && curl -fsSL https://deb.nodesource.com/setup_20.x | bash - \
    && apt-get install -y nodejs \
    && docker-php-ext-install pdo_mysql mbstring zip exif pcntl bcmath gd \
    && a2enmod rewrite \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# 2. Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# 3. Salin seluruh kode project ke dalam container
WORKDIR /var/www/html
COPY . .

# 4. Install dependency PHP & compile aset frontend (Vite/Tailwind)
RUN composer install --no-dev --optimize-autoloader
RUN if [ -f package.json ]; then npm install && npm run build; fi

# 5. Arahkan Apache ke folder public/ dan aktifkan .htaccess Laravel
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf \
    && sed -i '/<Directory \/var\/www\/>/,/<\/Directory>/ s/AllowOverride None/AllowOverride All/' /etc/apache2/apache2.conf

# 6. Buat ulang symlink storage & atur izin tulis folder cache/log
RUN rm -rf public/storage \
    && php artisan storage:link \
    && chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

EXPOSE 80

# 7. Jalankan migrasi (jika ada yang baru) dan nyalakan web server Apache
CMD php artisan migrate --force && apache2-foreground