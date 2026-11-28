<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

ob_start(); // Start output buffering

echo "==================================================\n";
echo "RENTAL TRANSACTIONS: RENTERS & OWNERS\n";
echo "==================================================\n\n";

$rentals = DB::table('rental_requests as rr')
    ->join('users as renter', 'rr.renter_id', '=', 'renter.id')
    ->join('equipment as eq', 'rr.equipment_id', '=', 'eq.id')
    ->join('users as owner', 'eq.owner_id', '=', 'owner.id')
    ->select(
        'rr.id as rental_id',
        'rr.status',
        'rr.start_date',
        'rr.end_date',
        'rr.total_cost',
        'rr.payment_status',
        'rr.payment_method',
        'rr.created_at',
        'renter.id as renter_id',
        'renter.name as renter_name',
        'renter.email as renter_email',
        'eq.id as equipment_id',
        'eq.name as equipment_name',
        'eq.category as equipment_category',
        'owner.id as owner_id',
        'owner.name as owner_name',
        'owner.email as owner_email'
    )
    ->orderBy('rr.created_at', 'desc')
    ->get();

echo "Total Rental Transactions: " . count($rentals) . "\n\n";

if (count($rentals) === 0) {
    echo "⚠️ No rental transactions found in the system.\n";
    echo "==================================================\n";
    exit;
}

echo str_repeat("=", 160) . "\n";

foreach ($rentals as $rental) {
    // Status icon
    $statusIcon = match($rental->status) {
        'approved' => '✅',
        'completed' => '🏁',
        'pending' => '⏳',
        'rejected' => '❌',
        'cancelled' => '🚫',
        default => '❓'
    };
    
    // Payment status icon
    $paymentIcon = match($rental->payment_status) {
        'paid' => '💰',
        'pending' => '⏳',
        'failed' => '❌',
        default => '❓'
    };
    
    echo "\n";
    echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
    echo "🎫 RENTAL ID: #{$rental->rental_id}  |  {$statusIcon} Status: " . strtoupper($rental->status) . "  |  {$paymentIcon} Payment: " . strtoupper($rental->payment_status) . "\n";
    echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
    
    // Renter Info
    echo "👤 RENTER:\n";
    echo "   ID:    {$rental->renter_id}\n";
    echo "   Name:  {$rental->renter_name}\n";
    echo "   Email: {$rental->renter_email}\n\n";
    
    // Equipment Info
    echo "🚜 EQUIPMENT:\n";
    echo "   ID:       {$rental->equipment_id}\n";
    echo "   Name:     {$rental->equipment_name}\n";
    echo "   Category: {$rental->equipment_category}\n\n";
    
    // Owner Info
    echo "🏢 OWNER:\n";
    echo "   ID:    {$rental->owner_id}\n";
    echo "   Name:  {$rental->owner_name}\n";
    echo "   Email: {$rental->owner_email}\n\n";
    
    // Rental Details
    echo "📅 RENTAL PERIOD:\n";
    echo "   Start:  {$rental->start_date}\n";
    echo "   End:    {$rental->end_date}\n\n";
    
    echo "💵 PAYMENT:\n";
    echo "   Total:   ₱" . number_format($rental->total_cost, 2) . "\n";
    echo "   Method:  " . strtoupper($rental->payment_method ?? 'N/A') . "\n";
    echo "   Status:  " . strtoupper($rental->payment_status) . "\n\n";
    
    echo "📆 Created: {$rental->created_at}\n";
}

echo "\n" . str_repeat("=", 160) . "\n";
echo "\n📊 SUMMARY STATISTICS\n";
echo str_repeat("=", 160) . "\n\n";

// By Status
echo "BY RENTAL STATUS:\n";
$statusCounts = DB::table('rental_requests')
    ->select('status', DB::raw('count(*) as count'))
    ->groupBy('status')
    ->orderBy('count', 'desc')
    ->get();

