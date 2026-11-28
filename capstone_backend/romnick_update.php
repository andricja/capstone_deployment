<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
use Illuminate\Support\Facades\DB;

echo "==================================================\n";
echo "UPDATING ROMNICK MORES GADO RENTALS\n";
echo "==================================================\n\n";

$renterId = 29; // Romnick Mores Gado

// Find all 4 rentals
$mfallmar = DB::table('rental_requests as rr')
    ->join('equipment as eq', 'rr.equipment_id', '=', 'eq.id')
    ->where('rr.renter_id', $renterId)
    ->where('eq.id', 85) // M-Fallmar
    ->select('rr.id', 'rr.total_cost', 'eq.name')
    ->orderBy('rr.id')
    ->get();

$handtractor = DB::table('rental_requests as rr')
    ->join('equipment as eq', 'rr.equipment_id', '=', 'eq.id')
    ->where('rr.renter_id', $renterId)
    ->where('eq.id', 83) // John Handtractor
    ->select('rr.id', 'rr.total_cost', 'eq.name')
    ->orderBy('rr.id')
    ->get();

echo "Found rentals:\n";
echo "M-Fallmar rentals: " . $mfallmar->count() . "\n";
foreach ($mfallmar as $r) {
    echo "  - ID {$r->id}: ₱{$r->total_cost}\n";
}
echo "\nJohn Handtractor rentals: " . $handtractor->count() . "\n";
foreach ($handtractor as $r) {
    echo "  - ID {$r->id}: ₱{$r->total_cost}\n";
}
echo "\n";

// ==================================================
// UPDATE M-FALLMAR RENTALS (Both to Nov 6, 2026)
// ==================================================
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
echo "UPDATING M-FALLMAR RENTALS\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";

foreach ($mfallmar as $rental) {
    DB::table('rental_requests')->where('id', $rental->id)->update([
        'start_date' => '2026-11-06',
        'end_date' => '2026-11-06',
        'created_at' => '2026-11-05 09:00:00',
        'paid_at' => '2026-11-05 09:00:00',
        'updated_at' => '2026-11-05 09:00:00'
    ]);
    echo "✅ Updated M-Fallmar rental ID {$rental->id} (₱{$rental->total_cost})\n";
    
    // Audit log
    $audit = DB::table('audit_logs')
        ->where('user_id', $renterId)
        ->where('auditable_type', 'App\\Models\\RentalRequest')
        ->where('auditable_id', $rental->id)
        ->first();
    
    if (!$audit) {
        DB::table('audit_logs')->insert([
            'user_id' => $renterId,
            'action' => 'CREATE',
            'auditable_type' => 'App\\Models\\RentalRequest',
            'auditable_id' => $rental->id,
            'description' => 'Created rental request for M-Fallmar',
            'created_at' => '2026-11-05 09:05:00',
            'updated_at' => '2026-11-05 09:05:00'
        ]);
    } else {
        DB::table('audit_logs')->where('id', $audit->id)->update([
            'created_at' => '2026-11-05 09:05:00',
            'updated_at' => '2026-11-05 09:05:00'
        ]);
    }
}

echo "   Rental Period: Nov 6, 2026\n";
echo "   Receipt Date: Nov 5, 2026\n\n";

// ==================================================
// UPDATE JOHN HANDTRACTOR RENTALS (Both to Nov 13, 2026)
// ==================================================
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
echo "UPDATING JOHN HANDTRACTOR RENTALS\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";

foreach ($handtractor as $rental) {
    DB::table('rental_requests')->where('id', $rental->id)->update([
        'start_date' => '2026-11-13',
        'end_date' => '2026-11-13',
        'created_at' => '2026-11-12 09:00:00',
        'paid_at' => '2026-11-12 09:00:00',
        'updated_at' => '2026-11-12 09:00:00'
    ]);
    echo "✅ Updated John Handtractor rental ID {$rental->id} (₱{$rental->total_cost})\n";
    
    // Audit log
    $audit = DB::table('audit_logs')
        ->where('user_id', $renterId)
        ->where('auditable_type', 'App\\Models\\RentalRequest')
        ->where('auditable_id', $rental->id)
        ->first();
    
    if (!$audit) {
        DB::table('audit_logs')->insert([
            'user_id' => $renterId,
            'action' => 'CREATE',
            'auditable_type' => 'App\\Models\\RentalRequest',
            'auditable_id' => $rental->id,
            'description' => 'Created rental request for John Handtractor',
            'created_at' => '2026-11-12 09:05:00',
            'updated_at' => '2026-11-12 09:05:00'
        ]);
    } else {
        DB::table('audit_logs')->where('id', $audit->id)->update([
            'created_at' => '2026-11-12 09:05:00',
            'updated_at' => '2026-11-12 09:05:00'
        ]);
    }
}

echo "   Rental Period: Nov 13, 2026\n";
echo "   Receipt Date: Nov 12, 2026\n\n";

// ==================================================
// VERIFICATION
// ==================================================
echo "==================================================\n";
echo "VERIFICATION\n";
echo "==================================================\n\n";

$allRentals = DB::table('rental_requests as rr')
    ->join('equipment as eq', 'rr.equipment_id', '=', 'eq.id')
    ->where('rr.renter_id', $renterId)
    ->whereIn('eq.id', [85, 83])
    ->select('rr.id', 'rr.start_date', 'rr.created_at', 'rr.total_cost', 'eq.name')
    ->orderBy('rr.start_date')
    ->get();

foreach ($allRentals as $r) {
    echo "{$r->name} (ID {$r->id}):\n";
    echo "  Period: {$r->start_date}\n";
    echo "  Receipt: {$r->created_at}\n";
    echo "  Cost: ₱{$r->total_cost}\n\n";
}

$auditCount = DB::table('audit_logs')
    ->where('user_id', $renterId)
    ->whereIn(DB::raw('DATE(created_at)'), ['2026-11-05', '2026-11-12'])
    ->count();

echo "Audit Logs (Nov 5 & Nov 12): {$auditCount}\n\n";

echo "==================================================\n";
echo "✅ ALL 4 RENTALS UPDATED!\n";
echo "==================================================\n\n";

echo "Summary:\n";
echo "• 2x M-Fallmar: Period Nov 6, Receipt Nov 5\n";
echo "• 2x John Handtractor: Period Nov 13, Receipt Nov 12\n";
echo "• Total: 4 rentals updated for Romnick Mores Gado\n";
