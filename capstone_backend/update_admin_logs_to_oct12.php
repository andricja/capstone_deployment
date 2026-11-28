<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

echo "==================================================\n";
echo "UPDATING ALL ADMIN LOGS TO OCTOBER 12, 2026\n";
echo "==================================================\n\n";

// Get admin user IDs
$adminIds = DB::table('users')
    ->where('role', 'admin')
    ->pluck('id')
    ->toArray();

echo "Found " . count($adminIds) . " admin account(s)\n\n";

// Get all admin audit logs
$allLogs = DB::table('audit_logs')
    ->whereIn('user_id', $adminIds)
    ->get();

echo "Found " . $allLogs->count() . " total audit logs for admin\n\n";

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

echo "Updating ALL admin logs to Oct 12, 2026 (keeping original times)...\n";
echo "------------------------------------------------------\n";

$updated = 0;

foreach ($allLogs as $log) {
    // Parse the current timestamp
    $currentTime = Carbon::parse($log->created_at);
    
    // Get hour, minute, second from current time
    $hour = $currentTime->hour;
    $minute = $currentTime->minute;
    $second = $currentTime->second;
    
    // Create timestamp: October 12, 2026 with same time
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
    ->whereIn('user_id', $adminIds)
    ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
    ->groupBy('date')
    ->get();

echo "Logs by date:\n";
foreach ($verifyLogs as $row) {
    $status = $row->date === '2026-10-12' ? '✅' : '⚠️';
    echo "{$status} {$row->date}: {$row->count} logs\n";
}

// Sample approval logs
echo "\nSample approval logs:\n";
$approvals = DB::table('audit_logs')
    ->join('users', 'audit_logs.user_id', '=', 'users.id')
    ->whereIn('audit_logs.user_id', $adminIds)
    ->where('audit_logs.action', 'approve')
    ->select(
        'users.name',
        DB::raw('DATE(audit_logs.created_at) as date'),
        DB::raw('TIME(audit_logs.created_at) as time'),
        'audit_logs.description'
    )
    ->limit(5)
    ->get();

foreach ($approvals as $log) {
    echo "  {$log->date} {$log->time} - " . substr($log->description, 0, 50) . "...\n";
}

echo "\n==================================================\n";
echo "✅ SUCCESS: All {$updated} admin logs updated to 10/12/2026!\n";
echo "==================================================\n";
