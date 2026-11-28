<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

echo "==================================================\n";
echo "CHECKING RENTAL_REQUESTS TABLE STRUCTURE\n";
echo "==================================================\n\n";

// Get table columns
$columns = DB::select("DESCRIBE rental_requests");

echo "rental_requests table columns:\n";
echo "------------------------------------------------------\n";
foreach ($columns as $column) {
    echo "- {$column->Field} ({$column->Type})\n";
}

echo "\n------------------------------------------------------\n";
echo "RICO HARVESTER RENTAL DATA\n";
echo "------------------------------------------------------\n\n";

// Find Rico Harvester rental
$rental = DB::table('rental_requests')
    ->join('equipment', 'rental_requests.equipment_id', '=', 'equipment.id')
    ->join('users as renters', 'rental_requests.renter_id', '=', 'renters.id')
    ->where('equipment.name', 'Rico Harvester')
    ->select('rental_requests.*', 'equipment.name as equipment_name', 'renters.name as renter_name')
    ->first();

if ($rental) {
    echo "Rico Harvester Rental (ID: {$rental->id}):\n";
    echo "------------------------------------------------------\n";
    foreach ($rental as $key => $value) {
        if ($key !== 'equipment_name' && $key !== 'renter_name') {
            echo "{$key}: " . ($value ?? 'NULL') . "\n";
        }
    }
} else {
    echo "⚠️ Rico Harvester rental not found!\n";
}

echo "\n==================================================\n";
