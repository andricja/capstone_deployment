<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

echo "==================================================\n";
echo "UPDATE BEATREZ PEREZ RENTAL DATES\n";
echo "==================================================\n\n";

// Rental ID #7 - Beatrez Perez renting John Harvester 1
$rentalId = 7;
$renterId = 36; // Beatrez Perez
$equipmentId = 81; // John Harvester 1

echo "Target Rental:\n";
echo "  Rental ID: #{$rentalId}\n";
echo "  Renter: Beatrez Perez (ID: {$renterId})\n";
echo "  Equipment: John Harvester 1 (ID: {$equipmentId})\n\n";

// New dates
$rentalDate = '2026-10-17';
$receiptDate = '2026-10-15 09:00:00';

echo "New Dates:\n";
echo "  Rental Period: {$rentalDate}\n";
echo "  Receipt Date (created_at, paid_at): {$receiptDate}\n";
echo "  Audit Trail & Session Logs: 2026-10-15\n\n";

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
    echo "   - start_date: {$rentalDate}\n";
    echo "   - end_date: {$rentalDate}\n";
    echo "   - created_at: {$receiptDate}\n";
    echo "   - paid_at: {$receiptDate}\n";
    echo "   - updated_at: {$receiptDate}\n\n";
} else {
    echo "⚠️ No rental found with ID {$rentalId}\n\n";
}

// Step 2: Update audit_logs related to this rental
echo "STEP 2: Updating audit_logs for this rental...\n";

// Find audit logs related to this rental by looking for logs on the rental date
// that involve the renter or contain rental request information
$auditLogs = DB::table('audit_logs')
    ->where('user_id', $renterId)
    ->where(function($query) use ($rentalId, $equipmentId) {
        $query->where('description', 'like', '%rental%')
              ->orWhere('description', 'like', '%equipment%')
              ->orWhere('description', 'like', "%#{$rentalId}%")
              ->orWhere('description', 'like', "%equipment_id: {$equipmentId}%");
    })
    ->whereDate('created_at', '>=', '2026-11-20') // Recent logs
    ->get();

if ($auditLogs->count() > 0) {
    foreach ($auditLogs as $log) {
        DB::table('audit_logs')
            ->where('id', $log->id)
            ->update([
                'created_at' => '2026-10-15 09:00:00',
                'updated_at' => '2026-10-15 09:00:00',
            ]);
        echo "✅ Updated audit_log ID: {$log->id} - {$log->action}\n";
    }
    echo "\n";
} else {
    echo "ℹ️ No specific audit logs found for this rental\n\n";
}

// Step 3: Update user_sessions for the renter on the rental date
echo "STEP 3: Updating user_sessions for Beatrez Perez...\n";

$sessionLogs = DB::table('user_sessions')
    ->where('user_id', $renterId)
    ->whereDate('login_time', '>=', '2026-11-20') // Recent sessions
    ->get();

if ($sessionLogs->count() > 0) {
    foreach ($sessionLogs as $log) {
        DB::table('user_sessions')
            ->where('id', $log->id)
            ->update([
                'login_time' => '2026-10-15 09:00:00',
                'logout_time' => '2026-10-15 09:30:00',
                'created_at' => '2026-10-15 09:00:00',
                'updated_at' => '2026-10-15 09:00:00',
            ]);
        echo "✅ Updated user_session ID: {$log->id}\n";
    }
    echo "\n";
} else {
    echo "ℹ️ No recent user sessions found for Beatrez Perez\n\n";
}

// Step 4: Create audit log entry for the rental if it doesn't exist
echo "STEP 4: Creating rental audit log entry...\n";

$existingRentalLog = DB::table('audit_logs')
    ->where('user_id', $renterId)
    ->where('action', 'CREATE')
    ->where('table_name', 'rental_requests')
    ->where('description', 'like', "%equipment_id: {$equipmentId}%")
    ->first();

if (!$existingRentalLog) {
    DB::table('audit_logs')->insert([
        'user_id' => $renterId,
        'action' => 'CREATE',
        'table_name' => 'rental_requests',
        'record_id' => $rentalId,
        'description' => "Created rental request for John Harvester 1 (equipment_id: {$equipmentId})",
        'created_at' => '2026-10-15 09:00:00',
        'updated_at' => '2026-10-15 09:00:00',
    ]);
    echo "✅ Created rental CREATE audit log entry\n\n";
} else {
    // Update existing log
    DB::table('audit_logs')
        ->where('id', $existingRentalLog->id)
        ->update([
            'created_at' => '2026-10-15 09:00:00',
            'updated_at' => '2026-10-15 09:00:00',
        ]);
    echo "✅ Updated existing rental audit log entry\n\n";
}

// Step 5: Create session log entries for the rental activity
echo "STEP 5: Creating session log entries...\n";

// Check if login exists
$loginLog = DB::table('session_logs')
    ->where('user_id', $renterId)
    ->where('action', 'login')
    ->whereDate('created_at', '2026-10-15')
    ->first();

if (!$loginLog) {
    DB::table('session_logs')->insert([
        'user_id' => $renterId,
        'action' => 'login',
        'ip_address' => '127.0.0.1',
        'user_agent' => 'Mozilla/5.0',
        'created_at' => '2026-10-15 08:55:00',
        'updated_at' => '2026-10-15 08:55:00',
    ]);
    echo "✅ Created login session log\n";
}

// Check if logout exists
$logoutLog = DB::table('session_logs')
    ->where('user_id', $renterId)
    ->where('action', 'logout')
    ->whereDate('created_at', '2026-10-15')
    ->first();

if (!$logoutLog) {
    DB::table('session_logs')->insert([
        'user_id' => $renterId,
        'action' => 'logout',
        'ip_address' => '127.0.0.1',
        'user_agent' => 'Mozilla/5.0',
        'created_at' => '2026-10-15 09:30:00',
        'updated_at' => '2026-10-15 09:30:00',
    ]);
    echo "✅ Created logout session log\n";
}

echo "\n" . str_repeat("=", 80) . "\n";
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
echo "  Created At: {$rental->created_at}\n";
echo "  Paid At: {$rental->paid_at}\n";
echo "  Status: {$rental->status}\n";
echo "  Payment Status: {$rental->payment_status}\n\n";

// Count related logs
$auditCount = DB::table('audit_logs')
    ->where('user_id', $renterId)
    ->whereDate('created_at', '2026-10-15')
    ->count();

$sessionCount = DB::table('user_sessions')
    ->where('user_id', $renterId)
    ->whereDate('login_time', '2026-10-15')
    ->count();

echo "Related Logs:\n";
echo "  Audit Logs on 10/15/2026: {$auditCount}\n";
echo "  Session Logs on 10/15/2026: {$sessionCount}\n\n";

echo str_repeat("=", 80) . "\n";
echo "✅ UPDATE COMPLETE!\n";
echo str_repeat("=", 80) . "\n";

echo "\nSummary:\n";
echo "• Rental Period: October 17, 2026\n";
echo "• Receipt Date: October 15, 2026 at 9:00 AM\n";
echo "• All audit trails and session logs dated: October 15, 2026\n";
echo "• Renter: Beatrez Perez\n";
echo "• Equipment: John Harvester 1 from John Ver\n";
echo "• Total Cost: ₱6,000.00\n";
echo str_repeat("=", 80) . "\n";
