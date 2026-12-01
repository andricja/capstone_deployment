<?php
/**
 * Bulk Renter Registration Script
 * Registration Date: October 12, 2026
 * Run: php bulk_register_renters.php
 */

require __DIR__ . '/capstone_backend/vendor/autoload.php';

$app = require_once __DIR__ . '/capstone_backend/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

// List of emails to register
$emails = [
    'bonnamadla@gmail.com',
    'cristelannloro@gmail.com',
    'annmargaretdelacruz@gmail.com',
    'sherylmagtibay@gmail.com',
    'jericaoliver@gmail.com',
    'janinemantaring@gmail.com',
    'jordan@gmail.com',
    'kianahsarahlamboloto@gmail.com',
    'roxanelargado@gmail.com',
    'ederlynfernandez@gmail.com',
    'ivyoliver@gmail.com',
    'krizeamaloulamboloto@gmail.com',
    'marisonhernandez@gmail.com',
    'analizamendoza@gmail.com',
    'emelindanaling@gmail.com',
    'frelynsinerez@gmail.com',
    'judyannalipin@gmail.com',
    'maribethalvarez@gmail.com',
    'mangubat@gmail.com',
    'nebreja@gmail.com',
    'ladilynsapunto@gmail.com',
    'princessjanda@gmail.com',
    'leannemariemandia@gmail.com',
    'shierdlynnclanza@gmail.com',
    'kristinemaydejesus@gmail.com',
    'hemady@gmail.com',
    'bernadethtallado@gmail.com',
    'justiano@gmail.com',
    'mariatheatan@gmail.com',
    'rizzanncruzat@gmail.com',
    'carvajal@gmail.com',
    'jnaling@gmail.com',
    'maryjanenollos@gmail.com',
    'ricohermoso@gmail.com',
    'leajalamanan@gmail.com',
    'almajandusay@gmail.com',
    'joannanemaejambalos@gmail.com',
    'ladylynmontales@gmail.com',
    'angelroseaquino@gmail.com',
    'allysamaeleona@gmail.com',
    'roseannpaz@gmail.com',
    'jadeyvonneelevera@gmail.com',
    'marynellsina@gmail.com',
    'jezrelnaling@gmail.com',
    'roseannmagcamit@gmail.com',
    'catherineramos@gmail.com',
    'benlot@gmail.com',
    'maryroseledesma@gmail.com',
    'violetarupol@gmail.com',
    'ronashyrabero@gmail.com',
    'renzelcalderon@gmail.com',
    'evelnyjao@gmail.com',
    'janellevienmarayan@gmail.com',
    'catherinemontante@gmail.com',
    'juliemaelargavista@gmail.com',
    'maano@gmail.com',
    'chonatolentino@gmail.com',
    'amorlayson@gmail.com',
    'kristineumali@gmail.com',
    'abegaillayson@gmail.com',
    'rizzamaeesperagosa@gmail.com',
    'sherilyntorres@gmail.com',
    'kristinetrasmonte@gmail.com',
    'melanlayson@gmail.com',
    'kayceejarabe@gmail.com',
    'agnesmartos@gmail.com',
    'danicafurigay@gmail.com',
    'princessluisbermudez@gmail.com',
    'abegailpascual@gmail.com',
    'kimberlyoronan@gmail.com',
    'florenfamilara@gmail.com',
    'mariconmonteliola@gmail.com',
    'leizelmonteliola@gmail.com',
    'rosemariejuaquis@gmail.com',
    'reahnebreja@gmail.com',
    'leahmanuba@gmail.com',
    'rheylalainegomez@gmail.com',
    'reinalenelustre@gmail.com',
    'emerlinemanlolo@gmail.com',
    'sherylmonteliola@gmail.com',
    'reamendez@gmail.com',
    'arlynperadilla@gmail.com',
    'maryjoycedemesa@gmail.com',
    'andrade@gmail.com',
    'abeagilmarayan@gmail.com',
    'bernadethmagsisi@gmail.com',
    'jessamonte@gmail.com',
    'joanmanzalapuz@gmail.com',
    'evareyes@gmail.com',
    'abegailnaling@gmail.com',
    'analizalumawig@gmail.com',
    'genalyngoro@gmail.com',
    'mariellucian@gmail.com',
];

// Remove duplicates
$emails = array_unique($emails);

// Target registration date
$registrationDate = '2026-10-12 09:30:00';

echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
echo "   BULK RENTER REGISTRATION SCRIPT\n";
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
        // e.g., bonnamadla -> Bonna Madla, cristelannloro -> Cristel Ann Loro
        $name = ucwords(str_replace('.', ' ', preg_replace('/([a-z])([A-Z])/', '$1 $2', $username)));
        
        // If name is too simple, use a better format
        if (strlen($name) < 5) {
            $name = ucfirst($username);
        }
        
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
echo "   REGISTRATION SUMMARY\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
echo "✅ Successfully Created: {$created}\n";
echo "⏭️  Skipped (Already Exist): {$skipped}\n";
echo "❌ Errors: {$errors}\n";
echo "📊 Total Processed: " . count($emails) . "\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";

if ($skipped > 0) {
    echo "⏭️  SKIPPED USERS:\n";
    foreach ($skippedUsers as $skippedEmail) {
        echo "   - {$skippedEmail}\n";
    }
    echo "\n";
}

if ($created > 0) {
    echo "📋 LOGIN INSTRUCTIONS FOR ALL NEW USERS:\n";
    echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
    echo "1. Go to FERMs login page\n";
    echo "2. Use their email address (e.g., bonnamadla@gmail.com)\n";
    echo "3. Default password: password123\n";
    echo "4. ⚠️  IMPORTANT: All users should change password after first login!\n\n";
    
    echo "👥 ALL CREATED USERS:\n";
    echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
    foreach ($createdUsers as $userData) {
        echo sprintf("ID: %-4d | %-30s | %s\n", 
            $userData['id'], 
            $userData['name'], 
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

echo "🔐 TO CHANGE PASSWORD FOR ANY USER:\n";
echo "php artisan tinker\n";
echo "\$user = User::where('email', 'email@gmail.com')->first();\n";
echo "\$user->password = Hash::make('new_password');\n";
echo "\$user->save();\n\n";

echo "🗑️  TO DELETE A USER:\n";
echo "php artisan tinker\n";
echo "User::where('email', 'email@gmail.com')->delete();\n\n";

echo "✅ Bulk registration complete!\n";
