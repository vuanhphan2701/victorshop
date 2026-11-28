# ==============================================================================
# STAGE 1: Build Frontend Assets (Vite + TailwindCSS)
# Tại sao tách Stage 1: Chỉ mượn Node.js để biên dịch CSS/JS ra thư mục public/build,
# sau đó vứt bỏ hoàn toàn Node.js và node_modules để Image cuối cùng nhẹ và bảo mật.
# ==============================================================================
FROM node:22-alpine AS frontend-builder

WORKDIR /app

COPY package.json package-lock.json* ./
RUN npm install

COPY resources ./resources
COPY public ./public
COPY vite.config.js ./

RUN npm run build

# ==============================================================================
# STAGE 2: PHP-FPM Application Container (Production Ready)
# ==============================================================================
FROM php:8.3-fpm-alpine

# 1. Cài đặt các thư viện hệ thống và PHP extensions cần thiết cho Laravel 12
RUN apk add --no-cache \
    curl \
    libpng-dev \
    libjpeg-turbo-dev \
    freetype-dev \
    libzip-dev \
    icu-dev \
    oniguruma-dev \
    mysql-client \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) \
        pdo_mysql \
        mbstring \
        exif \
        pcntl \
        bcmath \
        gd \
         intl \
        zip \
        opcache

# 2. Copy Composer từ official image
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# 3. Copy file cấu hình PHP tối ưu cho Production (OPcache + Upload limits)
COPY docker/php/local.ini /usr/local/etc/php/conf.d/local.ini

WORKDIR /var/www/html

# 4. Copy composer.json & composer.lock trước để tận dụng Docker Layer Cache
COPY composer.json composer.lock* ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist

# 5. Copy toàn bộ source code dự án vào container
COPY . .

# 6. Copy tài nguyên Frontend đã build ở Stage 1 sang Stage 2
COPY --from=frontend-builder /app/public/build ./public/build

# 7. Lưu bản sao thư mục public vào /usr/src/public-dist để Entrypoint đồng bộ
# sang Shared Volume với Nginx mỗi khi cập nhật code / build lại Image mới
RUN cp -a /var/www/html/public /usr/src/public-dist

# 8. Hoàn tất dump-autoload tối ưu và phân quyền thư mục chuẩn cho user www-data
RUN composer dump-autoload --optimize --no-dev \
    && mkdir -p storage/framework/cache/data \
                storage/framework/sessions \
                storage/framework/views \
                storage/logs \
                bootstrap/cache \
    && chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache \
    && chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

# 8. Copy script khởi động tự động (Entrypoint)
COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN sed -i 's/\r$//' /usr/local/bin/entrypoint.sh && chmod +x /usr/local/bin/entrypoint.sh

EXPOSE 9000

ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
CMD ["php-fpm"]