foreach ($statusCounts as $status) {
    $icon = match($status->status) {
        'approved' => '✅',
        'completed' => '🏁',
        'pending' => '⏳',
        'rejected' => '❌',
        'cancelled' => '🚫',
        default => '❓'
    };
    printf("  %s %-15s : %d rentals\n", $icon, ucfirst($status->status), $status->count);
}

echo "\n";

// By Payment Status
echo "BY PAYMENT STATUS:\n";
$paymentCounts = DB::table('rental_requests')
    ->select('payment_status', DB::raw('count(*) as count'))
    ->groupBy('payment_status')
    ->orderBy('count', 'desc')
    ->get();

foreach ($paymentCounts as $payment) {
    $icon = match($payment->payment_status) {
        'paid' => '💰',
        'pending' => '⏳',
        'failed' => '❌',
        default => '❓'
    };
    printf("  %s %-15s : %d rentals\n", $icon, ucfirst($payment->payment_status), $payment->count);
}

echo "\n";

// Active Renters
$activeRenters = DB::table('rental_requests')
    ->distinct()
    ->count('renter_id');
    
echo "ACTIVE USERS:\n";
echo "  👤 Renters who made rentals: {$activeRenters}\n";

$ownersWithRentals = DB::table('rental_requests as rr')
    ->join('equipment as eq', 'rr.equipment_id', '=', 'eq.id')
    ->distinct()
    ->count('eq.owner_id');
    
echo "  🏢 Owners with rentals: {$ownersWithRentals}\n";

echo "\n";

// Total Revenue
$totalRevenue = DB::table('rental_requests')
    ->where('payment_status', 'paid')
    ->sum('total_cost');

$pendingRevenue = DB::table('rental_requests')
    ->where('payment_status', 'pending')
    ->sum('total_cost');

echo "REVENUE:\n";
echo "  💰 Total Paid:    ₱" . number_format($totalRevenue, 2) . "\n";
echo "  ⏳ Pending:       ₱" . number_format($pendingRevenue, 2) . "\n";
echo "  📊 Grand Total:   ₱" . number_format($totalRevenue + $pendingRevenue, 2) . "\n";

echo "\n" . str_repeat("=", 160) . "\n";

// Top Renters
echo "\n🏆 TOP 5 RENTERS (By Number of Rentals):\n";
echo str_repeat("-", 80) . "\n";

$topRenters = DB::table('rental_requests as rr')
    ->join('users as u', 'rr.renter_id', '=', 'u.id')
    ->select('u.id', 'u.name', 'u.email', DB::raw('count(*) as rental_count'))
    ->groupBy('u.id', 'u.name', 'u.email')
    ->orderBy('rental_count', 'desc')
    ->limit(5)
    ->get();

$rank = 1;
foreach ($topRenters as $renter) {
    echo "{$rank}. {$renter->name} ({$renter->email})\n";
    echo "   Rentals: {$renter->rental_count}\n\n";
    $rank++;
}

// Top Owners
echo "🏆 TOP 5 OWNERS (By Number of Rentals):\n";
echo str_repeat("-", 80) . "\n";

$topOwners = DB::table('rental_requests as rr')
    ->join('equipment as eq', 'rr.equipment_id', '=', 'eq.id')
    ->join('users as u', 'eq.owner_id', '=', 'u.id')
    ->select('u.id', 'u.name', 'u.email', DB::raw('count(*) as rental_count'))
    ->groupBy('u.id', 'u.name', 'u.email')
    ->orderBy('rental_count', 'desc')
    ->limit(5)
    ->get();

$rank = 1;
foreach ($topOwners as $owner) {
    echo "{$rank}. {$owner->name} ({$owner->email})\n";
    echo "   Equipment Rented Out: {$owner->rental_count} times\n\n";
    $rank++;
}

echo str_repeat("=", 160) . "\n";

// Save output to file
$output = ob_get_contents();
file_put_contents(__DIR__ . '/rental_report.txt', $output);
echo "\n📄 Full report saved to: rental_report.txt\n";
ob_end_flush();
