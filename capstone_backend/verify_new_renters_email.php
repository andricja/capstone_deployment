<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

echo "==================================================\n";
echo "VERIFYING EMAIL FOR NEW RENTER ACCOUNTS\n";
echo "==================================================\n\n";

$emails = [
    'montalesken2@gmail.com',
    'nicapaulinejambalos20.2003@gmail.com',
    'semillajaymar37@gmail.com',
    'mariesienaa12345@gmail.com'
];

// Check current status
echo "Current Status:\n";
echo "------------------------------------------------------\n";

$renters = DB::table('users')
    ->whereIn('email', $emails)
    ->select('id', 'name', 'email', 'email_verified_at', 'created_at')
    ->get();

foreach ($renters as $renter) {
    $verified = $renter->email_verified_at ? '✅ Verified' : '⚠️ Not Verified';
    echo "{$verified} - {$renter->name} ({$renter->email})\n";
}

echo "\n------------------------------------------------------\n";
echo "Setting email_verified_at to registration date...\n";
echo "------------------------------------------------------\n\n";

// Update email_verified_at for each renter
foreach ($renters as $renter) {
    // Set email_verified_at to same as created_at (registration time)
    DB::table('users')
        ->where('id', $renter->id)
        ->update([
            'email_verified_at' => $renter->created_at
        ]);
    
    echo "✅ Verified: {$renter->name}\n";
}

echo "\n------------------------------------------------------\n";
echo "VERIFICATION COMPLETE\n";
echo "------------------------------------------------------\n\n";

// Check final status
$verifiedRenters = DB::table('users')
    ->whereIn('email', $emails)
    ->select('id', 'name', 'email', 'email_verified_at')
    ->get();

foreach ($verifiedRenters as $renter) {
    $status = $renter->email_verified_at ? '✅' : '⚠️';
    $date = $renter->email_verified_at ? date('Y-m-d H:i:s', strtotime($renter->email_verified_at)) : 'NULL';
    echo "{$status} {$renter->name} - Verified at: {$date}\n";
}

echo "\n==================================================\n";
echo "✅ All 4 renters are now verified!\n";
echo "==================================================\n";
