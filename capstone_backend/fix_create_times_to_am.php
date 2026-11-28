<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

echo "==================================================\n";
echo "FORCING ALL OWNER CREATE LOGS TO AM TIMES\n";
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
    ->get();

echo "Found " . $createLogs->count() . " CREATE action logs\n\n";

$updated = 0;

foreach ($createLogs as $log) {
    $currentTime = Carbon::parse($log->created_at);
    
    // Get hour, minute, second
    $hour = $currentTime->hour;
    $minute = $currentTime->minute;
    $second = $currentTime->second;
    
    // Force to AM: if hour >= 12, subtract 12
    // This ensures all times are 00:00-11:59 (AM range)
    if ($hour >= 12) {
        $hour = $hour - 12;
    }
    
    // Create timestamp: October 12, 2026 with forced AM time
    $newTimestamp = Carbon::create(2026, 10, 12, $hour, $minute, $second);
    
    // Update
    DB::table('audit_logs')
        ->where('id', $log->id)
        ->update([
            'created_at' => $newTimestamp,
            'updated_at' => $newTimestamp
        ]);
    
    $user = DB::table('users')->where('id', $log->user_id)->first();
    
    echo "✅ {$user->name}: {$currentTime->format('h:i:s A')} → {$newTimestamp->format('h:i:s A')}\n";
    
    $updated++;
}

echo "\n==================================================\n";
echo "✅ Updated {$updated} logs to AM times\n";
echo "📅 All on October 12, 2026\n";
echo "🕐 All times now 12:00 AM - 11:59 AM\n";
echo "==================================================\n";
