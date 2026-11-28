#!/bin/bash

echo "=== Deploying Debug Script to Production ==="
echo ""

scp debug_production_login.php u277279106@ferms.net:domains/ferms.net/public_html/debug_login.php

if [ $? -eq 0 ]; then
    echo ""
    echo "✓ Debug script deployed successfully!"
    echo ""
    echo "Access it at: https://ferms.net/debug_login.php"
    echo ""
    echo "⚠️ REMEMBER TO DELETE IT AFTER DEBUGGING!"
    echo "   Run: ssh u277279106@ferms.net 'rm domains/ferms.net/public_html/debug_login.php'"
else
    echo ""
    echo "✗ Failed to deploy debug script"
fi
