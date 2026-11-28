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

// Find Rico Harvester rental (ID: 5)
$rentalId = 5;

$rental = DB::table('rental_requests')->where('id', $rentalId)->first();

if (!$rental) {
    echo "⚠️ Rental ID {$rentalId} not found!\n";
    exit;
}

echo "Current dates:\n";
echo "  start_date: {$rental->start_date}\n";
echo "  end_date: {$rental->end_date}\n";
echo "  created_at: {$rental->created_at}\n";
echo "  paid_at: " . ($rental->paid_at ?? 'NULL') . "\n";
echo "\n";

// New dates as requested:
// - Period (start_date/end_date): Oct 15, 2026
// - Payment Tracker date (paid_at): Oct 15, 2026
// - Rental Receipt & Earnings Trend (created_at): Oct 14, 2026

$startDate = '2026-10-15';  // Oct 15, 2026
$endDate = '2026-10-16';    // Oct 16, 2026 (1 day rental)
$createdAt = Carbon::create(2026, 10, 14, 10, 0, 0);  // Oct 14, 2026 10:00 AM
$paidAt = Carbon::create(2026, 10, 15, 9, 0, 0);       // Oct 15, 2026 9:00 AM

echo "Updating to:\n";
echo "  start_date: {$startDate}\n";
echo "  end_date: {$endDate}\n";
echo "  created_at: {$createdAt}\n";
echo "  paid_at: {$paidAt}\n";
echo "\n";

// Update the rental
DB::table('rental_requests')
    ->where('id', $rentalId)
    ->update([
        'start_date' => $startDate,
        'end_date' => $endDate,
        'created_at' => $createdAt,
        'updated_at' => $createdAt,
        'paid_at' => $paidAt,
    ]);

echo "✅ Updated successfully!\n";

// Verify
echo "\n------------------------------------------------------\n";
echo "VERIFICATION\n";
echo "------------------------------------------------------\n";

$updated = DB::table('rental_requests')->where('id', $rentalId)->first();

echo "Updated dates:\n";
echo "  start_date: {$updated->start_date}\n";
echo "  end_date: {$updated->end_date}\n";
echo "  created_at: {$updated->created_at}\n";
echo "  paid_at: {$updated->paid_at}\n";

echo "\n==================================================\n";
echo "✅ COMPLETE!\n";
echo "==================================================\n";
echo "\nExpected Display:\n";
echo "- Period (Rental card): Oct 15 - Oct 16, 2026\n";
echo "- Payment Tracker Date: Oct 15, 2026\n";
echo "- Rental Receipt: 10/14/2026\n";
echo "- Earnings Trend: 10/14/2026\n";
echo "==================================================\n";
