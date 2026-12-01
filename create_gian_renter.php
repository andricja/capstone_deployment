<?php
/**
 * Script to create Gian Fabellar as a Renter
 * Registration Date: October 12, 2026
 * Run: php create_gian_renter.php
 */

require __DIR__ . '/capstone_backend/vendor/autoload.php';

$app = require_once __DIR__ . '/capstone_backend/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

try {
    // Check if user already exists
    $existingUser = User::where('email', 'gianfabellar@gmail.com')->first();
    
    if ($existingUser) {
        echo "❌ User already exists!\n";
        echo "Email: {$existingUser->email}\n";
        echo "Name: {$existingUser->name}\n";
        echo "Role: {$existingUser->role}\n";
        echo "Status: {$existingUser->account_status}\n";
        echo "Created: {$existingUser->created_at}\n";
        echo "\nTo delete this user first, run:\n";
        echo "php artisan tinker\n";
        echo "User::where('email', 'gianfabellar@gmail.com')->delete();\n";
        exit(1);
    }
    
    // Target registration date
    $registrationDate = '2026-10-12 09:30:00'; // Oct 12, 2026, 9:30 AM
    
    // Create new renter account with backdated timestamp
    $user = new User();
    $user->name = 'Gian Fabellar';
    $user->email = 'gianfabellar@gmail.com';
    $user->password = Hash::make('password123'); // Default password
    $user->role = 'renter';
    $user->account_status = 'approved'; // Skip verification for manual creation
    $user->email_verified_at = $registrationDate;
    $user->email_verification_code = null;
    $user->email_code_expires_at = null;
    $user->points = 0;
    
    // Temporarily disable timestamps to set custom dates
    $user->timestamps = false;
    $user->created_at = $registrationDate;
    $user->updated_at = $registrationDate;
    $user->save();
    
    // Verify the dates were set correctly
    $user->refresh();
    
    echo "✅ SUCCESS! Renter account created:\n\n";
    echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
    echo "👤 Name:          {$user->name}\n";
    echo "📧 Email:         {$user->email}\n";
    echo "🔑 Password:      password123\n";
    echo "👥 Role:          {$user->role}\n";
    echo "✅ Status:        {$user->account_status}\n";
    echo "🆔 User ID:       {$user->id}\n";
    echo "📅 Registered:    {$user->created_at}\n";
    echo "✉️  Verified:      {$user->email_verified_at}\n";
    echo "🕐 Last Updated:  {$user->updated_at}\n";
    echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";
    
    echo "📋 Login Instructions:\n";
    echo "1. Go to your FERMs login page\n";
    echo "2. Email: gianfabellar@gmail.com\n";
    echo "3. Password: password123\n";
    echo "4. ⚠️  IMPORTANT: Tell Gian to change password after first login!\n\n";
    
    echo "📊 Account Details:\n";
    echo "- Registered on: October 12, 2026\n";
    echo "- Account immediately approved (no verification needed)\n";
    echo "- Can start browsing and renting equipment right away\n\n";
    
    echo "🔐 To change password later:\n";
    echo "php artisan tinker\n";
    echo "\$user = User::where('email', 'gianfabellar@gmail.com')->first();\n";
    echo "\$user->password = Hash::make('new_password');\n";
    echo "\$user->save();\n\n";
    
} catch (\Exception $e) {
    echo "❌ ERROR: {$e->getMessage()}\n";
    echo "\nFull error:\n";
    echo $e->getTraceAsString();
    exit(1);
}
