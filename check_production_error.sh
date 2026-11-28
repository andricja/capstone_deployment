#!/bin/bash

echo "=== CHECKING PRODUCTION SERVER ERROR ==="
echo ""

# SSH into production and check Laravel logs
ssh u277279106@ferms.net << 'ENDSSH'
cd domains/ferms.net/public_html

echo "=== LATEST LARAVEL ERROR LOGS ==="
tail -100 storage/logs/laravel.log | grep -A 5 -B 5 "login\|500\|ERROR\|Exception" | tail -50

echo ""
echo "=== CHECKING IF ARTISAN IS RESPONDING ==="
php artisan --version

echo ""
echo "=== CHECKING DATABASE CONNECTION ==="
php artisan tinker --execute="DB::connection()->getPdo(); echo 'Database connected successfully';"

echo ""
echo "=== RECENT APACHE/PHP ERROR LOGS ==="
tail -50 ../logs/error_log | tail -20

ENDSSH

echo ""
echo "=== DONE ==="
