<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

echo "==================================================\n";
echo "VERIFYING NEW RENTER ACCOUNTS\n";
echo "==================================================\n\n";

$emails = [
    'montalesken2@gmail.com',
    'nicapaulinejambalos20.2003@gmail.com',
    'semillajaymar37@gmail.com',
    'mariesienaa12345@gmail.com'
];

$renters = DB::table('users')
    ->whereIn('email', $emails)
    ->where('role', 'renter')
    ->select('id', 'name', 'email', 'created_at', 'role')
    ->get();

echo "Found " . $renters->count() . " renter accounts:\n";
echo "------------------------------------------------------\n";
printf("%-5s %-30s %-40s %-12s\n", "ID", "Name", "Email", "Date");
echo "------------------------------------------------------\n";

foreach ($renters as $renter) {
    $date = date('Y-m-d', strtotime($renter->created_at));
    $status = $date === '2026-10-12' ? '✅' : '⚠️';
    printf("%s %-5s %-30s %-40s %-12s\n", 
        $status,
        $renter->id,
        substr($renter->name, 0, 30),
        substr($renter->email, 0, 40),
        $date
    );
}

// Check audit logs
echo "\n------------------------------------------------------\n";
echo "Audit Logs for New Renters:\n";
echo "------------------------------------------------------\n";

if ($renters->count() > 0) {
    $renterIds = $renters->pluck('id')->toArray();
    
    $auditLogs = DB::table('audit_logs')
        ->join('users', 'audit_logs.user_id', '=', 'users.id')
        ->whereIn('audit_logs.user_id', $renterIds)
        ->select(
            'users.name',
            'audit_logs.action',
            DB::raw('DATE(audit_logs.created_at) as date'),
            DB::raw('TIME(audit_logs.created_at) as time')
        )
        ->get();
    
    echo "Found " . $auditLogs->count() . " audit log entries\n\n";
    
    foreach ($auditLogs as $log) {
        $status = $log->date === '2026-10-12' ? '✅' : '⚠️';
        printf("%s %-30s %-10s %s %s\n", 
            $status,
            substr($log->name, 0, 30),
            $log->action,
            $log->date,
            $log->time
        );
    }
}

echo "\n==================================================\n";
echo "All Renters Summary:\n";
echo "==================================================\n";

$allRenters = DB::table('users')
    ->where('role', 'renter')
    ->selectRaw('COUNT(*) as total')
    ->first();

echo "Total renter accounts in database: {$allRenters->total}\n";

echo "==================================================\n";
