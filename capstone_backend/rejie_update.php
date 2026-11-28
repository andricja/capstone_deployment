<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
use Illuminate\Support\Facades\DB;

echo "==================================================\n";
echo "UPDATING REJIE DUDAS RENTALS\n";
echo "==================================================\n\n";

$renterId = 50; // Rejie Dudas

// Find both rentals
$harvester = DB::table('rental_requests as rr')
    ->join('equipment as eq', 'rr.equipment_id', '=', 'eq.id')
    ->where('rr.renter_id', $renterId)
    ->where('eq.id', 86) // Rico Harvester
    ->select('rr.id', 'rr.total_cost', 'eq.name')
    ->first();

$tractor = DB::table('rental_requests as rr')
    ->join('equipment as eq', 'rr.equipment_id', '=', 'eq.id')
    ->where('rr.renter_id', $renterId)
    ->where('eq.id', 87) // Rico Handtractor
    ->select('rr.id', 'rr.total_cost', 'eq.name')
    ->first();

if (!$harvester || !$tractor) {
    echo "❌ One or both rentals not found!\n";
    echo "Harvester: " . ($harvester ? "Found (ID {$harvester->id})" : "Not found") . "\n";
    echo "Tractor: " . ($tractor ? "Found (ID {$tractor->id})" : "Not found") . "\n";
    exit;
}

echo "Found rentals:\n";
echo "1. Rico Harvester - Rental ID: {$harvester->id} - ₱{$harvester->total_cost}\n";
echo "2. Rico Handtractor - Rental ID: {$tractor->id} - ₱{$tractor->total_cost}\n\n";

// ==================================================
// RENTAL 1: Rico Harvester
// ==================================================
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
echo "RENTAL 1: RICO HARVESTER\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";

// Update Rico Harvester rental
DB::table('rental_requests')->where('id', $harvester->id)->update([
    'start_date' => '2026-10-17',
    'end_date' => '2026-10-17',
    'created_at' => '2026-10-16 09:00:00',
    'paid_at' => '2026-10-16 09:00:00',
    'updated_at' => '2026-10-16 09:00:00'
]);
echo "✅ Updated Rico Harvester rental (ID {$harvester->id})\n";
echo "   Rental Period: Oct 17, 2026\n";
echo "   Receipt Date: Oct 16, 2026\n\n";

// Audit log for harvester
$auditH = DB::table('audit_logs')
    ->where('user_id', $renterId)
    ->where('auditable_type', 'App\\Models\\RentalRequest')
    ->where('auditable_id', $harvester->id)
    ->first();

if (!$auditH) {
    DB::table('audit_logs')->insert([
        'user_id' => $renterId,
        'action' => 'CREATE',
        'auditable_type' => 'App\\Models\\RentalRequest',
        'auditable_id' => $harvester->id,
        'description' => 'Created rental request for Rico Harvester',
        'created_at' => '2026-10-16 09:05:00',
        'updated_at' => '2026-10-16 09:05:00'
    ]);
    echo "✅ Created audit log for Rico Harvester\n";
} else {
    DB::table('audit_logs')->where('id', $auditH->id)->update([
        'created_at' => '2026-10-16 09:05:00',
        'updated_at' => '2026-10-16 09:05:00'
    ]);
    echo "✅ Updated audit log for Rico Harvester\n";
}

// Session for 10/16/2026
$sessionOct16 = DB::table('user_sessions')
    ->where('user_id', $renterId)
    ->whereDate('login_time', '2026-10-16')
    ->first();

if (!$sessionOct16) {
    DB::table('user_sessions')->insert([
        'user_id' => $renterId,
        'ip_address' => '127.0.0.1',
        'user_agent' => 'Mozilla/5.0',
        'login_time' => '2026-10-16 08:55:00',
        'logout_time' => '2026-10-16 09:30:00',
        'created_at' => '2026-10-16 08:55:00',
        'updated_at' => '2026-10-16 09:30:00'
    ]);
    echo "✅ Created user session for 10/16/2026\n\n";
} else {
    DB::table('user_sessions')->where('id', $sessionOct16->id)->update([
        'login_time' => '2026-10-16 08:55:00',
        'logout_time' => '2026-10-16 09:30:00'
    ]);
    echo "✅ Updated user session for 10/16/2026\n\n";
}

