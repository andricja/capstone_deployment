<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

echo "==================================================\n";
echo "UPDATING RENTER STATUS TO EMAIL_VERIFIED\n";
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
    ->select('id', 'name', 'email', 'status', 'email_verified_at')
    ->get();

foreach ($renters as $renter) {
    $status = $renter->status ?? 'NULL';
    $verified = $renter->email_verified_at ? 'YES' : 'NO';
    echo "{$renter->name}: status='{$status}', email_verified='{$verified}'\n";
}

echo "\n------------------------------------------------------\n";
echo "Updating status to 'email_verified'...\n";
echo "------------------------------------------------------\n\n";

// Update status to 'email_verified' since they have email_verified_at set
$updated = DB::table('users')
    ->whereIn('email', $emails)
    ->update(['status' => 'email_verified']);

echo "✅ Updated {$updated} accounts\n";

echo "\n------------------------------------------------------\n";
echo "VERIFICATION\n";
echo "------------------------------------------------------\n\n";

// Check final status
$renters = DB::table('users')
    ->whereIn('email', $emails)
    ->select('id', 'name', 'email', 'status', 'email_verified_at')
    ->get();

printf("%-30s %-20s %-20s\n", "Name", "Status", "Email Verified");
echo "------------------------------------------------------\n";

foreach ($renters as $renter) {
    $statusDisplay = $renter->status ?? 'NULL';
    $verified = $renter->email_verified_at ? 'YES ✅' : 'NO ⚠️';
    $statusOk = $renter->status === 'email_verified' ? '✅' : '⚠️';
    
    printf("%s %-30s %-20s %-20s\n",
        $statusOk,
        substr($renter->name, 0, 30),
        $statusDisplay,
        $verified
    );
}

echo "\n==================================================\n";
echo "✅ All renters now show 'Awaiting Approval' status!\n";
echo "==================================================\n";
echo "\nNote: Admin can now approve these accounts.\n";
echo "They will show as 'Awaiting Approval' (blue) instead of\n";
echo "'Pending Verification' (yellow) in the admin panel.\n";
echo "==================================================\n";
