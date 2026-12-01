#!/bin/bash

echo "=== Fixing Production Login Error ==="
echo ""

ssh u277279106@ferms.net << 'ENDSSH'
cd domains/ferms.net/public_html

echo "Step 1: Clearing all Laravel caches..."
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear

echo ""
echo "Step 2: Running migrations (if needed)..."
php artisan migrate --force

echo ""
echo "Step 3: Checking database connection..."
php artisan tinker --execute="echo 'Database: ' . DB::connection()->getDatabaseName(); echo PHP_EOL;"

echo ""
echo "Step 4: Checking admin user..."
php artisan tinker --execute="$user = DB::table('users')->where('email', 'admin@gmail.com')->first(); if($user) { echo 'Admin found, status: ' . $user->account_status; } else { echo 'Admin NOT found - need to seed!'; } echo PHP_EOL;"

echo ""
echo "=== Done! Try logging in now ==="
ENDSSH

echo ""
echo "If admin user not found, you need to seed the database:"
echo "ssh u277279106@ferms.net"
echo "cd domains/ferms.net/public_html"
echo "php artisan db:seed --class=ProductionSeeder --force"
