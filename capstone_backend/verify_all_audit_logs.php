<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

echo "==================================================\n";
echo "COMPLETE AUDIT LOG VERIFICATION\n";
echo "==================================================\n\n";

// Check all audit logs by role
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

echo "Summary by Role:\n";
echo "------------------------------------------------------\n";
printf("%-15s %-12s %-12s %-10s %-10s\n", "Role", "Total Logs", "Oct 12 Logs", "AM Logs", "PM Logs");
echo "------------------------------------------------------\n";

foreach ($summary as $row) {
    $oct12Status = $row->total_logs == $row->oct12_logs ? "✅" : "⚠️";
    $timeStatus = $row->role === 'owner' && $row->pm_logs > 0 ? "⚠️" : ($row->pm_logs > 0 ? "📝" : "✅");
    
    printf("%-15s %-12s %-12s {$oct12Status} %-10s %-10s {$timeStatus}\n", 
        $row->role,
        $row->total_logs,
        $row->oct12_logs,
        $row->am_logs,
        $row->pm_logs
    );
}

echo "\n------------------------------------------------------\n";
echo "ADMIN APPROVAL LOGS CHECK\n";
echo "------------------------------------------------------\n";

$adminApprovals = DB::table('audit_logs')
    ->join('users', 'audit_logs.user_id', '=', 'users.id')
    ->where('users.role', 'admin')
    ->where('audit_logs.action', 'approve')
    ->selectRaw('
        DATE(audit_logs.created_at) as date,
        COUNT(*) as count
    ')
    ->groupBy('date')
    ->get();

echo "Admin Approval logs by date:\n";
foreach ($adminApprovals as $row) {
    $status = $row->date === '2026-10-12' ? '✅' : '⚠️';
    echo "{$status} {$row->date}: {$row->count} approvals\n";
}

// Sample approval logs to verify
echo "\nSample Recent Approvals:\n";
$recentApprovals = DB::table('audit_logs')
    ->join('users', 'audit_logs.user_id', '=', 'users.id')
    ->where('users.role', 'admin')
    ->where('audit_logs.action', 'approve')
    ->select(
        DB::raw('DATE(audit_logs.created_at) as date'),
        DB::raw('TIME(audit_logs.created_at) as time'),
        DB::raw('HOUR(audit_logs.created_at) as hour'),
        'audit_logs.description'
    )
    ->orderBy('audit_logs.id', 'desc')
    ->limit(10)
    ->get();

foreach ($recentApprovals as $log) {
    $period = $log->hour < 12 ? "AM" : "PM";
    $desc = substr($log->description, 0, 60);
    echo "  {$log->date} {$log->time} ({$period}) - {$desc}...\n";
}

echo "\n==================================================\n";
echo "FINAL STATUS\n";
echo "==================================================\n";

$ownerTotal = $summary->where('role', 'owner')->first();
$adminTotal = $summary->where('role', 'admin')->first();

if ($ownerTotal) {
    $ownerStatus = ($ownerTotal->total_logs == $ownerTotal->oct12_logs && $ownerTotal->pm_logs == 0) ? "✅" : "⚠️";
    echo "{$ownerStatus} OWNERS: {$ownerTotal->oct12_logs}/{$ownerTotal->total_logs} on Oct 12, AM only: " . ($ownerTotal->pm_logs == 0 ? "YES" : "NO") . "\n";
}

if ($adminTotal) {
    $adminStatus = ($adminTotal->total_logs == $adminTotal->oct12_logs) ? "✅" : "⚠️";
    echo "{$adminStatus} ADMIN: {$adminTotal->oct12_logs}/{$adminTotal->total_logs} on Oct 12\n";
}

echo "==================================================\n";
