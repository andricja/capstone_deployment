<?php
/**
 * Bulk Owner Registration Script
 * Registration Date: October 12, 2026
 * Run: php bulk_register_owners.php
 */

require __DIR__ . '/capstone_backend/vendor/autoload.php';

$app = require_once __DIR__ . '/capstone_backend/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

// List of emails to register as OWNERS
$emails = [
    'zachazndiaz@gmail.com',
    'brendeljrlayson@gmail.com',
    'kianpatrickespina@gmail.com',
    'keanedwardumali@gmail.com',
    'zabrinacassandradiaz@gmail.com',
    'faithnaomiespina@gmail.com',
    'alessialayson@gmail.com',
    'eraicaleuterio@gmail.com',
    'eraialeuterio@gmail.com',
    'quinariabenetteumali@gmail.com',
    'denricituralde@gmail.com',
    'rylemathewbermudez@gmail.com',
    'ziondrakepascual@gmail.com',
    'princelucasmanuba@gmail.com',
    'patrickjrlagan@gmail.com',
    'marcdanielmonteliola@gmail.com',
    'samcrisdelmonteliola@gmail.com',
    'roseannjuaquis@gmail.com',
    'paulaangelanebreja@gmail.com',
    'amarajeanfernandez@gmail.com',
    'skylynnkirstenladeras@gmail.com',
    'brieyhannaabella@gmail.com',
    'dennisemanlolo@gmail.com',
    'miraciermalabay@gmail.com',
    'lauraisabellavillanueva@gmail.com',
    'abrielmonteliola@gmail.com',
    'andreazoedemesa@gmail.com',
    'deanalouieandrade@gmail.com',
    'dukejaydenpresilla@gmail.com',
    'kayrusmkhyalleoracion@gmail.com',
    'shaneisabelmonte@gmail.com',
    'fiannampatiag@gmail.com',
    'katelynreyes@gmail.com',
    'amirafaithnaling@gmail.com',
    'khyalleandreinebreja@gmail.com',
    'khalixnathanielnebreja@gmail.com',
    'sephgoro@gmail.com',
    'crisdeinielnebreja@gmail.com',
];

// Remove duplicates
$emails = array_unique($emails);

// Target registration date
$registrationDate = '2026-10-12 09:30:00';

echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
echo "   BULK OWNER REGISTRATION SCRIPT\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
echo "📅 Registration Date: October 12, 2026\n";
echo "👥 Total Emails: " . count($emails) . "\n";
echo "🔑 Default Password: password123\n";
echo "👤 Role: OWNER (Equipment Owners)\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";

$created = 0;
$skipped = 0;
$errors = 0;
$createdUsers = [];
$skippedUsers = [];

foreach ($emails as $email) {
    try {
        // Check if user already exists
        $existingUser = User::where('email', $email)->first();
        
        if ($existingUser) {
            $skipped++;
            $skippedUsers[] = $email;
            echo "⏭️  SKIP: {$email} (already exists as {$existingUser->role})\n";
            continue;
        }
        
        // Extract name from email
        $emailParts = explode('@', $email);
        $username = $emailParts[0];
        
        // Convert email username to proper name
        $name = $username;
        
        // Add spaces before capital letters
        $name = preg_replace('/([a-z])([A-Z])/', '$1 $2', $name);
        
        // Replace dots and underscores with spaces
        $name = str_replace(['.', '_'], ' ', $name);
        
        // Capitalize each word
        $name = ucwords($name);
        
        // Create new OWNER account with backdated timestamp
        $user = new User();
        $user->name = $name;
        $user->email = $email;
        $user->password = Hash::make('password123');
        $user->role = 'owner'; // IMPORTANT: Setting role as OWNER
        $user->account_status = 'approved';
        $user->email_verified_at = $registrationDate;
        $user->email_verification_code = null;
        $user->email_code_expires_at = null;
        $user->points = 0;
        
        // Temporarily disable timestamps to set custom dates
        $user->timestamps = false;
        $user->created_at = $registrationDate;
        $user->updated_at = $registrationDate;
        $user->save();
        
        $created++;
        $createdUsers[] = [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email
        ];
        
        echo "✅ CREATED: {$user->name} ({$email}) - ID: {$user->id} [OWNER]\n";
        
    } catch (\Exception $e) {
        $errors++;
        echo "❌ ERROR: {$email} - {$e->getMessage()}\n";
    }
}

