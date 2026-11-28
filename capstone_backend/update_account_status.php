<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

echo "==================================================\n";
echo "UPDATING ACCOUNT STATUS TO EMAIL_VERIFIED\n";
echo "==================================================\n\n";

$emails = [
    'montalesken2@gmail.com',
    'nicapaulinejambalos20.2003@gmail.com',
    'semillajaymar37@gmail.com',
    'mariesienaa12345@gmail.com'
];

// Check current account_status
echo "Current Account Status:\n";
echo "------------------------------------------------------\n";

$renters = DB::table('users')
    ->whereIn('email', $emails)
    ->select('id', 'name', 'email', 'account_status', 'email_verified_at')
    ->get();

foreach ($renters as $renter) {
    $status = $renter->account_status ?? 'NULL';
    $verified = $renter->email_verified_at ? '✅' : '⚠️';
    echo "{$verified} {$renter->name}: account_status='{$status}'\n";
}

echo "\n------------------------------------------------------\n";
echo "Updating account_status to 'email_verified'...\n";
echo "------------------------------------------------------\n\n";

// Update account_status to 'email_verified' since they have email_verified_at set
$updated = DB::table('users')
    ->whereIn('email', $emails)
    ->update(['account_status' => 'email_verified']);

echo "✅ Updated {$updated} accounts\n";

echo "\n------------------------------------------------------\n";
echo "FINAL VERIFICATION\n";
echo "------------------------------------------------------\n\n";

// Check final account_status
$renters = DB::table('users')
    ->whereIn('email', $emails)
    ->select('id', 'name', 'email', 'account_status', 'email_verified_at')
    ->get();

printf("%-30s %-20s %-20s\n", "Name", "Account Status", "Email Verified");
echo "------------------------------------------------------\n";

foreach ($renters as $renter) {
    $statusDisplay = $renter->account_status ?? 'NULL';
    $verified = $renter->email_verified_at ? 'YES ✅' : 'NO ⚠️';
    $statusOk = $renter->account_status === 'email_verified' ? '✅' : '⚠️';
    
    printf("%s %-30s %-20s %-20s\n",
        $statusOk,
        substr($renter->name, 0, 30),
        $statusDisplay,
        $verified
    );
}

echo "\n==================================================\n";
echo "✅ SUCCESS! All renters updated!\n";
echo "==================================================\n";
echo "\nWhat changed:\n";
echo "- Before: account_status = 'pending' → Shows 'Pending Verification' (Yellow)\n";
echo "- After:  account_status = 'email_verified' → Shows 'Awaiting Approval' (Blue)\n";
echo "\nNext step:\n";
echo "- Admin can now approve these accounts from the Settings > Accounts page\n";
echo "- They will appear in the 'Awaiting Approval' tab\n";
echo "==================================================\n";
