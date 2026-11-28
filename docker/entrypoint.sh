#!/bin/sh
set -e

echo "🚀 [VictorShop] Khởi động container ứng dụng..."

# 0. Đồng bộ tài nguyên public (Vite build CSS/JS, logo, favicon) từ Image mới nhất sang Volume chung với Nginx
if [ -d /usr/src/public-dist ]; then
    echo "📦 Đồng bộ tài nguyên tĩnh (public/build) mới nhất sang Nginx volume..."
    cp -af /usr/src/public-dist/. /var/www/html/public/
fi

# 1. Đảm bảo cấu trúc thư mục storage và quyền ghi cho www-data (quan trọng khi gắn Volume từ VPS)
mkdir -p /var/www/html/storage/app/public \
         /var/www/html/storage/framework/cache/data \
         /var/www/html/storage/framework/sessions \
         /var/www/html/storage/framework/views \
         /var/www/html/storage/logs \
         /var/www/html/bootstrap/cache

chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache
chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

# 2. Tạo symbolic link public/storage nếu chưa có
if [ ! -L /var/www/html/public/storage ]; then
    echo "🔗 Tạo storage symlink (php artisan storage:link)..."
    php artisan storage:link --force || true
fi

# 3. Đợi MySQL container sẵn sàng nhận kết nối trước khi chạy migrate
if [ "${DB_CONNECTION}" = "mysql" ] && [ -n "${DB_HOST}" ]; then
    echo "⏳ Đang đợi MySQL (${DB_HOST}:${DB_PORT:-3306}) sẵn sàng..."
    MAX_TRIES=30
    COUNT=0
    until php -r "new PDO('mysql:host='.getenv('DB_HOST').';port='.(getenv('DB_PORT') ?: 3306), getenv('DB_USERNAME'), getenv('DB_PASSWORD'));" >/dev/null 2>&1; do
        COUNT=$((COUNT + 1))
        if [ $COUNT -ge $MAX_TRIES ]; then
            echo "⚠️ Không thể kết nối MySQL sau ${MAX_TRIES} lần thử, tiếp tục khởi động PHP-FPM..."
            break
        fi
        sleep 2
    done
    echo "✅ MySQL đã sẵn sàng!"
fi

# 4. Tự động chạy Database Migration nếu biến AUTO_MIGRATE=true (mặc định: true)
if [ "${AUTO_MIGRATE:-true}" = "true" ]; then
    echo "🗄️ Đang chạy Database Migrations..."
    php artisan migrate --force
fi

# 5. Tự động chạy Seeder nếu biến AUTO_SEED=true
if [ "${AUTO_SEED:-false}" = "true" ]; then
    echo "🌱 Đang chạy Database Seeder..."
    php artisan db:seed --force
fi

# 6. Tối ưu hóa cache cho môi trường Production
if [ "${APP_ENV}" = "production" ]; then
    echo "⚡ Tối ưu hóa cache Laravel cho Production..."
    php artisan config:cache
    php artisan route:cache
    php artisan view:cache
fi

echo "🎉 [VictorShop] Sẵn sàng phục vụ tại cổng 9000 (PHP-FPM)!"
exec "$@"
