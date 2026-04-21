#!/bin/bash
set -e

echo "Setting up Laravel application"

if [ ! -f "/app/laravel/composer.json" ]; then
    echo "Creating fresh Laravel app"
    composer create-project laravel/laravel /app/laravel --prefer-dist --no-interaction
fi

cd /app/laravel

echo "Linking local package"
composer config repositories.local path /app/package

echo "Installing quotes package"
composer require jyepez/quotes-package:@dev --no-interaction

echo "Configuring environment"
if [ ! -f ".env" ]; then
    cp .env.example .env
    php artisan key:generate
fi

sed -i 's/DB_CONNECTION=mysql/DB_CONNECTION=sqlite/' .env
sed -i '/DB_HOST/d' .env
sed -i '/DB_PORT/d' .env
sed -i '/DB_DATABASE/d' .env
sed -i '/DB_USERNAME/d' .env
sed -i '/DB_PASSWORD/d' .env

touch /app/laravel/database/database.sqlite
chmod 777 /app/laravel/database/database.sqlite
chmod 777 /app/laravel/database

echo "Running migrations"
php artisan migrate --force

echo "Publishing package assets"
php artisan vendor:publish --tag=quotes-config --force
php artisan vendor:publish --tag=quotes-assets --force

chmod -R 777 storage
chmod -R 777 bootstrap/cache
mkdir -p storage/framework/views
mkdir -p storage/framework/cache
mkdir -p storage/framework/sessions
mkdir -p storage/logs
chmod -R 777 storage/framework

echo "Setup complete"

php-fpm -D

echo "Starting server on port 8080"
nginx -g "daemon off;"