#!/bin/bash

# Script to run the equipment validity migration on production

echo "🚀 Running Equipment Validity Migration on Production"
echo "=================================================="
echo ""

# SSH into production server and run migration
ssh -p 22 root@ferms.net << 'ENDSSH'
  cd ~/domains/ferms.net/public_html/capstone_backend
  
  echo "📋 Current migration status:"
  php artisan migrate:status | grep validity
  
  echo ""
  echo "🔄 Running migration..."
  php artisan migrate --force
  
  echo ""
  echo "✅ Migration complete!"
  echo ""
  echo "🧹 Clearing caches..."
  php artisan config:clear
  php artisan cache:clear
  php artisan route:clear
  php artisan config:cache
  php artisan route:cache
  
  echo ""
  echo "✅ All done!"
ENDSSH

echo ""
echo "=================================================="
echo "✅ Production migration completed!"
echo ""
echo "Next steps:"
echo "1. Go to https://ferms.net"
echo "2. Hard refresh: Ctrl + Shift + R"
echo "3. Login as admin and check for Equipment Expiration tab"
