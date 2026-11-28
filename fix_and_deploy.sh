#!/bin/bash

# Fix 403 Error and Deploy Equipment Validity Feature
# Run this script on the production server

echo "=========================================="
echo "   FERMs Production Fix & Deployment"
echo "=========================================="
echo ""

# Navigate to site root
cd ~/domains/ferms.net/public_html

echo "Step 1: Fixing file permissions..."
find . -type d -exec chmod 755 {} \;
find . -type f -exec chmod 644 {} \;
echo "✓ Permissions fixed"
echo ""

echo "Step 2: Pulling latest code..."
echo "  - Pulling root folder..."
git pull origin master
echo "  - Pulling backend folder..."
cd capstone_backend
git pull origin master
cd ..
echo "✓ Code updated"
echo ""

echo "Step 3: Running database migration..."
cd capstone_backend
php artisan migrate --force
echo ""
echo "Migration status:"
php artisan migrate:status | grep validity
echo ""

echo "Step 4: Fixing backend permissions..."
chmod -R 775 storage bootstrap/cache
echo "✓ Backend storage writable"
echo ""

echo "Step 5: Clearing and caching..."
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear
php artisan config:cache
php artisan route:cache
echo "✓ Caches rebuilt"
echo ""

echo "Step 6: Building frontend..."
cd ../frontend_capstone

# Check if node_modules exists
if [ ! -d "node_modules" ]; then
    echo "  - Installing dependencies..."
    npm ci
fi

echo "  - Building production bundle..."
npm run build

echo "  - Copying to root..."
cp -r dist/* ../
echo "✓ Frontend deployed"
echo ""

cd ..

echo "Step 7: Verifying deployment..."
if [ -f "index.html" ]; then
    echo "✓ index.html exists"
    ls -lh index.html
else
    echo "✗ ERROR: index.html not found!"
fi
echo ""

echo "=========================================="
echo "✅ Deployment Complete!"
echo "=========================================="
echo ""
echo "Next steps:"
echo "1. Go to: https://ferms.net"
echo "2. Hard refresh: Ctrl + Shift + R"
echo "3. Login as admin: admin@ferms.com / password"
echo "4. Check for 'Equipment Expiration' tab"
echo ""
