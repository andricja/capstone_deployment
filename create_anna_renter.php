<?php
/**
 * Script to create Anna Abutar as a Renter
 * Run: php create_anna_renter.php
 */

require __DIR__ . '/capstone_backend/vendor/autoload.php';

$app = require_once __DIR__ . '/capstone_backend/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

try {
    // Check if user already exists
    $existingUser = User::where('email', 'annaabutar@gmail.com')->first();
    
    if ($existingUser) {
        echo "❌ User already exists!\n";
        echo "Email: {$existingUser->email}\n";
        echo "Name: {$existingUser->name}\n";
        echo "Role: {$existingUser->role}\n";
        echo "Status: {$existingUser->account_status}\n";
        echo "\nWould you like to update this user? (This script doesn't update, please delete manually first)\n";
        exit(1);
    }
    
    // Create new renter account
    $user = User::create([
        'name' => 'Anna Abutar',
        'email' => 'annaabutar@gmail.com',
        'password' => Hash::make('password123'), // Default password
        'role' => 'renter',
        'account_status' => 'approved', // Skip verification for manual creation
        'email_verified_at' => now(),
        'email_verification_code' => null,
        'email_code_expires_at' => null,
        'points' => 0,
    ]);
    
    echo "✅ SUCCESS! Renter account created:\n\n";
    echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
    echo "👤 Name:     {$user->name}\n";
    echo "📧 Email:    {$user->email}\n";
    echo "🔑 Password: password123\n";
    echo "👥 Role:     {$user->role}\n";
    echo "✅ Status:   {$user->account_status}\n";
    echo "🆔 User ID:  {$user->id}\n";
    echo "📅 Created:  {$user->created_at}\n";
    echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";
    
    echo "📋 Login Instructions:\n";
    echo "1. Go to your FERMs login page\n";
    echo "2. Email: annaabutar@gmail.com\n";
    echo "3. Password: password123\n";
    echo "4. ⚠️  IMPORTANT: Tell Anna to change password after first login!\n\n";
    
    echo "🔐 To change password later, use:\n";
    echo "php artisan tinker\n";
    echo "\$user = User::where('email', 'annaabutar@gmail.com')->first();\n";
    echo "\$user->password = Hash::make('new_password');\n";
    echo "\$user->save();\n\n";
    
} catch (\Exception $e) {
    echo "❌ ERROR: {$e->getMessage()}\n";
    echo "\nFull error:\n";
    echo $e->getTraceAsString();
    exit(1);
}
