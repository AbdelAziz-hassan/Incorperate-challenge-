#!/bin/sh

echo "Waiting for MySQL to be ready..."
until mysqladmin ping -h"$DB_HOST" --silent; do
    sleep 2
done

echo "Running migrations and seeding..."
php artisan migrate --force
php artisan db:seed --class=DataSourceSeeder --force

echo "Starting Laravel..."
exec "$@"
