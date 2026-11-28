<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

echo "==================================================\n";
echo "ALL OWNER ACCOUNTS IN FERMS\n";
echo "==================================================\n\n";

$owners = DB::table('users')
    ->where('role', 'owner')
    ->select('id', 'name', 'email', 'account_status', 'email_verified_at', 'created_at')
    ->orderBy('id')
    ->get();

echo "Total Owners: " . count($owners) . "\n\n";

printf("%-5s %-35s %-45s %-20s %-20s\n", 
    "ID", "Name", "Email", "Status", "Created At");
echo str_repeat("-", 130) . "\n";

foreach ($owners as $owner) {
    // Status indicator
    $statusIcon = match($owner->account_status) {
        'approved' => '✅',
        'email_verified' => '📧',
        'pending' => '⏳',
        'rejected' => '❌',
        'suspended' => '🚫',
        default => '❓'
    };
    
    // Email verified indicator
    $emailIcon = $owner->email_verified_at ? '✓' : '✗';
    
    printf("%s %-4s %-35s %-45s %s %-18s %-20s\n",
        $statusIcon,
        $owner->id,
        substr($owner->name, 0, 35),
        substr($owner->email, 0, 45),
        $emailIcon,
        $owner->account_status,
        substr($owner->created_at, 0, 19)
    );
}

echo "\n" . str_repeat("=", 130) . "\n";
echo "STATUS LEGEND:\n";
echo "✅ Approved       - Full access to system\n";
echo "📧 Email Verified - Email confirmed, awaiting admin approval\n";
echo "⏳ Pending        - Waiting for email verification\n";
echo "❌ Rejected       - Account rejected by admin\n";
echo "🚫 Suspended      - Account suspended\n";
echo "\n✓ = Email verified | ✗ = Email not verified\n";
echo str_repeat("=", 130) . "\n";

// Summary by status
echo "\nSUMMARY BY STATUS:\n";
echo str_repeat("-", 50) . "\n";

$statusCounts = DB::table('users')
    ->where('role', 'owner')
    ->select('account_status', DB::raw('count(*) as count'))
    ->groupBy('account_status')
    ->orderBy('count', 'desc')
    ->get();

foreach ($statusCounts as $status) {
    $icon = match($status->account_status) {
        'approved' => '✅',
        'email_verified' => '📧',
        'pending' => '⏳',
        'rejected' => '❌',
        'suspended' => '🚫',
        default => '❓'
    };
    printf("%s %-20s : %d accounts\n", $icon, ucfirst($status->account_status), $status->count);
}

echo str_repeat("=", 130) . "\n";

// Count equipment owned
echo "\nEQUIPMENT OWNERSHIP:\n";
echo str_repeat("-", 50) . "\n";

$equipmentCounts = DB::table('equipment')
    ->select('owner_id', DB::raw('count(*) as equipment_count'))
    ->groupBy('owner_id')
    ->orderBy('equipment_count', 'desc')
    ->get();

$totalEquipment = DB::table('equipment')->count();
$ownersWithEquipment = $equipmentCounts->count();

echo "Total Equipment: {$totalEquipment}\n";
echo "Owners with Equipment: {$ownersWithEquipment}\n";
echo "Owners without Equipment: " . (count($owners) - $ownersWithEquipment) . "\n\n";

if ($equipmentCounts->count() > 0) {
    echo "Top Equipment Owners:\n";
    printf("%-10s %-35s %-15s\n", "Owner ID", "Owner Name", "Equipment Count");
    echo str_repeat("-", 65) . "\n";
    
    foreach ($equipmentCounts->take(10) as $ec) {
        $owner = DB::table('users')->where('id', $ec->owner_id)->first();
        if ($owner) {
            printf("%-10s %-35s %-15s\n",
                $ec->owner_id,
                substr($owner->name, 0, 35),
                $ec->equipment_count
            );
        }
    }
}

echo str_repeat("=", 130) . "\n";
