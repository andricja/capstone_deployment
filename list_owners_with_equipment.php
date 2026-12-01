<?php
/**
 * List Owners with Equipment
 */

require __DIR__ . '/capstone_backend/vendor/autoload.php';

$app = require_once __DIR__ . '/capstone_backend/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\DB;

echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
echo "   OWNERS IN SYSTEM (WITH EQUIPMENT COUNT)\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";

// Get all owners with their equipment count
$owners = User::where('role', 'owner')
    ->withCount('equipment')
    ->orderBy('equipment_count', 'desc')
    ->get();

$totalOwners = $owners->count();
$ownersWithEquipment = $owners->where('equipment_count', '>', 0)->count();
$ownersWithoutEquipment = $owners->where('equipment_count', '=', 0)->count();

echo "📊 STATISTICS:\n";
echo "   • Total Owners: {$totalOwners}\n";
echo "   • Owners with Equipment: {$ownersWithEquipment}\n";
echo "   • Owners without Equipment: {$ownersWithoutEquipment}\n\n";

if ($ownersWithEquipment > 0) {
    echo "🚜 OWNERS WITH EQUIPMENT:\n";
    echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
    echo sprintf("%-4s | %-35s | %-40s | %s\n", "ID", "Name", "Email", "Equipment");
    echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
    
    $count = 0;
    foreach ($owners as $owner) {
        if ($owner->equipment_count > 0) {
            $count++;
            echo sprintf("%-4d | %-35s | %-40s | %d\n", 
                $owner->id, 
                substr($owner->name, 0, 35),
                substr($owner->email, 0, 40),
                $owner->equipment_count
            );
            
            // Show equipment details
            $equipment = DB::table('equipment')
                ->where('owner_id', $owner->id)
                ->select('id', 'name', 'category', 'status')
                ->get();
            
            foreach ($equipment as $item) {
                echo "       └─ [{$item->id}] {$item->name} ({$item->category}) - Status: {$item->status}\n";
            }
            echo "\n";
        }
    }
    
    echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";
} else {
    echo "⚠️  NO OWNERS HAVE EQUIPMENT YET\n\n";
}

// List first 25 owners (regardless of equipment)
echo "📋 FIRST 25 REGISTERED OWNERS:\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
echo sprintf("%-4s | %-35s | %-40s | %s\n", "ID", "Name", "Email", "Equipment");
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";

$first25 = $owners->take(25);
foreach ($first25 as $owner) {
    echo sprintf("%-4d | %-35s | %-40s | %d\n", 
        $owner->id, 
        substr($owner->name, 0, 35),
        substr($owner->email, 0, 40),
        $owner->equipment_count
    );
}
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";

echo "✅ List complete!\n";
