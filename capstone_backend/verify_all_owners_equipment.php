<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use App\Models\Equipment;

echo "==================================================\n";
echo "VERIFICATION: Multiple Owners Equipment\n";
echo "==================================================\n\n";

$ownerEmails = [
    'monicahiloma38@gmail.com',
    'nclxvlr@gmail.com',
    'jelienperez12@gmail.com',
    'endayaangeline482@gmail.com',
    'polinariojohnjosepha@gmail.com',
    'johnverdr@gmail.com',
    'fajiculaymarissa@gmail.com',
    'ricojayfaigaoespanola@gmail.com',
    'johnreypoyaoan793@gmail.com',
];

$totalEquipment = 0;
$ownerCount = 0;

foreach ($ownerEmails as $email) {
    $owner = User::where('email', $email)->first();
    
    if (!$owner) {
        echo "❌ {$email} - NOT FOUND\n";
        continue;
    }
    
    $equipmentCount = Equipment::where('owner_id', $owner->id)->count();
    $totalEquipment += $equipmentCount;
    $ownerCount++;
    
    $status = $equipmentCount === 5 ? '✅' : '⚠️';
    echo "{$status} {$owner->name} ({$email}): {$equipmentCount} equipment\n";
}

echo "\n==================================================\n";
echo "SUMMARY\n";
echo "==================================================\n";
echo "Owners Processed: {$ownerCount}/9\n";
echo "Total Equipment: {$totalEquipment} items\n";
echo "Expected: " . ($ownerCount * 5) . " items (5 per owner)\n";
echo "Status: " . ($totalEquipment === ($ownerCount * 5) ? "✅ SUCCESS" : "⚠️ INCOMPLETE") . "\n";
echo "==================================================\n";
