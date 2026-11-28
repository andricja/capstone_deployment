<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

echo "==================================================\n";
echo "UPDATING RICO HARVESTER RENTAL DATES\n";
echo "==================================================\n\n";

// Find Rico Harvester rental
$rental = DB::table('rental_requests')
    ->join('equipment', 'rental_requests.equipment_id', '=', 'equipment.id')
    ->join('users', 'equipment.owner_id', '=', 'users.id')
    ->where('equipment.name', 'Rico Harvester')
    ->select('rental_requests.*', 'equipment.name as equipment_name', 'users.name as owner_name')
    ->first();

if (!$rental) {
    echo "⚠️ Rico Harvester rental not found!\n";
    exit;
}

echo "Found rental:\n";
echo "  Equipment: {$rental->equipment_name}\n";
echo "  Owner: {$rental->owner_name}\n";
echo "  Rental ID: {$rental->id}\n";
echo "  Current rental_date: {$rental->rental_date}\n";
echo "  Current created_at: {$rental->created_at}\n";
echo "  Current updated_at: {$rental->updated_at}\n";
echo "  Current paid_at: " . ($rental->paid_at ?? 'NULL') . "\n";
echo "\n";

// New dates
$rentalDate = Carbon::create(2026, 10, 15, 9, 0, 0);  // Oct 15, 2026 9:00 AM
$createdAt = Carbon::create(2026, 10, 14, 10, 0, 0);  // Oct 14, 2026 10:00 AM (created before rental)
$paidAt = $rental->paid_at ? Carbon::create(2026, 10, 15, 8, 0, 0) : null;  // Oct 15, 2026 8:00 AM (paid before rental)

echo "Updating to:\n";
echo "  rental_date: {$rentalDate}\n";
echo "  created_at: {$createdAt}\n";
echo "  updated_at: {$createdAt}\n";
echo "  paid_at: " . ($paidAt ? $paidAt->format('Y-m-d H:i:s') : 'NULL') . "\n";
echo "\n";

// Update the rental
DB::table('rental_requests')
    ->where('id', $rental->id)
    ->update([
        'rental_date' => $rentalDate,
        'created_at' => $createdAt,
        'updated_at' => $createdAt,
        'paid_at' => $paidAt,
    ]);

echo "✅ Updated rental dates successfully!\n";

// Verify
echo "\n------------------------------------------------------\n";
echo "VERIFICATION\n";
echo "------------------------------------------------------\n";

$updated = DB::table('rental_requests')
    ->where('id', $rental->id)
    ->first();

echo "Updated rental:\n";
echo "  rental_date: {$updated->rental_date}\n";
echo "  created_at: {$updated->created_at}\n";
echo "  updated_at: {$updated->updated_at}\n";
echo "  paid_at: " . ($updated->paid_at ?? 'NULL') . "\n";

echo "\n==================================================\n";
echo "✅ COMPLETE!\n";
echo "==================================================\n";
echo "\nExpected Display:\n";
echo "- Rental Period: Oct 15, 2026\n";
echo "- Payment Tracker Date: Oct 15, 2026\n";
echo "- Rental Receipt: 10/14/2026 (created date)\n";
echo "- Earnings Trend: 10/14/2026 (created date)\n";
echo "==================================================\n";
