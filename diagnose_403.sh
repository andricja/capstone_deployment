#!/bin/bash

# Script to diagnose 403 Forbidden error on ferms.net

echo "=========================================="
echo "  Diagnosing 403 Forbidden Error"
echo "=========================================="
echo ""

# Check current location
echo "1. Current directory:"
pwd
echo ""

# Check if index.html exists
echo "2. Checking for index.html:"
if [ -f "index.html" ]; then
    echo "✓ index.html EXISTS"
    ls -lh index.html
else
    echo "✗ index.html NOT FOUND - This is the problem!"
    echo "  The web server can't find the main file to serve."
fi
echo ""

# Check directory permissions
echo "3. Directory permissions:"
ls -ld ~/domains/ferms.net/public_html
echo ""

# Check file permissions
echo "4. File permissions in root:"
ls -la ~/domains/ferms.net/public_html | head -20
echo ""

# Check if .htaccess exists and its content
echo "5. Checking .htaccess:"
if [ -f ".htaccess" ]; then
    echo "✓ .htaccess EXISTS"
    echo "Content:"
    cat .htaccess
else
    echo "✗ .htaccess NOT FOUND"
fi
echo ""

# Check web server error logs
echo "6. Recent error logs:"
if [ -f "/var/log/apache2/error.log" ]; then
    echo "Apache errors:"
    tail -20 /var/log/apache2/error.log | grep -i forbidden
elif [ -f "/var/log/nginx/error.log" ]; then
    echo "Nginx errors:"
    tail -20 /var/log/nginx/error.log | grep -i forbidden
else
    echo "Error logs not found in standard location"
fi
echo ""

echo "=========================================="
echo "Diagnosis complete!"
echo "=========================================="
