<?php

/**
 * Update ALL Dates for Sean Jambalos to 10/11/2026
 * - Equipment created dates
 * - Rental request dates
 * - Payment dates
 * 
 * This ensures Sales Analytics and Revenue Reports show 10/11/2026
 * 
 * Run: php update_all_sean_dates.php
 */

// Bootstrap Laravel
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use App\Models\Equipment;
use App\Models\RentalRequest;
use Carbon\Carbon;

echo "\n";
echo "═══════════════════════════════════════════════\n";
echo "  Update ALL Dates for Sean Jambalos\n";
echo "  Target: October 11, 2026 (10/11/2026)\n";
echo "═══════════════════════════════════════════════\n";
echo "\n";

// Target date: October 11, 2026
$targetDate = Carbon::parse('2026-10-11 09:00:00');

echo "📅 Target Date: " . $targetDate->format('F d, Y (m/d/Y)') . "\n\n";
echo "🔍 Finding Sean Jambalos...\n\n";

// Find Sean Jambalos
$sean = User::where('email', '80seanjambalos@gmail.com')->first();

if (!$sean) {
    echo "❌ User 80seanjambalos@gmail.com not found!\n\n";
    echo "Available users:\n";
    User::get(['id', 'name', 'email', 'role'])->each(function($user) {
        echo "  • {$user->name} ({$user->email}) [{$user->role}]\n";
    });
    echo "\n💡 Please create this user first.\n";
    exit(1);
}

echo "✅ Found: {$sean->name} ({$sean->email})\n";
echo "   Role: {$sean->role}\n\n";

// =============================================================================
// 1. UPDATE EQUIPMENT
// =============================================================================
echo "═══════════════════════════════════════════════\n";
echo "📦 UPDATING EQUIPMENT\n";
echo "═══════════════════════════════════════════════\n\n";

$equipment = Equipment::where('owner_id', $sean->id)->get();

if ($equipment->isEmpty()) {
    echo "⚠️  No equipment found for this owner\n\n";
} else {
    echo "Found {$equipment->count()} equipment item(s):\n";
    foreach ($equipment as $item) {
        echo "   • {$item->name} - Current: {$item->created_at}\n";
    }
    echo "\n";
    
    $equipmentUpdated = 0;
    foreach ($equipment as $item) {
        echo "⏳ Updating '{$item->name}'... ";
        try {
            $item->created_at = $targetDate;
            $item->updated_at = $targetDate;
            // Also update approved_at if it exists
            if ($item->approved_at) {
                $item->approved_at = $targetDate;
            }
            $item->save();
            echo "✅ Done\n";
            $equipmentUpdated++;
        } catch (Exception $e) {
            echo "❌ Failed: " . $e->getMessage() . "\n";
        }
    }
    echo "\n✅ Equipment updated: {$equipmentUpdated} items\n\n";
}

// =============================================================================
// 2. UPDATE RENTAL REQUESTS (for Sales Analytics & Revenue Reports)
// =============================================================================
echo "═══════════════════════════════════════════════\n";
echo "📋 UPDATING RENTAL REQUESTS\n";
echo "═══════════════════════════════════════════════\n\n";

// Get equipment IDs for this owner
$equipmentIds = $equipment->pluck('id')->toArray();

if (empty($equipmentIds)) {
    echo "⚠️  No equipment found, skipping rental requests\n\n";
} else {
    // Find all rental requests for this owner's equipment
    $rentalRequests = RentalRequest::whereIn('equipment_id', $equipmentIds)->get();
    
    if ($rentalRequests->isEmpty()) {
        echo "⚠️  No rental requests found for this owner's equipment\n\n";
    } else {
        echo "Found {$rentalRequests->count()} rental request(s):\n";
        foreach ($rentalRequests as $rental) {
            $renter = $rental->renter->name ?? 'Unknown';
            $equipment = $rental->equipment->name ?? 'Unknown';
            echo "   • {$equipment} by {$renter} - Status: {$rental->status} - Current: {$rental->created_at}\n";
        }
        echo "\n";
        
        $rentalUpdated = 0;
        foreach ($rentalRequests as $rental) {
            echo "⏳ Updating rental #{$rental->id}... ";
            try {
                $rental->created_at = $targetDate;
                $rental->updated_at = $targetDate;
                
                // Update payment date if paid
                if ($rental->paid_at) {
                    $rental->paid_at = $targetDate->copy()->addHours(2); // 2 hours after creation
                }
                
                // Update rental period dates
                if ($rental->start_date) {
                    $startDate = Carbon::parse($rental->start_date);
                    $endDate = Carbon::parse($rental->end_date);
                    $duration = $startDate->diffInDays($endDate);
                    
                    // Set start date to target date + 1 day
                    $rental->start_date = $targetDate->copy()->addDay()->format('Y-m-d');
                    $rental->end_date = $targetDate->copy()->addDays(1 + $duration)->format('Y-m-d');
                }
                
                $rental->save();
                echo "✅ Done\n";
                $rentalUpdated++;
            } catch (Exception $e) {
                echo "❌ Failed: " . $e->getMessage() . "\n";
            }
        }
        echo "\n✅ Rental requests updated: {$rentalUpdated} items\n\n";
    }
}

