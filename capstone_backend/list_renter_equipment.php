<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

echo "==================================================\n";
echo "EQUIPMENT RENTED BY EACH RENTER\n";
echo "==================================================\n\n";

// Get all renters who have made rentals
$renters = DB::table('rental_requests as rr')
    ->join('users as renter', 'rr.renter_id', '=', 'renter.id')
    ->select('renter.id', 'renter.name', 'renter.email')
    ->distinct()
    ->orderBy('renter.name')
    ->get();

echo "Total Renters with Rentals: " . count($renters) . "\n\n";

if (count($renters) === 0) {
    echo "⚠️ No renters found with rental transactions.\n";
    echo "==================================================\n";
    exit;
}

echo str_repeat("=", 140) . "\n\n";

foreach ($renters as $renter) {
    // Get all equipment rented by this renter
    $rentals = DB::table('rental_requests as rr')
        ->join('equipment as eq', 'rr.equipment_id', '=', 'eq.id')
        ->join('users as owner', 'eq.owner_id', '=', 'owner.id')
        ->where('rr.renter_id', $renter->id)
        ->select(
            'rr.id as rental_id',
            'rr.status',
            'rr.start_date',
            'rr.end_date',
            'rr.total_cost',
            'rr.payment_status',
            'rr.payment_method',
            'eq.id as equipment_id',
            'eq.name as equipment_name',
            'eq.category as equipment_category',
            'owner.id as owner_id',
            'owner.name as owner_name'
        )
        ->orderBy('rr.created_at', 'desc')
        ->get();
    
    echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
    echo "👤 RENTER: {$renter->name}\n";
    echo "   ID: {$renter->id}\n";
    echo "   Email: {$renter->email}\n";
    echo "   Total Rentals: " . count($rentals) . "\n";
    echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";
    
    echo "🚜 EQUIPMENT RENTED:\n\n";
    
    $rentalNum = 1;
    $totalSpent = 0;
    
    foreach ($rentals as $rental) {
        $statusIcon = match($rental->status) {
            'approved' => '✅',
            'completed' => '🏁',
            'pending' => '⏳',
            'forwarded' => '📤',
            'rejected' => '❌',
            'cancelled' => '🚫',
            default => '❓'
        };
        
        $paymentIcon = match($rental->payment_status) {
            'paid' => '💰',
            'pending' => '⏳',
            'failed' => '❌',
            default => '❓'
        };
        
        echo "   {$rentalNum}. {$rental->equipment_name} ({$rental->equipment_category})\n";
        echo "      • Equipment ID: {$rental->equipment_id}\n";
        echo "      • Owner: {$rental->owner_name} (ID: {$rental->owner_id})\n";
        echo "      • Rental Period: {$rental->start_date} to {$rental->end_date}\n";
        echo "      • Cost: ₱" . number_format($rental->total_cost, 2) . "\n";
        echo "      • Payment: " . strtoupper($rental->payment_method ?? 'N/A') . " {$paymentIcon} " . strtoupper($rental->payment_status) . "\n";
        echo "      • Status: {$statusIcon} " . strtoupper($rental->status) . "\n";
        echo "      • Rental ID: #{$rental->rental_id}\n\n";
        
        $totalSpent += $rental->total_cost;
        $rentalNum++;
    }
    
    echo "   " . str_repeat("-", 70) . "\n";
    echo "   💰 TOTAL SPENT: ₱" . number_format($totalSpent, 2) . "\n";
    echo "\n" . str_repeat("=", 140) . "\n\n";
}

// Summary by equipment category
echo "\n📊 EQUIPMENT RENTAL SUMMARY BY CATEGORY\n";
echo str_repeat("=", 140) . "\n\n";

$categorySummary = DB::table('rental_requests as rr')
    ->join('equipment as eq', 'rr.equipment_id', '=', 'eq.id')
    ->select('eq.category', DB::raw('count(*) as rental_count'), DB::raw('sum(rr.total_cost) as total_revenue'))
    ->groupBy('eq.category')
    ->orderBy('rental_count', 'desc')
    ->get();

printf("%-20s %-15s %-20s\n", "Category", "Rentals", "Total Revenue");
echo str_repeat("-", 60) . "\n";

foreach ($categorySummary as $cat) {
    $icon = match($cat->category) {
        'tractor' => '🚜',
        'harvester' => '🌾',
        'planter' => '🌱',
        'cultivator' => '⚙️',
        'sprayer' => '💦',
        'irrigation' => '💧',
        'trailer' => '🚛',
        default => '🔧'
    };
    
    printf("%s %-18s %-15s ₱%-20s\n",
        $icon,
        ucfirst($cat->category),
        $cat->rental_count,
        number_format($cat->total_revenue, 2)
    );
}

echo "\n" . str_repeat("=", 140) . "\n";

// Most popular equipment
echo "\n🏆 TOP 10 MOST RENTED EQUIPMENT\n";
echo str_repeat("=", 140) . "\n\n";

$popularEquipment = DB::table('rental_requests as rr')
    ->join('equipment as eq', 'rr.equipment_id', '=', 'eq.id')
    ->join('users as owner', 'eq.owner_id', '=', 'owner.id')
    ->select(
        'eq.id',
        'eq.name',
        'eq.category',
        'owner.name as owner_name',
        DB::raw('count(*) as times_rented'),
        DB::raw('sum(rr.total_cost) as total_earned')
    )
    ->groupBy('eq.id', 'eq.name', 'eq.category', 'owner.name')
    ->orderBy('times_rented', 'desc')
    ->limit(10)
    ->get();

$rank = 1;
foreach ($popularEquipment as $eq) {
    $icon = match($eq->category) {
        'tractor' => '🚜',
        'harvester' => '🌾',
        'planter' => '🌱',
        'cultivator' => '⚙️',
        'sprayer' => '💦',
        'irrigation' => '💧',
        'trailer' => '🚛',
        default => '🔧'
    };
    
    echo "{$rank}. {$icon} {$eq->name} ({$eq->category})\n";
    echo "   Owner: {$eq->owner_name}\n";
    echo "   Times Rented: {$eq->times_rented}\n";
    echo "   Total Earned: ₱" . number_format($eq->total_earned, 2) . "\n\n";
    $rank++;
}

echo str_repeat("=", 140) . "\n";