echo "\n━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
echo "   REGISTRATION SUMMARY - OWNERS\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
echo "✅ Successfully Created: {$created}\n";
echo "⏭️  Skipped (Already Exist): {$skipped}\n";
echo "❌ Errors: {$errors}\n";
echo "📊 Total Processed: " . count($emails) . "\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";

if ($skipped > 0) {
    echo "⏭️  SKIPPED USERS (Already Registered):\n";
    foreach ($skippedUsers as $skippedEmail) {
        echo "   - {$skippedEmail}\n";
    }
    echo "\n";
}

if ($created > 0) {
    echo "📋 LOGIN INSTRUCTIONS FOR ALL NEW OWNERS:\n";
    echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
    echo "1. Go to FERMs login page\n";
    echo "2. Use their email address\n";
    echo "3. Default password: password123\n";
    echo "4. ⚠️  IMPORTANT: All users should change password after first login!\n\n";
    
    echo "👥 ALL NEWLY CREATED OWNERS:\n";
    echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
    echo sprintf("%-4s | %-35s | %s\n", "ID", "Name", "Email");
    echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
    foreach ($createdUsers as $userData) {
        echo sprintf("%-4d | %-35s | %s\n", 
            $userData['id'], 
            substr($userData['name'], 0, 35), 
            $userData['email']
        );
    }
    echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";
}

echo "🎯 ACCOUNT DETAILS:\n";
echo "   • Registration Date: October 12, 2026\n";
echo "   • Account Status: Approved (no verification needed)\n";
echo "   • Role: OWNER (Equipment Owner)\n";
echo "   • Email Verified: Yes\n";
echo "   • Can: List equipment, manage rentals, set GCash settings, view revenue\n\n";

// Show total owner count
$totalOwners = User::where('role', 'owner')->count();
$oct12Owners = User::where('role', 'owner')
    ->where('created_at', '2026-10-12 09:30:00')
    ->count();

$totalRenters = User::where('role', 'renter')->count();
$totalAdmins = User::where('role', 'admin')->count();

echo "📊 OVERALL STATISTICS:\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
echo "   👤 Total Owners: {$totalOwners}\n";
echo "   👥 Total Renters: {$totalRenters}\n";
echo "   🔐 Total Admins: {$totalAdmins}\n";
echo "   📊 Total Users: " . ($totalOwners + $totalRenters + $totalAdmins) . "\n";
echo "   📅 Owners registered on Oct 12, 2026: {$oct12Owners}\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";

echo "🚜 WHAT OWNERS CAN DO:\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
echo "✅ List farm equipment for rent (pending admin approval)\n";
echo "✅ Manage equipment inventory (CRUD operations)\n";
echo "✅ Set equipment status (available/maintenance)\n";
echo "✅ View and approve/reject rental requests\n";
echo "✅ Configure GCash payment settings (account name, number, QR code)\n";
echo "✅ Track revenue and rental statistics\n";
echo "✅ View owner dashboard with analytics\n";
echo "✅ Manage rental bookings for their equipment\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";

echo "🔐 TO CHANGE PASSWORD FOR ANY OWNER:\n";
echo "php artisan tinker\n";
echo "\$user = User::where('email', 'email@gmail.com')->first();\n";
echo "\$user->password = Hash::make('new_password');\n";
echo "\$user->save();\n\n";

echo "📝 TO VIEW OWNER DETAILS:\n";
echo "php artisan tinker\n";
echo "\$owner = User::where('email', 'email@gmail.com')->first();\n";
echo "echo \"Name: {\$owner->name}\\nRole: {\$owner->role}\\nStatus: {\$owner->account_status}\";\n\n";

echo "✅ Owner registration complete!\n";
