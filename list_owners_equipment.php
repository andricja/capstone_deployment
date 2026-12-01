<?php
/**
 * List Owners with Their Equipment
 */

require __DIR__ . '/capstone_backend/vendor/autoload.php';

$app = require_once __DIR__ . '/capstone_backend/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\DB;

echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
echo "   OWNERS WITH EQUIPMENT\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";

// Get all equipment with owner details
$equipment = DB::table('equipment')
    ->join('users', 'equipment.owner_id', '=', 'users.id')
    ->select(
        'users.id as owner_id',
        'users.name as owner_name',
        'users.email as owner_email',
        'equipment.id as equipment_id',
        'equipment.name as equipment_name',
        'equipment.category',
        'equipment.daily_rate',
        'equipment.status',
        'equipment.created_at'
    )
    ->orderBy('users.id', 'asc')
    ->orderBy('equipment.id', 'asc')
    ->get();

if ($equipment->isEmpty()) {
    echo "⚠️  NO EQUIPMENT FOUND IN DATABASE\n\n";
    exit;
}

// Group equipment by owner
$ownerEquipment = [];
foreach ($equipment as $item) {
    if (!isset($ownerEquipment[$item->owner_id])) {
        $ownerEquipment[$item->owner_id] = [
            'name' => $item->owner_name,
            'email' => $item->owner_email,
            'equipment' => []
        ];
    }
    $ownerEquipment[$item->owner_id]['equipment'][] = $item;
}

$totalOwners = count($ownerEquipment);
$totalEquipment = $equipment->count();

echo "📊 STATISTICS:\n";
echo "   • Owners with Equipment: {$totalOwners}\n";
echo "   • Total Equipment: {$totalEquipment}\n\n";

echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";

$counter = 1;
foreach ($ownerEquipment as $ownerId => $data) {
    $equipmentCount = count($data['equipment']);
    
    echo "{$counter}. OWNER ID: {$ownerId}\n";
    echo "   Name: {$data['name']}\n";
    echo "   Email: {$data['email']}\n";
    echo "   Equipment Count: {$equipmentCount}\n";
    echo "   ───────────────────────────────────────\n";
    
    foreach ($data['equipment'] as $eq) {
        $rate = number_format($eq->daily_rate, 2);
        echo "   └─ [{$eq->equipment_id}] {$eq->equipment_name}\n";
        echo "      Category: {$eq->category}\n";
        echo "      Daily Rate: ₱{$rate}\n";
        echo "      Status: {$eq->status}\n";
        echo "      Listed: " . date('Y-m-d', strtotime($eq->created_at)) . "\n\n";
    }
    
    echo "\n";
    $counter++;
}

echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";

// Export to file
$exportFile = __DIR__ . '/OWNERS_WITH_EQUIPMENT.txt';
$content = "OWNERS WITH EQUIPMENT\n";
$content .= "Generated: " . date('Y-m-d H:i:s') . "\n";
$content .= "Total Owners: {$totalOwners}\n";
$content .= "Total Equipment: {$totalEquipment}\n";
$content .= str_repeat("=", 100) . "\n\n";

$counter = 1;
foreach ($ownerEquipment as $ownerId => $data) {
    $equipmentCount = count($data['equipment']);
    
    $content .= "{$counter}. OWNER ID: {$ownerId}\n";
    $content .= "   Name: {$data['name']}\n";
    $content .= "   Email: {$data['email']}\n";
    $content .= "   Equipment Count: {$equipmentCount}\n";
    $content .= "   " . str_repeat("-", 80) . "\n";
    
    foreach ($data['equipment'] as $eq) {
        $rate = number_format($eq->daily_rate, 2);
        $content .= "   - [{$eq->equipment_id}] {$eq->equipment_name}\n";
        $content .= "     Category: {$eq->category} | Rate: ₱{$rate}/day | Status: {$eq->status}\n";
        $content .= "     Listed: " . date('Y-m-d', strtotime($eq->created_at)) . "\n\n";
    }
    
    $content .= "\n";
    $counter++;
}

file_put_contents($exportFile, $content);

echo "📄 EXPORTED TO: {$exportFile}\n\n";
echo "✅ Complete!\n";
