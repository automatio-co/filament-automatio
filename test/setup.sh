#!/bin/bash
# Turns a fresh Laravel app into one with Filament, two resources and two people. setup.sh <app> <filament version>
set -e
HERE=$(cd "$(dirname "$0")" && pwd)
cd "$1"
composer require --no-interaction --no-progress -W "filament/filament:$2" automatio/filament-automatio:1.0.0
cp -r "$HERE"/app/. app/
cp "$HERE"/migrations/* database/migrations/
echo "<?php return [App\\Providers\\AppServiceProvider::class, App\\Providers\\Filament\\AdminPanelProvider::class];" > bootstrap/providers.php
for line in APP_KEY= AUTOMATIO_API_KEY=test-key QUEUE_CONNECTION=database CACHE_STORE=database SESSION_DRIVER=database DB_CONNECTION=sqlite; do
  sed -i "/^${line%%=*}=/d" .env
  echo "$line" >> .env
done
sed -i "s/'poll' => 15/'poll' => 1/" vendor/automatio/laravel-automatio/config/automatio.php
touch database/database.sqlite
php artisan key:generate --force
php artisan make:notifications-table || true
php artisan migrate:fresh --force
php artisan filament:assets
