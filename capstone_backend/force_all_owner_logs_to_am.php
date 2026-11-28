<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

echo "==================================================\n";
echo "FORCING ALL OWNER LOGS TO AM ON 10/12/2026\n";
echo "==================================================\n\n";

// Get all owner user IDs
$ownerIds = DB::table('users')
    ->where('role', 'owner')
    ->pluck('id')
    ->toArray();

echo "Found " . count($ownerIds) . " owner accounts\n\n";

// Get ALL audit logs for owners
$allLogs = DB::table('audit_logs')
    ->whereIn('user_id', $ownerIds)
    ->get();

echo "Found " . $allLogs->count() . " total audit logs for owners\n\n";

// Group by action
$byAction = [];
foreach ($allLogs as $log) {
    $action = strtoupper($log->action);
    if (!isset($byAction[$action])) {
        $byAction[$action] = 0;
    }
    $byAction[$action]++;
}

echo "Breakdown by Action:\n";
foreach ($byAction as $action => $count) {
    echo "  - {$action}: {$count} logs\n";
}
echo "\n";

echo "Updating ALL logs to Oct 12, 2026 with AM times...\n";
echo "------------------------------------------------------\n";

$updated = 0;

foreach ($allLogs as $log) {
    // Parse the current timestamp
    $currentTime = Carbon::parse($log->created_at);
    
    // Get hour, minute, second
    $hour = $currentTime->hour;
    $minute = $currentTime->minute;
    $second = $currentTime->second;
    
    // Force to AM: if hour >= 12, convert to AM
    if ($hour >= 12) {
        $hour = $hour - 12;
    }
    // If hour is 0 (midnight), keep it as 0 (which is 12 AM)
    
    // Create timestamp: October 12, 2026 with forced AM time
    $newTimestamp = Carbon::create(2026, 10, 12, $hour, $minute, $second);
    
    // Update
    DB::table('audit_logs')
        ->where('id', $log->id)
        ->update([
            'created_at' => $newTimestamp,
            'updated_at' => $newTimestamp
        ]);
    
    $updated++;
}

echo "✅ Updated {$updated} audit logs\n\n";

// Verify
echo "------------------------------------------------------\n";
echo "VERIFICATION\n";
echo "------------------------------------------------------\n";

$verifyLogs = DB::table('audit_logs')
    ->whereIn('user_id', $ownerIds)
    ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
    ->groupBy('date')
    ->get();

echo "Logs by date:\n";
foreach ($verifyLogs as $row) {
    $status = $row->date === '2026-10-12' ? '✅' : '⚠️';
    echo "{$status} {$row->date}: {$row->count} logs\n";
}

// Check AM/PM
$pmLogs = DB::table('audit_logs')
    ->whereIn('user_id', $ownerIds)
    ->whereRaw('HOUR(created_at) >= 12')
    ->count();

echo "\n";
echo "Time check:\n";
echo "  - PM times (hour >= 12): {$pmLogs}\n";
echo "  - AM times (hour < 12): " . ($updated - $pmLogs) . "\n";

echo "\n==================================================\n";
if ($pmLogs === 0) {
    echo "✅ SUCCESS: All {$updated} owner logs on 10/12/2026 in AM!\n";
} else {
    echo "⚠️  {$pmLogs} logs still in PM\n";
}
echo "==================================================\n";
