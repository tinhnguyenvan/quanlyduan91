#!/bin/sh
# Chuẩn bị và khởi động ứng dụng trong container.
# Lần chạy đầu sẽ lâu (vài phút) vì phải tải gói PHP và JavaScript.
set -e

cd /app

if [ ! -f .env ]; then
    echo "==> Tạo tệp .env từ .env.example"
    cp .env.example .env
fi

if [ ! -f vendor/autoload.php ]; then
    echo "==> Cài gói PHP (composer install)"
    composer install --no-interaction --prefer-dist
fi

if ! grep -q '^APP_KEY=base64:' .env; then
    echo "==> Tạo khóa ứng dụng"
    php artisan key:generate --force
fi

if [ ! -x node_modules/.bin/vp ]; then
    echo "==> Cài gói JavaScript (npm install)"
    npm install --no-audit --no-fund
fi

echo "==> Cập nhật cơ sở dữ liệu"
php artisan migrate --force

echo "==> Đóng gói giao diện"
npm run build

echo "==> Ứng dụng chạy tại http://localhost:${APP_PORT:-8000}"
# --no-reload: giữ nguyên biến môi trường do Docker Compose cấp (DB_HOST=postgres...).
# Thiếu cờ này, `artisan serve` bỏ các biến đó và đọc lại .env (DB_HOST=127.0.0.1).
exec php artisan serve --host=0.0.0.0 --port=8000 --no-reload
