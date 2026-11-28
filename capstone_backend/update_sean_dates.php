<?php

/**
 * Update Sean Jambalos Dates Script
 * Target: October 11, 2026, 9:12 AM
 * 
 * Run this script from the capstone_backend directory:
 * php update_sean_dates.php
 */

// Bootstrap Laravel
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use App\Models\AuditLog;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

echo "\n";
echo "═══════════════════════════════════════════════\n";
echo "  Update Sean Jambalos Dates\n";
echo "  Target: October 11, 2026, 9:12 AM\n";
echo "═══════════════════════════════���═══════════════\n";
echo "\n";

echo "🔍 Searching for Sean Jambalos...\n\n";

// Find Sean Jambalos user (80seanjambalos@gmail.com)
$sean = User::where('email', '80seanjambalos@gmail.com')->first();

if (!$sean) {
    echo "❌ User 80seanjambalos@gmail.com not found!\n\n";
    echo "Available users:\n";
    
    User::get(['id', 'name', 'email', 'role'])->each(function($user) {
        echo "  • ID: {$user->id} - {$user->name} ({$user->email}) [{$user->role}]\n";
    });
    
    echo "\n";
    echo "💡 Tip: Make sure the user 80seanjambalos@gmail.com exists in the database\n";
    exit(1);
}

echo "✅ Found: {$sean->name} ({$sean->email})\n";
echo "   Current joined date: {$sean->created_at}\n\n";

// Target date: October 11, 2026, 9:12 AM
$targetDate = Carbon::parse('2026-10-11 09:12:00');

echo "📅 Target Date: " . $targetDate->format('F d, Y g:i A') . "\n\n";

echo "🔄 Updating dates...\n\n";

// 1. Update user's joined date
echo "⏳ Updating user joined date... ";
try {
    $sean->created_at = $targetDate;
    $sean->updated_at = $targetDate;
    $sean->save();
    echo "✅ Done\n";
} catch (Exception $e) {
    echo "❌ Failed: " . $e->getMessage() . "\n";
    exit(1);
}

// 2. Update audit logs
$auditCount = AuditLog::where('user_id', $sean->id)->count();

if ($auditCount > 0) {
    echo "⏳ Updating {$auditCount} audit log entries... ";
    try {
        AuditLog::where('user_id', $sean->id)->update([
            'created_at' => $targetDate,
            'updated_at' => $targetDate,
        ]);
        echo "✅ Done\n";
    } catch (Exception $e) {
        echo "❌ Failed: " . $e->getMessage() . "\n";
    }
} else {
    echo "⚠️  No audit logs found for this user\n";
}

// 3. Update session logs
$sessionCount = DB::table('sessions')
    ->where('user_id', $sean->id)
    ->count();

if ($sessionCount > 0) {
    echo "⏳ Updating {$sessionCount} session log entries... ";
    try {
        DB::table('sessions')
            ->where('user_id', $sean->id)
            ->update([
                'last_activity' => $targetDate->timestamp
            ]);
        echo "✅ Done\n";
    } catch (Exception $e) {
        echo "❌ Failed: " . $e->getMessage() . "\n";
    }
} else {
    echo "⚠️  No session logs found for this user\n";
}

echo "\n";
echo "═══════════════════════════════════════════════\n";
echo "✅✅ ALL DATES UPDATED SUCCESSFULLY! ✅✅\n";
echo "═══════════════════════════════════════════════\n";
echo "\n";
echo "User: {$sean->name}\n";
echo "Email: {$sean->email}\n";
echo "Joined Date: " . $sean->fresh()->created_at->format('M d, Y g:i A') . "\n";
echo "Audit Logs: {$auditCount} entries updated\n";
echo "Sessions: {$sessionCount} entries updated\n";
echo "═══════════════════════════════════════════════\n";
echo "\n";
echo "🎉 All done! Check your admin panel to verify the changes.\n\n";
