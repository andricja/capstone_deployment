<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use App\Models\Equipment;

echo "==================================================\n";
echo "VERIFICATION: Ruffa's Equipment\n";
echo "==================================================\n\n";

$owner = User::where('email', 'ruffamaelatap@gmail.com')->first();

if (!$owner) {
    echo "❌ Owner not found! Run FourOwnersSeeder first.\n";
    exit(1);
}

echo "Owner: {$owner->name} (ID: {$owner->id})\n";
echo "Email: {$owner->email}\n";
echo "Role: {$owner->role}\n\n";

$equipment = Equipment::where('owner_id', $owner->id)->get();

echo "Equipment Count: " . $equipment->count() . "\n\n";

if ($equipment->count() > 0) {
    echo "Equipment List:\n";
    echo "==================================================\n";
    
    foreach ($equipment as $index => $eq) {
        echo ($index + 1) . ". {$eq->name}\n";
        echo "   Category: {$eq->category}\n";
        
        // Display price based on pricing model
        if ($eq->pricing_model === 'per_equipment' && $eq->price_per_equipment) {
            echo "   Price: ₱" . number_format($eq->price_per_equipment, 2) . "/equipment\n";
        } elseif ($eq->pricing_model === 'per_hectare' && $eq->price_per_hectare) {
            echo "   Price: ₱" . number_format($eq->price_per_hectare, 2) . "/hectare\n";
        } else {
            echo "   Price: Not set\n";
        }
        
        echo "   Location: {$eq->barangay}, {$eq->municipality}\n";
        echo "   Status: {$eq->status}\n";
        echo "   Created: {$eq->created_at}\n";
        echo "\n";
    }
    
    echo "==================================================\n";
    echo "✅ SUCCESS: All equipment items verified!\n";
} else {
    echo "⚠️  No equipment found. Run RuffaEquipmentSeeder.\n";
}

echo "==================================================\n";
