<?php
/**
 * List Renters with Rental Requests
 */

require __DIR__ . '/capstone_backend/vendor/autoload.php';

$app = require_once __DIR__ . '/capstone_backend/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\DB;

echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
echo "   RENTERS WITH RENTAL REQUESTS\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";

// Get all rental requests with renter details
$rentals = DB::table('rental_requests')
    ->join('users', 'rental_requests.renter_id', '=', 'users.id')
    ->join('equipment', 'rental_requests.equipment_id', '=', 'equipment.id')
    ->select(
        'users.id as renter_id',
        'users.name as renter_name',
        'users.email as renter_email',
        'rental_requests.id as rental_id',
        'equipment.name as equipment_name',
        'rental_requests.status',
        'rental_requests.total_cost',
        'rental_requests.start_date',
        'rental_requests.created_at'
    )
    ->orderBy('users.id', 'asc')
    ->orderBy('rental_requests.id', 'asc')
    ->get();

if ($rentals->isEmpty()) {
    echo "⚠️  NO RENTAL REQUESTS FOUND IN DATABASE\n\n";
    exit;
}

// Group rentals by renter
$renterRentals = [];
foreach ($rentals as $rental) {
    if (!isset($renterRentals[$rental->renter_id])) {
        $renterRentals[$rental->renter_id] = [
            'name' => $rental->renter_name,
            'email' => $rental->renter_email,
            'rentals' => []
        ];
    }
    $renterRentals[$rental->renter_id]['rentals'][] = $rental;
}

$totalRenters = count($renterRentals);
$totalRentals = $rentals->count();

echo "📊 STATISTICS:\n";
echo "   • Renters with Rentals: {$totalRenters}\n";
echo "   • Total Rental Requests: {$totalRentals}\n\n";

echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";

$counter = 1;
foreach ($renterRentals as $renterId => $data) {
    $rentalCount = count($data['rentals']);
    
    echo "{$counter}. RENTER ID: {$renterId}\n";
    echo "   Name: {$data['name']}\n";
    echo "   Email: {$data['email']}\n";
    echo "   Rental Requests: {$rentalCount}\n";
    echo "   ───────────────────────────────────────\n";
    
    foreach ($data['rentals'] as $rental) {
        $cost = number_format($rental->total_cost, 2);
        $date = date('Y-m-d', strtotime($rental->start_date));
        
        echo "   └─ Rental #{$rental->rental_id}\n";
        echo "      Equipment: {$rental->equipment_name}\n";
        echo "      Status: {$rental->status}\n";
        echo "      Total Cost: ₱{$cost}\n";
        echo "      Start Date: {$date}\n";
        echo "      Requested: " . date('Y-m-d', strtotime($rental->created_at)) . "\n\n";
    }
    
    echo "\n";
    $counter++;
}

echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";

// Export to file
$exportFile = __DIR__ . '/RENTERS_WITH_RENTALS.txt';
$content = "RENTERS WITH RENTAL REQUESTS\n";
$content .= "Generated: " . date('Y-m-d H:i:s') . "\n";
$content .= "Total Renters: {$totalRenters}\n";
$content .= "Total Rentals: {$totalRentals}\n";
$content .= str_repeat("=", 100) . "\n\n";

$counter = 1;
foreach ($renterRentals as $renterId => $data) {
    $rentalCount = count($data['rentals']);
    
    $content .= "{$counter}. RENTER ID: {$renterId}\n";
    $content .= "   Name: {$data['name']}\n";
    $content .= "   Email: {$data['email']}\n";
    $content .= "   Rental Requests: {$rentalCount}\n";
    $content .= "   " . str_repeat("-", 80) . "\n";
    
    foreach ($data['rentals'] as $rental) {
        $cost = number_format($rental->total_cost, 2);
        $date = date('Y-m-d', strtotime($rental->start_date));
        
        $content .= "   - Rental #{$rental->rental_id}: {$rental->equipment_name}\n";
        $content .= "     Status: {$rental->status} | Cost: ₱{$cost} | Start: {$date}\n";
        $content .= "     Requested: " . date('Y-m-d', strtotime($rental->created_at)) . "\n\n";
    }
    
    $content .= "\n";
    $counter++;
}

file_put_contents($exportFile, $content);

echo "📄 EXPORTED TO: {$exportFile}\n\n";

// Also create a simple name list
$nameListFile = __DIR__ . '/RENTERS_WITH_RENTALS_NAMES.txt';
$nameContent = "RENTERS WITH RENTAL REQUESTS - NAME LIST\n";
$nameContent .= "Total: {$totalRenters}\n";
$nameContent .= "Generated: " . date('Y-m-d H:i:s') . "\n";
$nameContent .= str_repeat("=", 80) . "\n\n";

$counter = 1;
foreach ($renterRentals as $renterId => $data) {
    $rentalCount = count($data['rentals']);
    $nameContent .= "{$counter}. {$data['name']} ({$rentalCount} rental" . ($rentalCount > 1 ? 's' : '') . ")\n";
    $counter++;
}

file_put_contents($nameListFile, $nameContent);

echo "📄 NAME LIST: {$nameListFile}\n\n";
echo "✅ Complete!\n";
