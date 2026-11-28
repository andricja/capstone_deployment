#!/bin/bash

echo "=== Applying Quick Fixes to Production ==="
echo ""

ssh u277279106@ferms.net << 'ENDSSH'
cd domains/ferms.net/public_html

echo "1. Clearing caches..."
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear

echo ""
echo "2. Running migrations..."
php artisan migrate --force

echo ""
echo "3. Fixing permissions..."
chmod -R 775 storage bootstrap/cache

echo ""
echo "4. Checking database connection..."
php artisan tinker --execute="DB::connection()->getPdo(); echo 'Database OK';"

echo ""
echo "=== Fixes applied. Try logging in now. ==="
ENDSSH

echo ""
echo "If still not working, check: https://ferms.net/debug_login.php"
echo "(After uploading debug_production_login.php as debug_login.php)"
