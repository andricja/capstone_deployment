<?php
/**
 * Bulk Renter Registration Script - Batch 2
 * Registration Date: October 12, 2026
 * Run: php bulk_register_renters_batch2.php
 */

require __DIR__ . '/capstone_backend/vendor/autoload.php';

$app = require_once __DIR__ . '/capstone_backend/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

// List of emails to register (Batch 2)
$emails = [
    'zandroabutar@gmail.com',
    'hinzeljamesfabellar@gmail.com',
    'jamescarlmadla@gmail.com',
    'princekobeloro@gmail.com',
    'kenjimigueldelacruz@gmail.com',
    'argusrafaelanog@gmail.com',
    'johnjosephbronia@gmail.com',
    'nicholasethanmantaring@gmail.com',
    'lukenolanjordan@gmail.com',
    'jameskenzomonsanto@gmail.com',
    'xhianxandriereni@gmail.com',
    'nathanvincentnaling@gmail.com',
    'aivreillshaunoliver@gmail.com',
    'austinjameshernandez@gmail.com',
    'marcuscalebhernandez@gmail.com',
    'stefaniejoylacdang@gmail.com',
    'ellamaysaludes@gmail.com',
    'sofiasarmiento@gmail.com',
    'princessjayannahavaloro@gmail.com',
    'princessamaracezar@gmail.com',
    'giniejanefabellar@gmail.com',
    'akishazerenealvarez@gmail.com',
    'chrishamangubat@gmail.com',
    'azherkhierosnebreja@gmail.com',
    'zylinejoysapungan@gmail.com',
    'ryleericjanda@gmail.com',
    'liamjacobcudiamat@gmail.com',
    'johnmikhaelclanza@gmail.com',
    'lovinedejesus@gmail.com',
    'emberhopehemady@gmail.com',
    'nievessollanocerezo@gmail.com',
    'leonacrissamnjustiano@gmail.com',
    'ashanmarickmercene@gmail.com',
    'shaneandreapatiag@gmail.com',
    'agniasonechkacarvajal@gmail.com',
    'johnluisnaling@gmail.com',
    'ivyjanepatiag@gmail.com',
    'alexakatedalina@gmail.com',
    'kennedylouisederecho@gmail.com',
    'alonzojandusay@gmail.com',
    'lucaseliomontales@gmail.com',
    'aezhajandusay@gmail.com',
    'generosemontales@gmail.com',
    'aamarahzachasiahlirio@gmail.com',
    'samarrahalisonyunus@gmail.com',
    'iezannlouremagcamit@gmail.com',
    'dwayneyohanpresentacion@gmail.com',
    'karlxiansina@gmail.com',
    'asherjohnnaling@gmail.com',
    'lezannlouremagcamit@gmail.com',
    'lukeasherpaz@gmail.com',
    'klydeaxlnaling@gmail.com',
    'lumeenclairebenlot@gmail.com',
    'sergeyromero@gmail.com',
    'manylanerupol@gmail.com',
    'rayashyrlynabero@gmail.com',
    'rasheliamacxinerefuerzo@gmail.com',
    'diannamaejao@gmail.com',
    'chlouiearriahmagcamit@gmail.com',
    'neonmontante@gmail.com',
    'zynebasellargavista@gmail.com',
    'angelldeenquerdymaano@gmail.com',
    'clintonjamesreyes@gmail.com',
    'johnphiliplayson@gmail.com',
    'xavierericjjanda@gmail.com',
    'princejoiranonciado@gmail.com',
    'kyleezekielumali@gmail.com',
    'johnambernaling@gmail.com',
    'zaynebasellargavista@gmail.com',
];

// Remove duplicates
$emails = array_unique($emails);

// Target registration date
$registrationDate = '2026-10-12 09:30:00';

echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
echo "   BULK RENTER REGISTRATION - BATCH 2\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
echo "📅 Registration Date: October 12, 2026\n";
echo "👥 Total Emails: " . count($emails) . "\n";
echo "🔑 Default Password: password123\n";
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
            echo "⏭️  SKIP: {$email} (already exists)\n";
            continue;
        }
        
        // Extract name from email
        $emailParts = explode('@', $email);
        $username = $emailParts[0];
        
        // Convert email username to proper name
        // Handle compound names better
        $name = $username;
        
        // Add spaces before capital letters
        $name = preg_replace('/([a-z])([A-Z])/', '$1 $2', $name);
        
        // Replace dots and underscores with spaces
        $name = str_replace(['.', '_'], ' ', $name);
        
        // Capitalize each word
        $name = ucwords($name);
        
        // Create new renter account with backdated timestamp
        $user = new User();
        $user->name = $name;
        $user->email = $email;
        $user->password = Hash::make('password123');
        $user->role = 'renter';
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
        
        echo "✅ CREATED: {$user->name} ({$email}) - ID: {$user->id}\n";
        
    } catch (\Exception $e) {
        $errors++;
        echo "❌ ERROR: {$email} - {$e->getMessage()}\n";
    }
}

echo "\n━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
echo "   REGISTRATION SUMMARY - BATCH 2\n";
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
    echo "📋 LOGIN INSTRUCTIONS FOR ALL NEW USERS:\n";
    echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
    echo "1. Go to FERMs login page\n";
    echo "2. Use their email address\n";
    echo "3. Default password: password123\n";
    echo "4. ⚠️  IMPORTANT: All users should change password after first login!\n\n";
    
    echo "👥 ALL NEWLY CREATED USERS:\n";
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
echo "   • Role: Renter\n";
echo "   • Email Verified: Yes\n";
echo "   • Ready to: Browse equipment, submit rentals, make payments\n\n";

// Show total renter count
$totalRenters = User::where('role', 'renter')->count();
$oct12Renters = User::where('role', 'renter')
    ->where('created_at', '2026-10-12 09:30:00')
    ->count();

echo "📊 OVERALL STATISTICS:\n";
echo "   • Total Renters in System: {$totalRenters}\n";
echo "   • Registered on Oct 12, 2026: {$oct12Renters}\n\n";

echo "🔐 TO CHANGE PASSWORD FOR ANY USER:\n";
echo "php artisan tinker\n";
echo "\$user = User::where('email', 'email@gmail.com')->first();\n";
echo "\$user->password = Hash::make('new_password');\n";
echo "\$user->save();\n\n";

echo "✅ Batch 2 registration complete!\n";
