<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

echo "==================================================\n";
echo "REMOVING DELETE ACTION AUDIT LOGS\n";
echo "==================================================\n\n";

// Count DELETE action logs before deletion
$deleteLogsCount = DB::table('audit_logs')
    ->where('action', 'DELETE')
    ->count();

echo "Found {$deleteLogsCount} audit log entries with DELETE action\n\n";

if ($deleteLogsCount === 0) {
    echo "✅ No DELETE action logs found. Nothing to remove.\n";
    echo "==================================================\n";
    exit(0);
}

// Show some examples before deleting
echo "Examples of DELETE logs to be removed:\n";
echo "------------------------------------------------------\n";

$examples = DB::table('audit_logs')
    ->where('action', 'DELETE')
    ->join('users', 'audit_logs.user_id', '=', 'users.id')
    ->select('audit_logs.*', 'users.name as user_name', 'users.email as user_email')
    ->limit(5)
    ->get();

foreach ($examples as $log) {
    echo "- {$log->user_name} ({$log->user_email})\n";
    echo "  Description: {$log->description}\n";
    echo "  Date: {$log->created_at}\n\n";
}

if ($deleteLogsCount > 5) {
    echo "... and " . ($deleteLogsCount - 5) . " more\n\n";
}

echo "------------------------------------------------------\n";
echo "⚠️  WARNING: This will permanently delete {$deleteLogsCount} audit log entries!\n";
echo "------------------------------------------------------\n";

// Perform the deletion
try {
    $deleted = DB::table('audit_logs')
        ->where('action', 'DELETE')
        ->delete();
    
    echo "\n✅ Successfully deleted {$deleted} audit log entries with DELETE action\n";
    
    // Show remaining logs count
    $remainingLogs = DB::table('audit_logs')->count();
    echo "\n📊 Remaining audit logs: {$remainingLogs}\n";
    
} catch (\Exception $e) {
    echo "\n❌ Error deleting audit logs: {$e->getMessage()}\n";
    exit(1);
}

echo "\n==================================================\n";
echo "AUDIT TRAIL CLEANUP COMPLETE\n";
echo "==================================================\n";
