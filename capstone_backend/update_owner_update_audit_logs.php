<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

echo "==================================================\n";
echo "UPDATING OWNER UPDATE ACTION AUDIT LOGS\n";
echo "==================================================\n\n";

// Get all owner user IDs
$ownerIds = DB::table('users')
    ->where('role', 'owner')
    ->pluck('id')
    ->toArray();

echo "Found " . count($ownerIds) . " owner accounts\n\n";

// Get all UPDATE action logs for owners
$updateLogs = DB::table('audit_logs')
    ->where('action', 'UPDATE')
    ->whereIn('user_id', $ownerIds)
    ->get();

echo "Found " . $updateLogs->count() . " UPDATE action logs for owners\n\n";

if ($updateLogs->count() === 0) {
    echo "✅ No UPDATE logs to update\n";
    echo "==================================================\n";
    exit(0);
}

echo "Updating logs...\n";
echo "------------------------------------------------------\n";

$updated = 0;

foreach ($updateLogs as $log) {
    // Parse the current timestamp
    $currentTime = Carbon::parse($log->created_at);
    
    // Get the hour and minute (keep same time, just change date)
    $hour = $currentTime->hour;
    $minute = $currentTime->minute;
    $second = $currentTime->second;
    
    // Create new timestamp: October 12, 2026 with same time
    $newTimestamp = Carbon::create(2026, 10, 12, $hour, $minute, $second);
    
    // Update the audit log
    DB::table('audit_logs')
        ->where('id', $log->id)
        ->update([
            'created_at' => $newTimestamp,
            'updated_at' => $newTimestamp
        ]);
    
    $updated++;
    
    // Get user name
    $user = DB::table('users')->where('id', $log->user_id)->first();
    $oldTime = $currentTime->format('M d, Y h:i:s A');
    $newTime = $newTimestamp->format('M d, Y h:i:s A');
    
    echo "✅ {$user->name}\n";
    echo "   Description: " . substr($log->description, 0, 50) . "...\n";
    echo "   Old: {$oldTime}\n";
    echo "   New: {$newTime}\n\n";
}

echo "------------------------------------------------------\n";
echo "✅ Successfully updated {$updated} UPDATE action audit logs\n";
echo "📅 All dates set to: October 12, 2026\n";
echo "🕐 Times kept as-is from original\n";
echo "==================================================\n";