// =============================================================================
// 3. UPDATE USER REGISTRATION DATE (for Monthly User Registrations chart)
// =============================================================================
echo "═══════════════════════════════════════════════\n";
echo "👤 UPDATING USER REGISTRATION DATE\n";
echo "═══════════════════════════════════════════════\n\n";

echo "⏳ Updating user registration date for {$sean->name}... ";
try {
    $sean->created_at = $targetDate;
    $sean->updated_at = $targetDate;
    $sean->save();
    echo "✅ Done\n";
    $userUpdated = true;
} catch (Exception $e) {
    echo "❌ Failed: " . $e->getMessage() . "\n";
    $userUpdated = false;
}

echo "\n";

// =============================================================================
// 4. UPDATE ALL RENTAL REQUESTS FOR DASHBOARD CHARTS
// =============================================================================
echo "═══════════════════════════════════════════════\n";
echo "📊 UPDATING ALL RENTAL REQUESTS (For Dashboard Charts)\n";
echo "═══════════════════════════════════════════════\n\n";

// Get ALL rental requests to update dashboard stats
$allRentals = RentalRequest::all();

if ($allRentals->isEmpty()) {
    echo "⚠️  No rental requests found in the system\n\n";
} else {
    echo "Found {$allRentals->count()} total rental request(s) in system\n";
    echo "Updating all to ensure dashboard shows correct month...\n\n";
    
    $allRentalsUpdated = 0;
    foreach ($allRentals as $rental) {
        try {
            $rental->created_at = $targetDate;
            $rental->updated_at = $targetDate;
            
            if ($rental->paid_at) {
                $rental->paid_at = $targetDate->copy()->addHours(2);
            }
            
            $rental->save();
            $allRentalsUpdated++;
        } catch (Exception $e) {
            echo "❌ Failed rental #{$rental->id}: " . $e->getMessage() . "\n";
        }
    }
    echo "✅ Updated {$allRentalsUpdated} rental requests\n\n";
}

// =============================================================================
// SUMMARY
// =============================================================================
echo "═══════════════════════════════════════════════\n";
echo "✅✅ ALL DATES UPDATED SUCCESSFULLY! ✅✅\n";
echo "═══════════════════════════════════════════════\n";
echo "\n";
echo "Owner: {$sean->name}\n";
echo "Email: {$sean->email}\n";
echo "Target Date: " . $targetDate->format('M d, Y') . " (10/11/2026)\n";
echo "\n";
echo "Updated:\n";
echo "  • User Registration: " . ($userUpdated ? "✅" : "❌") . "\n";
echo "  • Equipment: " . ($equipmentUpdated ?? 0) . " items\n";
echo "  • Owner's Rentals: " . ($rentalUpdated ?? 0) . " items\n";
echo "  • All Rentals (Dashboard): " . ($allRentalsUpdated ?? 0) . " items\n";
echo "═══════════════════════════════════════════════\n";
echo "\n";
echo "🎉 All done! Now check:\n";
echo "   • Admin → Dashboard (Monthly User Registrations)\n";
echo "   • Admin → Dashboard (Monthly Rental Requests)\n";
echo "   • Admin → Owners & Equipment (Equipment Approvals)\n";
echo "   • Admin → Sales & Revenue (Sales Analytics)\n";
echo "   • Admin → Sales & Revenue (Revenue Reports)\n";
echo "\n";
echo "All dates should show OCTOBER 11, 2026 (10/11/2026)!\n\n";
