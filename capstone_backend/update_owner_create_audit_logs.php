<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

echo "==================================================\n";
echo "UPDATING OWNER CREATE ACTION AUDIT LOGS\n";
echo "==================================================\n\n";

// Get all owner user IDs
$ownerIds = DB::table('users')
    ->where('role', 'owner')
    ->pluck('id')
    ->toArray();

echo "Found " . count($ownerIds) . " owner accounts\n\n";

// Get all CREATE action logs for owners
$createLogs = DB::table('audit_logs')
    ->where('action', 'CREATE')
    ->whereIn('user_id', $ownerIds)
    ->get();

echo "Found " . $createLogs->count() . " CREATE action logs for owners\n\n";

if ($createLogs->count() === 0) {
    echo "✅ No CREATE logs to update\n";
    echo "==================================================\n";
    exit(0);
}

echo "Updating logs...\n";
echo "------------------------------------------------------\n";

$updated = 0;

foreach ($createLogs as $log) {
    // Parse the current timestamp
    $currentTime = Carbon::parse($log->created_at);
    
    // Get the hour and minute
    $hour = $currentTime->hour;
    $minute = $currentTime->minute;
    $second = $currentTime->second;
    
    // If hour is PM (13-23), convert to AM (1-11)
    // If hour is 12 (noon), convert to 0 (midnight)
    if ($hour >= 12) {
        if ($hour == 12) {
            $hour = 0; // 12 PM becomes 12 AM (midnight)
        } else {
            $hour = $hour - 12; // PM hours become AM
        }
    }
    
    // Create new timestamp: October 12, 2026 with AM time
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
    echo "   Description: {$log->description}\n";
    echo "   Old: {$oldTime}\n";
    echo "   New: {$newTime}\n\n";
}

echo "------------------------------------------------------\n";
echo "✅ Successfully updated {$updated} CREATE action audit logs\n";
echo "📅 All dates set to: October 12, 2026\n";
echo "🕐 All times converted to AM\n";
echo "==================================================\n";
