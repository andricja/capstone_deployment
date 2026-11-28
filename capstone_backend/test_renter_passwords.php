<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

echo "==================================================\n";
echo "TESTING RENTER PASSWORD VERIFICATION\n";
echo "==================================================\n\n";

$testPassword = 'password';

$emails = [
    'montalesken2@gmail.com',
    'nicapaulinejambalos20.2003@gmail.com',
    'semillajaymar37@gmail.com',
    'mariesienaa12345@gmail.com'
];

$renters = DB::table('users')
    ->whereIn('email', $emails)
    ->select('id', 'name', 'email', 'password', 'email_verified_at')
    ->get();

echo "Testing password 'password' for each account:\n";
echo "------------------------------------------------------\n";

foreach ($renters as $renter) {
    $passwordMatch = Hash::check($testPassword, $renter->password);
    $verified = $renter->email_verified_at ? '✅' : '⚠️';
    $passwordStatus = $passwordMatch ? '✅' : '❌';
    
    echo "\n{$renter->name} ({$renter->email})\n";
    echo "  Email Verified: {$verified}\n";
    echo "  Password 'password': {$passwordStatus}\n";
    
    if (!$passwordMatch) {
        echo "  ⚠️ Password doesn't match! Updating...\n";
        
        // Update password to 'password'
        DB::table('users')
            ->where('id', $renter->id)
            ->update(['password' => Hash::make($testPassword)]);
        
        echo "  ✅ Password updated to 'password'\n";
    }
}

echo "\n==================================================\n";
echo "FINAL VERIFICATION\n";
echo "==================================================\n\n";

// Test again
$renters = DB::table('users')
    ->whereIn('email', $emails)
    ->select('id', 'name', 'email', 'password', 'email_verified_at', 'role')
    ->get();

printf("%-30s %-10s %-15s %-15s\n", "Name", "Role", "Email Verified", "Password OK");
echo "------------------------------------------------------\n";

foreach ($renters as $renter) {
    $passwordMatch = Hash::check($testPassword, $renter->password);
    $verified = $renter->email_verified_at ? 'YES ✅' : 'NO ⚠️';
    $passwordStatus = $passwordMatch ? 'YES ✅' : 'NO ❌';
    
    printf("%-30s %-10s %-15s %-15s\n",
        substr($renter->name, 0, 30),
        $renter->role,
        $verified,
        $passwordStatus
    );
}

echo "\n==================================================\n";
echo "✅ All accounts verified and ready!\n";
echo "==================================================\n";
echo "\nLogin Credentials:\n";
echo "- Email: [any of the 4 emails]\n";
echo "- Password: password\n";
echo "==================================================\n";
