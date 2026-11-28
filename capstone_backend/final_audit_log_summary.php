<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

echo "==================================================\n";
echo "COMPLETE AUDIT LOG SUMMARY\n";
echo "==================================================\n\n";

// Get summary by role
$summary = DB::table('audit_logs')
    ->join('users', 'audit_logs.user_id', '=', 'users.id')
    ->selectRaw('
        users.role,
        COUNT(*) as total_logs,
        SUM(CASE WHEN DATE(audit_logs.created_at) = "2026-10-12" THEN 1 ELSE 0 END) as oct12_logs,
        SUM(CASE WHEN HOUR(audit_logs.created_at) < 12 THEN 1 ELSE 0 END) as am_logs,
        SUM(CASE WHEN HOUR(audit_logs.created_at) >= 12 THEN 1 ELSE 0 END) as pm_logs
    ')
    ->groupBy('users.role')
    ->get();

echo "Audit Logs by Role:\n";
echo "------------------------------------------------------\n";
printf("%-15s %-12s %-12s %-10s %-10s\n", "Role", "Total Logs", "Oct 12 Logs", "AM", "PM");
echo "------------------------------------------------------\n";

foreach ($summary as $row) {
    $oct12Match = $row->total_logs == $row->oct12_logs ? "✅" : "⚠️";
    $amOnlyStatus = $row->role === 'owner' ? ($row->pm_logs == 0 ? "✅" : "⚠️") : "";
    
    printf("%-15s %-12s %-12s %s %-10s %-10s %s\n", 
        $row->role,
        $row->total_logs,
        $row->oct12_logs,
        $oct12Match,
        $row->am_logs,
        $row->pm_logs,
        $amOnlyStatus
    );
}

echo "\n==================================================\n";
echo "USER ACCOUNTS SUMMARY\n";
echo "==================================================\n\n";

$userCounts = DB::table('users')
    ->selectRaw('role, COUNT(*) as count')
    ->groupBy('role')
    ->get();

echo "User Accounts by Role:\n";
foreach ($userCounts as $row) {
    echo "  - {$row->role}: {$row->count} accounts\n";
}

// New renters specifically
echo "\nNew Renter Accounts (10/12/2026):\n";
$newRenters = DB::table('users')
    ->where('role', 'renter')
    ->whereIn('email', [
        'montalesken2@gmail.com',
        'nicapaulinejambalos20.2003@gmail.com',
        'semillajaymar37@gmail.com',
        'mariesienaa12345@gmail.com'
    ])
    ->select('name', 'email', 'created_at')
    ->get();

foreach ($newRenters as $renter) {
    $date = date('Y-m-d H:i:s', strtotime($renter->created_at));
    $isOct12 = date('Y-m-d', strtotime($renter->created_at)) === '2026-10-12';
    $status = $isOct12 ? '✅' : '⚠️';
    echo "{$status} {$renter->name} ({$renter->email}) - {$date}\n";
}

echo "\n==================================================\n";
echo "FINAL STATUS CHECK\n";
echo "==================================================\n\n";

$ownerData = $summary->where('role', 'owner')->first();
$adminData = $summary->where('role', 'admin')->first();
$renterData = $summary->where('role', 'renter')->first();

if ($ownerData) {
    $status = ($ownerData->oct12_logs == $ownerData->total_logs && $ownerData->pm_logs == 0) ? "✅" : "⚠️";
    echo "{$status} OWNERS: {$ownerData->oct12_logs}/{$ownerData->total_logs} logs on Oct 12, 2026 - AM only: " . ($ownerData->pm_logs == 0 ? "YES" : "NO") . "\n";
}

if ($adminData) {
    $status = ($adminData->oct12_logs == $adminData->total_logs) ? "✅" : "⚠️";
    echo "{$status} ADMIN: {$adminData->oct12_logs}/{$adminData->total_logs} logs on Oct 12, 2026\n";
}

if ($renterData) {
    echo "📝 RENTERS: {$renterData->oct12_logs}/{$renterData->total_logs} logs on Oct 12, 2026\n";
}

echo "\n==================================================\n";
echo "✅ AUDIT LOG STANDARDIZATION COMPLETE!\n";
echo "==================================================\n";
