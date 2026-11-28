<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

echo "==================================================\n";
echo "AUDIT LOGS VERIFICATION\n";
echo "==================================================\n\n";

// Count DELETE action logs
$deleteLogsCount = DB::table('audit_logs')
    ->where('action', 'DELETE')
    ->count();

// Count all logs
$totalLogs = DB::table('audit_logs')->count();

// Count by action type
$actionCounts = DB::table('audit_logs')
    ->select('action', DB::raw('count(*) as count'))
    ->groupBy('action')
    ->get();

echo "Total Audit Logs: {$totalLogs}\n";
echo "DELETE Action Logs: {$deleteLogsCount}\n\n";

echo "Breakdown by Action:\n";
echo "------------------------------------------------------\n";
foreach ($actionCounts as $action) {
    $status = $action->action === 'DELETE' ? '⚠️' : '✅';
    echo "{$status} {$action->action}: {$action->count}\n";
}

echo "------------------------------------------------------\n\n";

if ($deleteLogsCount === 0) {
    echo "✅ SUCCESS: All DELETE action logs have been removed!\n";
} else {
    echo "⚠️  WARNING: {$deleteLogsCount} DELETE action logs still exist\n";
}

echo "==================================================\n";
