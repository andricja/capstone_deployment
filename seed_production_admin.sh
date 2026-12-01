#!/bin/bash

echo "=== Creating Admin User in Production Database ==="
echo ""

ssh u277279106@ferms.net << 'ENDSSH'
cd domains/ferms.net/public_html

echo "Creating admin user with password 'password'..."

php artisan tinker << 'TINKER'
// Check if admin exists
$admin = DB::table('users')->where('email', 'admin@gmail.com')->first();

if ($admin) {
    echo "Admin already exists. Updating password...\n";
    DB::table('users')->where('email', 'admin@gmail.com')->update([
        'password' => Hash::make('password'),
        'account_status' => 'approved',
        'email_verified_at' => now(),
    ]);
    echo "Admin password updated to 'password'\n";
} else {
    echo "Creating new admin user...\n";
    DB::table('users')->insert([
        'name' => 'Admin',
        'email' => 'admin@gmail.com',
        'password' => Hash::make('password'),
        'role' => 'admin',
        'account_status' => 'approved',
        'email_verified_at' => now(),
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    echo "Admin user created successfully!\n";
}

echo "\nYou can now login with:\n";
echo "Email: admin@gmail.com\n";
echo "Password: password\n";
TINKER

echo ""
echo "=== Done! ==="
ENDSSH

echo ""
echo "Try logging in at https://ferms.net"
echo "Email: admin@gmail.com"
echo "Password: password"