// ==================================================
// RENTAL 2: Rico Handtractor
// ==================================================
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
echo "RENTAL 2: RICO HANDTRACTOR\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";

// Update Rico Handtractor rental
DB::table('rental_requests')->where('id', $tractor->id)->update([
    'start_date' => '2026-11-05',
    'end_date' => '2026-11-05',
    'created_at' => '2026-11-04 09:00:00',
    'paid_at' => '2026-11-04 09:00:00',
    'updated_at' => '2026-11-04 09:00:00'
]);
echo "✅ Updated Rico Handtractor rental (ID {$tractor->id})\n";
echo "   Rental Period: Nov 5, 2026\n";
echo "   Receipt Date: Nov 4, 2026\n\n";

// Audit log for tractor
$auditT = DB::table('audit_logs')
    ->where('user_id', $renterId)
    ->where('auditable_type', 'App\\Models\\RentalRequest')
    ->where('auditable_id', $tractor->id)
    ->first();

if (!$auditT) {
    DB::table('audit_logs')->insert([
        'user_id' => $renterId,
        'action' => 'CREATE',
        'auditable_type' => 'App\\Models\\RentalRequest',
        'auditable_id' => $tractor->id,
        'description' => 'Created rental request for Rico Handtractor',
        'created_at' => '2026-11-04 09:05:00',
        'updated_at' => '2026-11-04 09:05:00'
    ]);
    echo "✅ Created audit log for Rico Handtractor\n";
} else {
    DB::table('audit_logs')->where('id', $auditT->id)->update([
        'created_at' => '2026-11-04 09:05:00',
        'updated_at' => '2026-11-04 09:05:00'
    ]);
    echo "✅ Updated audit log for Rico Handtractor\n";
}

// Session for 11/04/2026
$sessionNov04 = DB::table('user_sessions')
    ->where('user_id', $renterId)
    ->whereDate('login_time', '2026-11-04')
    ->first();

if (!$sessionNov04) {
    DB::table('user_sessions')->insert([
        'user_id' => $renterId,
        'ip_address' => '127.0.0.1',
        'user_agent' => 'Mozilla/5.0',
        'login_time' => '2026-11-04 08:55:00',
        'logout_time' => '2026-11-04 09:30:00',
        'created_at' => '2026-11-04 08:55:00',
        'updated_at' => '2026-11-04 09:30:00'
    ]);
    echo "✅ Created user session for 11/04/2026\n\n";
} else {
    DB::table('user_sessions')->where('id', $sessionNov04->id)->update([
        'login_time' => '2026-11-04 08:55:00',
        'logout_time' => '2026-11-04 09:30:00'
    ]);
    echo "✅ Updated user session for 11/04/2026\n\n";
}

// ==================================================
// VERIFICATION
// ==================================================
echo "==================================================\n";
echo "VERIFICATION\n";
echo "==================================================\n\n";

$r1 = DB::table('rental_requests')->where('id', $harvester->id)->first();
$r2 = DB::table('rental_requests')->where('id', $tractor->id)->first();

echo "RENTAL 1 - Rico Harvester:\n";
echo "  Period: {$r1->start_date}\n";
echo "  Receipt: {$r1->created_at}\n";
echo "  Status: {$r1->status} | Payment: {$r1->payment_status}\n\n";

echo "RENTAL 2 - Rico Handtractor:\n";
echo "  Period: {$r2->start_date}\n";
echo "  Receipt: {$r2->created_at}\n";
echo "  Status: {$r2->status} | Payment: {$r2->payment_status}\n\n";

$auditCount = DB::table('audit_logs')
    ->where('user_id', $renterId)
    ->whereIn(DB::raw('DATE(created_at)'), ['2026-10-16', '2026-11-04'])
    ->count();

$sessionCount = DB::table('user_sessions')
    ->where('user_id', $renterId)
    ->whereIn(DB::raw('DATE(login_time)'), ['2026-10-16', '2026-11-04'])
    ->count();

echo "Audit Logs: {$auditCount}\n";
echo "User Sessions: {$sessionCount}\n\n";

echo "==================================================\n";
echo "✅ ALL UPDATES COMPLETE!\n";
echo "==================================================\n";
