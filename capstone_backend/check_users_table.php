<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

echo "==================================================\n";
echo "CHECKING USERS TABLE STRUCTURE\n";
echo "==================================================\n\n";

// Get table columns
$columns = DB::select("DESCRIBE users");

echo "Users table columns:\n";
echo "------------------------------------------------------\n";
foreach ($columns as $column) {
    echo "- {$column->Field} ({$column->Type})\n";
}

echo "\n------------------------------------------------------\n";
echo "CHECKING NEW RENTER ACCOUNTS\n";
echo "------------------------------------------------------\n\n";

$emails = [
    'montalesken2@gmail.com',
    'nicapaulinejambalos20.2003@gmail.com',
    'semillajaymar37@gmail.com',
    'mariesienaa12345@gmail.com'
];

$renters = DB::table('users')
    ->whereIn('email', $emails)
    ->get();

if ($renters->count() > 0) {
    echo "Found {$renters->count()} renter accounts\n\n";
    
    foreach ($renters as $renter) {
        echo "------------------------------------------------------\n";
        echo "Name: {$renter->name}\n";
        echo "Email: {$renter->email}\n";
        echo "Role: {$renter->role}\n";
        echo "Email Verified At: " . ($renter->email_verified_at ?? 'NULL') . "\n";
        echo "Created At: {$renter->created_at}\n";
        
        // Check all columns that might affect status
        if (isset($renter->is_approved)) {
            echo "Is Approved: {$renter->is_approved}\n";
        }
        if (isset($renter->verified)) {
            echo "Verified: {$renter->verified}\n";
        }
        if (isset($renter->status)) {
            echo "Status: {$renter->status}\n";
        }
        if (isset($renter->account_status)) {
            echo "Account Status: {$renter->account_status}\n";
        }
    }
}

echo "\n==================================================\n";
