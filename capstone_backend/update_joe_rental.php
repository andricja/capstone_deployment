<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

echo "==================================================\n";
echo "UPDATE JOE RENOCZON RENTAL DATES\n";
echo "==================================================\n\n";

// Find Joe Renoczon's rental for palos Handtractor
$renterId = 27; // Joe Renoczon
$equipmentId = 91; // palos Handtractor

echo "Finding rental...\n";

$rental = DB::table('rental_requests as rr')
    ->join('equipment as eq', 'rr.equipment_id', '=', 'eq.id')
    ->where('rr.renter_id', $renterId)
    ->where('eq.id', $equipmentId)
    ->select('rr.id', 'rr.start_date', 'rr.end_date', 'rr.created_at', 'eq.name')
    ->first();

if (!$rental) {
    echo "❌ Rental not found!\n";
    exit;
}

$rentalId = $rental->id;

echo "Target Rental:\n";
echo "  Rental ID: #{$rentalId}\n";
echo "  Renter: Joe Renoczon (ID: {$renterId})\n";
echo "  Equipment: {$rental->name} (ID: {$equipmentId})\n";
echo "  Current Start Date: {$rental->start_date}\n";
echo "  Current Created At: {$rental->created_at}\n\n";

// New dates
$rentalDate = '2026-10-27';
$receiptDate = '2026-10-25 09:00:00';

echo "New Dates:\n";
echo "  Rental Period: {$rentalDate}\n";
echo "  Receipt Date (created_at, paid_at): {$receiptDate}\n";
echo "  Audit Trail & Sessions: 2026-10-25\n\n";

echo str_repeat("=", 80) . "\n\n";

// Step 1: Update rental_requests table
echo "STEP 1: Updating rental_requests table...\n";

$updated = DB::table('rental_requests')
    ->where('id', $rentalId)
    ->update([
        'start_date' => $rentalDate,
        'end_date' => $rentalDate, // Same day rental
        'created_at' => $receiptDate,
        'paid_at' => $receiptDate,
        'updated_at' => $receiptDate,
    ]);

if ($updated) {
    echo "✅ Updated rental_requests (Rental ID: {$rentalId})\n";
    echo "   - Rental period: {$rentalDate}\n";
    echo "   - Receipt date: {$receiptDate}\n\n";
} else {
    echo "⚠️ Rental already has correct dates\n\n";
}

// Step 2: Update or create audit log entry for the rental
echo "STEP 2: Updating/Creating rental audit log entry...\n";

$existingRentalLog = DB::table('audit_logs')
    ->where('user_id', $renterId)
    ->where('action', 'CREATE')
    ->where('table_name', 'rental_requests')
    ->where('record_id', $rentalId)
    ->first();

if (!$existingRentalLog) {
    DB::table('audit_logs')->insert([
        'user_id' => $renterId,
        'action' => 'CREATE',
        'table_name' => 'rental_requests',
        'record_id' => $rentalId,
        'description' => "Created rental request for palos Handtractor (equipment_id: {$equipmentId})",
        'created_at' => '2026-10-25 09:05:00',
        'updated_at' => '2026-10-25 09:05:00',
    ]);
    echo "✅ Created rental CREATE audit log entry\n\n";
} else {
    DB::table('audit_logs')
        ->where('id', $existingRentalLog->id)
        ->update([
            'created_at' => '2026-10-25 09:05:00',
            'updated_at' => '2026-10-25 09:05:00',
        ]);
    echo "✅ Updated existing rental audit log entry\n\n";
}

// Step 3: Update user_sessions for the renter
echo "STEP 3: Updating/Creating user session...\n";

$existingSession = DB::table('user_sessions')
    ->where('user_id', $renterId)
    ->whereDate('login_time', '2026-10-25')
    ->first();

if (!$existingSession) {
    DB::table('user_sessions')->insert([
        'user_id' => $renterId,
        'ip_address' => '127.0.0.1',
        'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)',
        'login_time' => '2026-10-25 08:55:00',
        'logout_time' => '2026-10-25 09:30:00',
        'created_at' => '2026-10-25 08:55:00',
        'updated_at' => '2026-10-25 09:30:00',
    ]);
    echo "✅ Created user session for 10/25/2026\n\n";
} else {
    DB::table('user_sessions')
        ->where('id', $existingSession->id)
        ->update([
            'login_time' => '2026-10-25 08:55:00',
            'logout_time' => '2026-10-25 09:30:00',
            'created_at' => '2026-10-25 08:55:00',
            'updated_at' => '2026-10-25 09:30:00',
        ]);
    echo "✅ Updated existing user session for 10/25/2026\n\n";
}

echo str_repeat("=", 80) . "\n";
echo "VERIFICATION\n";
echo str_repeat("=", 80) . "\n\n";

// Verify the changes
$rental = DB::table('rental_requests')
    ->where('id', $rentalId)
    ->first();

echo "Updated Rental Details:\n";
echo "  Rental ID: #{$rental->id}\n";
echo "  Start Date: {$rental->start_date}\n";
echo "  End Date: {$rental->end_date}\n";
echo "  Created At (Receipt Date): {$rental->created_at}\n";
echo "  Paid At: " . ($rental->paid_at ?? 'NULL') . "\n";
echo "  Status: {$rental->status}\n";
echo "  Payment Status: {$rental->payment_status}\n\n";

// Count related logs
$auditCount = DB::table('audit_logs')
    ->where('user_id', $renterId)
    ->whereDate('created_at', '2026-10-25')
    ->count();

$sessionCount = DB::table('user_sessions')
    ->where('user_id', $renterId)
    ->whereDate('login_time', '2026-10-25')
    ->count();

echo "Related Logs:\n";
echo "  Audit Logs on 10/25/2026: {$auditCount}\n";
echo "  User Sessions on 10/25/2026: {$sessionCount}\n\n";

echo str_repeat("=", 80) . "\n";
echo "✅ UPDATE COMPLETE!\n";
echo str_repeat("=", 80) . "\n";

echo "\nSummary:\n";
echo "• Rental Period: October 27, 2026\n";
echo "• Receipt Date: October 25, 2026 at 9:00 AM\n";
echo "• All audit trails and user sessions dated: October 25, 2026\n";
echo "• Renter: Joe Renoczon\n";
echo "• Equipment: palos Handtractor from John Rey Poyaoan\n";
echo "• Total Cost: ₱2,250.00\n";
echo str_repeat("=", 80) . "\n";
