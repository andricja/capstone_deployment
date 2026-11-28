<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

echo "==================================================\n";
echo "FINAL VERIFICATION OF OWNER AUDIT LOGS\n";
echo "==================================================\n\n";

// Get all owner user IDs
$ownerIds = DB::table('users')
    ->where('role', 'owner')
    ->pluck('id')
    ->toArray();

// Get sample of logs
$sampleLogs = DB::table('audit_logs')
    ->join('users', 'audit_logs.user_id', '=', 'users.id')
    ->whereIn('audit_logs.user_id', $ownerIds)
    ->select(
        'users.name',
        'audit_logs.action',
        DB::raw('DATE(audit_logs.created_at) as date'),
        DB::raw('TIME(audit_logs.created_at) as time'),
        DB::raw('HOUR(audit_logs.created_at) as hour')
    )
    ->orderBy('users.name')
    ->orderBy('audit_logs.created_at')
    ->limit(20)
    ->get();

echo "Sample of first 20 logs:\n";
echo "------------------------------------------------------\n";
printf("%-25s %-10s %-12s %-10s %-6s\n", "Owner", "Action", "Date", "Time", "Period");
echo "------------------------------------------------------\n";

foreach ($sampleLogs as $log) {
    $period = $log->hour < 12 ? "AM ✅" : "PM ⚠️";
    printf("%-25s %-10s %-12s %-10s %-6s\n", 
        $log->name, 
        $log->action, 
        $log->date, 
        $log->time,
        $period
    );
}

echo "\n------------------------------------------------------\n";
echo "SUMMARY\n";
echo "------------------------------------------------------\n";

// Count all logs
$total = DB::table('audit_logs')
    ->whereIn('user_id', $ownerIds)
    ->count();

// Count by date
$oct12Count = DB::table('audit_logs')
    ->whereIn('user_id', $ownerIds)
    ->whereDate('created_at', '2026-10-12')
    ->count();

// Count PM times
$pmCount = DB::table('audit_logs')
    ->whereIn('user_id', $ownerIds)
    ->whereRaw('HOUR(created_at) >= 12')
    ->count();

$amCount = $total - $pmCount;

echo "Total owner logs: {$total}\n";
echo "Logs on Oct 12, 2026: {$oct12Count} " . ($oct12Count === $total ? "✅" : "⚠️") . "\n";
echo "Logs with AM times: {$amCount} " . ($amCount === $total ? "✅" : "⚠️") . "\n";
echo "Logs with PM times: {$pmCount} " . ($pmCount === 0 ? "✅" : "⚠️") . "\n";

echo "\n==================================================\n";
if ($oct12Count === $total && $pmCount === 0) {
    echo "✅ PERFECT! All {$total} owner logs are on 10/12/2026 in AM!\n";
} else {
    echo "⚠️  Some logs need attention\n";
}
echo "==================================================\n";
