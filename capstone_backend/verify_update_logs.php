<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

echo "==================================================\n";
echo "VERIFICATION: Owner UPDATE Action Audit Logs\n";
echo "==================================================\n\n";

// Get owner IDs
$ownerIds = DB::table('users')->where('role', 'owner')->pluck('id');

// Count UPDATE logs
$updateLogs = DB::table('audit_logs')
    ->where('action', 'UPDATE')
    ->whereIn('user_id', $ownerIds)
    ->get();

echo "Total UPDATE logs: " . $updateLogs->count() . "\n\n";

// Group by date
$byDate = [];
foreach ($updateLogs as $log) {
    $date = date('Y-m-d', strtotime($log->created_at));
    if (!isset($byDate[$date])) {
        $byDate[$date] = 0;
    }
    $byDate[$date]++;
}

echo "By Date:\n";
foreach ($byDate as $date => $count) {
    $status = $date === '2026-10-12' ? '✅' : '⚠️';
    echo "{$status} {$date}: {$count} logs\n";
}

$oct12Count = $byDate['2026-10-12'] ?? 0;
echo "\n";
if ($oct12Count === $updateLogs->count()) {
    echo "✅ SUCCESS: All {$updateLogs->count()} UPDATE logs are on 10/12/2026\n";
} else {
    echo "⚠️  Only {$oct12Count} / {$updateLogs->count()} logs on 10/12/2026\n";
}

echo "==================================================\n";
