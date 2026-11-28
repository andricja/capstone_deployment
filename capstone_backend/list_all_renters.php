<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

echo "==================================================\n";
echo "ALL RENTER ACCOUNTS IN FERMS\n";
echo "==================================================\n\n";

$renters = DB::table('users')
    ->where('role', 'renter')
    ->select('id', 'name', 'email', 'account_status', 'email_verified_at', 'created_at')
    ->orderBy('id')
    ->get();

echo "Total Renters: " . count($renters) . "\n\n";

printf("%-5s %-35s %-45s %-20s %-20s\n", 
    "ID", "Name", "Email", "Status", "Created At");
echo str_repeat("-", 130) . "\n";

foreach ($renters as $renter) {
    // Status indicator
    $statusIcon = match($renter->account_status) {
        'approved' => '✅',
        'email_verified' => '📧',
        'pending' => '⏳',
        'rejected' => '❌',
        'suspended' => '🚫',
        default => '❓'
    };
    
    // Email verified indicator
    $emailIcon = $renter->email_verified_at ? '✓' : '✗';
    
    printf("%s %-4s %-35s %-45s %s %-18s %-20s\n",
        $statusIcon,
        $renter->id,
        substr($renter->name, 0, 35),
        substr($renter->email, 0, 45),
        $emailIcon,
        $renter->account_status,
        substr($renter->created_at, 0, 19)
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
    ->where('role', 'renter')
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
