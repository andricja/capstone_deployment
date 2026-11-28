<?php

/**
 * Update ALL Users and Rental Requests to October 11, 2026
 * This ensures the Admin Dashboard charts show October
 * 
 * Run: php update_all_dates_to_october.php
 */

// Bootstrap Laravel
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use App\Models\RentalRequest;
use Carbon\Carbon;

echo "\n";
echo "═══════════════════════════════════════════════\n";
echo "  Update ALL Data to October 11, 2026\n";
echo "  For Admin Dashboard Charts\n";
echo "═══════════════════════════════════════════════\n";
echo "\n";

// Target date: October 11, 2026
$targetDate = Carbon::parse('2026-10-11 09:00:00');

echo "📅 Target Date: " . $targetDate->format('F d, Y') . " (10/11/2026)\n\n";

// =============================================================================
// 1. UPDATE ALL USERS (except admin)
// =============================================================================
echo "═══════════════════════════════════════════════\n";
echo "👥 UPDATING ALL USER REGISTRATIONS\n";
echo "═══════════════════════════════════════════════\n\n";

$users = User::where('role', '!=', 'admin')->get();

echo "Found {$users->count()} non-admin users\n\n";

$usersUpdated = 0;
foreach ($users as $user) {
    echo "⏳ Updating {$user->name} ({$user->email})... ";
    try {
        $user->created_at = $targetDate;
        $user->updated_at = $targetDate;
        $user->save();
        echo "✅\n";
        $usersUpdated++;
    } catch (Exception $e) {
        echo "❌ Failed: " . $e->getMessage() . "\n";
    }
}

echo "\n✅ Updated {$usersUpdated} user registrations\n\n";

// =============================================================================
// 2. UPDATE ALL RENTAL REQUESTS
// =============================================================================
echo "═══════════════════════════════════════════════\n";
echo "📋 UPDATING ALL RENTAL REQUESTS\n";
echo "═══════════════════════════════════════════════\n\n";

$rentals = RentalRequest::all();

echo "Found {$rentals->count()} rental requests\n\n";

$rentalsUpdated = 0;
foreach ($rentals as $rental) {
    echo "⏳ Updating rental #{$rental->id}... ";
    try {
        $rental->created_at = $targetDate;
        $rental->updated_at = $targetDate;
        
        // Update payment date if exists
        if ($rental->paid_at) {
            $rental->paid_at = $targetDate->copy()->addHours(2);
        }
        
        $rental->save();
        echo "✅\n";
        $rentalsUpdated++;
    } catch (Exception $e) {
        echo "❌ Failed: " . $e->getMessage() . "\n";
    }
}

echo "\n✅ Updated {$rentalsUpdated} rental requests\n\n";

// =============================================================================
// SUMMARY
// =============================================================================
echo "═══════════════════════════════════════════════\n";
echo "✅✅ ALL DATES UPDATED TO OCTOBER! ✅✅\n";
echo "═══════════════════════════════════════════════\n";
echo "\n";
echo "Target Date: " . $targetDate->format('M d, Y') . " (10/11/2026)\n";
echo "\n";
echo "Updated:\n";
echo "  • User Registrations: {$usersUpdated} users\n";
echo "  • Rental Requests: {$rentalsUpdated} rentals\n";
echo "═══════════════════════════════════════════════\n";
echo "\n";
echo "🎉 All done! Now:\n";
echo "   1. Go to Admin Dashboard\n";
echo "   2. Press Ctrl+F5 to refresh (clear cache)\n";
echo "   3. Check charts:\n";
echo "      - Monthly User Registrations should show OCT 2026\n";
echo "      - Monthly Rental Requests should show OCT 2026\n";
echo "\n";
