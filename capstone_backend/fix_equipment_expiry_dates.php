<?php

/**
 * Fix Equipment Expiry Dates
 * Recalculate approval_expires_at based on approved_at + validity_period_years
 * 
 * Run: php fix_equipment_expiry_dates.php
 */

// Bootstrap Laravel
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Equipment;
use Carbon\Carbon;

echo "\n";
echo "═══════════════════════════════════════════════\n";
echo "  Fix Equipment Expiry Dates\n";
echo "═══════════════════════════════════════════════\n";
echo "\n";

$equipment = Equipment::whereNotNull('approved_at')
    ->whereNotNull('validity_period_years')
    ->get();

echo "Found {$equipment->count()} equipment with approval dates\n\n";

foreach ($equipment as $item) {
    echo "Equipment: {$item->name}\n";
    echo "  Current approved_at: {$item->approved_at}\n";
    echo "  Current approval_expires_at: {$item->approval_expires_at}\n";
    echo "  Validity: {$item->validity_period_years} year(s)\n";
    
    // Recalculate expiry date
    $approvedAt = Carbon::parse($item->approved_at);
    $newExpiryDate = $approvedAt->copy()->addYears($item->validity_period_years);
    
    echo "  NEW expiry date: {$newExpiryDate}\n";
    
    $item->approval_expires_at = $newExpiryDate;
    $item->save();
    
    echo "  ✅ Updated!\n\n";
}

echo "═══════════════════════════════════════════════\n";
echo "✅ All expiry dates recalculated!\n";
echo "═══════════════════════════════════════════════\n\n";
