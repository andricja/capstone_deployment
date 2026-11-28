<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

echo "==================================================\n";
echo "VERIFICATION: Owner CREATE Action Audit Logs\n";
echo "==================================================\n\n";

// Get all owner user IDs
$ownerIds = DB::table('users')
    ->where('role', 'owner')
    ->pluck('id')
    ->toArray();

// Get all CREATE action logs for owners
$createLogs = DB::table('audit_logs')
    ->where('action', 'CREATE')
    ->whereIn('user_id', $ownerIds)
    ->join('users', 'audit_logs.user_id', '=', 'users.id')
    ->select('audit_logs.*', 'users.name as user_name')
    ->orderBy('audit_logs.created_at')
    ->get();

echo "Total CREATE logs for owners: " . $createLogs->count() . "\n\n";

// Group by date
$byDate = [];
$amCount = 0;
$pmCount = 0;
$oct12Count = 0;

foreach ($createLogs as $log) {
    $date = Carbon::parse($log->created_at)->format('Y-m-d');
    $time = Carbon::parse($log->created_at);
    
    if (!isset($byDate[$date])) {
        $byDate[$date] = 0;
    }
    $byDate[$date]++;
    
    // Count AM/PM
    if ($time->hour < 12) {
        $amCount++;
    } else {
        $pmCount++;
    }
    
    // Count Oct 12, 2026
    if ($date === '2026-10-12') {
        $oct12Count++;
    }
}

echo "Breakdown by Date:\n";
echo "------------------------------------------------------\n";
foreach ($byDate as $date => $count) {
    $formatted = Carbon::parse($date)->format('M d, Y');
    $status = $date === '2026-10-12' ? '✅' : '⚠️';
    echo "{$status} {$formatted}: {$count} logs\n";
}

echo "\n";
echo "Time Analysis:\n";
echo "------------------------------------------------------\n";
echo "AM (00:00-11:59): {$amCount} logs\n";
echo "PM (12:00-23:59): {$pmCount} logs\n";

echo "\n";
echo "Target Compliance:\n";
echo "------------------------------------------------------\n";
echo "October 12, 2026: {$oct12Count} / " . $createLogs->count() . " logs\n";
echo "AM times: {$amCount} / " . $createLogs->count() . " logs\n";

echo "\n";
if ($oct12Count === $createLogs->count() && $amCount === $createLogs->count()) {
    echo "✅ SUCCESS: All CREATE logs are on 10/12/2026 with AM times!\n";
} else {
    echo "⚠️  Some logs still need updating:\n";
    if ($oct12Count < $createLogs->count()) {
        echo "   - " . ($createLogs->count() - $oct12Count) . " logs not on Oct 12, 2026\n";
    }
    if ($amCount < $createLogs->count()) {
        echo "   - " . ($createLogs->count() - $amCount) . " logs still in PM\n";
    }
}

echo "==================================================\n";
