<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
use Illuminate\Support\Facades\DB;

echo "Checking Rejie Dudas rentals...\n\n";

$rentals = DB::table('rental_requests as rr')
    ->join('equipment as eq', 'rr.equipment_id', '=', 'eq.id')
    ->where('rr.renter_id', 50)
    ->whereIn('eq.id', [86, 87])
    ->select('rr.id', 'rr.start_date', 'rr.end_date', 'rr.created_at', 'eq.name', 'eq.id as eq_id')
    ->orderBy('eq.id')
    ->get();

foreach ($rentals as $r) {
    echo "{$r->name} (ID: {$r->eq_id}):\n";
    echo "  Rental ID: {$r->id}\n";
    echo "  Start: {$r->start_date}\n";
    echo "  End: {$r->end_date}\n";
    echo "  Created: {$r->created_at}\n\n";
}

// Fix Rico Handtractor if needed
$handtractor = $rentals->firstWhere('eq_id', 87);
if ($handtractor && $handtractor->start_date !== '2026-11-05') {
    echo "Fixing Rico Handtractor...\n";
    DB::table('rental_requests')->where('id', $handtractor->id)->update([
        'start_date' => '2026-11-05',
        'end_date' => '2026-11-05'
    ]);
    echo "✅ Fixed! Now: Nov 5, 2026\n";
}
