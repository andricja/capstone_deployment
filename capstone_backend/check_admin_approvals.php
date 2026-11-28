<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

echo "==================================================\n";
echo "CHECKING ADMIN APPROVAL AUDIT LOGS\n";
echo "==================================================\n\n";

// Get admin user IDs
$adminIds = DB::table('users')
    ->where('role', 'admin')
    ->pluck('id', 'name')
    ->toArray();

echo "Found " . count($adminIds) . " admin account(s):\n";
foreach ($adminIds as $name => $id) {
    echo "  - {$name} (ID: {$id})\n";
}
echo "\n";

// Get all audit logs that might be related to approvals
$approvalLogs = DB::table('audit_logs')
    ->join('users', 'audit_logs.user_id', '=', 'users.id')
    ->whereIn('audit_logs.user_id', array_values($adminIds))
    ->select(
        'audit_logs.id',
        'users.name',
        'audit_logs.action',
        'audit_logs.description',
        DB::raw('DATE(audit_logs.created_at) as date'),
        DB::raw('TIME(audit_logs.created_at) as time')
    )
    ->orderBy('audit_logs.created_at')
    ->get();

echo "Found " . $approvalLogs->count() . " admin audit logs\n\n";

if ($approvalLogs->count() > 0) {
    echo "Admin Audit Logs:\n";
    echo "------------------------------------------------------\n";
    printf("%-5s %-20s %-15s %-12s %-10s\n", "ID", "Admin", "Action", "Date", "Time");
    echo "------------------------------------------------------\n";
    
    foreach ($approvalLogs as $log) {
        printf("%-5s %-20s %-15s %-12s %-10s\n", 
            $log->id,
            substr($log->name, 0, 20),
            substr($log->action, 0, 15),
            $log->date,
            $log->time
        );
        
        // Show description if it mentions approval
        if (stripos($log->description, 'approv') !== false || 
            stripos($log->description, 'accept') !== false ||
            stripos($log->description, 'reject') !== false) {
            echo "    Description: " . substr($log->description, 0, 80) . "\n";
        }
    }
} else {
    echo "No admin audit logs found.\n";
}

echo "\n==================================================\n";
