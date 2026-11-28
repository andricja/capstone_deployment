<?php

/**
 * Update Equipment Dates for Sean Jambalos
 * Target: October 11, 2026 (10/11/2026)
 * 
 * Run: php update_equipment_dates.php
 */

// Bootstrap Laravel
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use App\Models\Equipment;
use Carbon\Carbon;

echo "\n";
echo "═══════════════════════════════════════════════\n";
echo "  Update Equipment Dates for Sean Jambalos\n";
echo "  Target: October 11, 2026 (10/11/2026)\n";
echo "═══════════════════════════════════════════════\n";
echo "\n";

echo "🔍 Finding Sean Jambalos and his equipment...\n\n";

// Find Sean Jambalos
$sean = User::where('email', '80seanjambalos@gmail.com')->first();

if (!$sean) {
    echo "❌ User 80seanjambalos@gmail.com not found!\n\n";
    echo "💡 Please create this user first.\n";
    exit(1);
}

echo "✅ Found: {$sean->name} ({$sean->email})\n";
echo "   Role: {$sean->role}\n\n";

// Get all equipment for this owner
$equipment = Equipment::where('owner_id', $sean->id)->get();

if ($equipment->isEmpty()) {
    echo "❌ No equipment found for this owner!\n\n";
    exit(1);
}

echo "📦 Found {$equipment->count()} equipment item(s):\n";
foreach ($equipment as $item) {
    echo "   • {$item->name} (ID: {$item->id}) - Current date: {$item->created_at}\n";
}

echo "\n";

// Target date: October 11, 2026
$targetDate = Carbon::parse('2026-10-11 00:00:00');

echo "📅 Target Date: " . $targetDate->format('F d, Y (m/d/Y)') . "\n\n";

echo "🔄 Updating equipment dates...\n\n";

$updated = 0;
foreach ($equipment as $item) {
    echo "⏳ Updating '{$item->name}'... ";
    try {
        $item->created_at = $targetDate;
        $item->updated_at = $targetDate;
        $item->save();
        echo "✅ Done\n";
        $updated++;
    } catch (Exception $e) {
        echo "❌ Failed: " . $e->getMessage() . "\n";
    }
}

echo "\n";
echo "═══════════════════════════════════════════════\n";
echo "✅✅ EQUIPMENT DATES UPDATED! ✅✅\n";
echo "═══════════════════════════════════════════════\n";
echo "\n";
echo "Owner: {$sean->name}\n";
echo "Email: {$sean->email}\n";
echo "Equipment Updated: {$updated} items\n";
echo "New Date: " . $targetDate->format('M d, Y') . " (10/11/2026)\n";
echo "═══════════════════════════════════════════════\n";
echo "\n";
echo "🎉 All done! Check the Equipment Approvals page to verify.\n\n";
