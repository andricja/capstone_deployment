<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

echo "==================================================\n";
echo "CHECKING EXACT DATABASE TIMES\n";
echo "==================================================\n\n";

// Get CREATE logs with exact timestamps
$logs = DB::select("
    SELECT 
        u.name,
        al.description,
        al.created_at,
        HOUR(al.created_at) as hour_24,
        DATE_FORMAT(al.created_at, '%h:%i %p') as time_12hr
    FROM audit_logs al
    JOIN users u ON al.user_id = u.id
    WHERE al.action = 'CREATE'
    AND u.role = 'owner'
    ORDER BY al.created_at DESC
    LIMIT 15
");

foreach ($logs as $log) {
    $pmStatus = $log->hour_24 >= 12 ? '❌ PM' : '✅ AM';
    echo "{$log->name}\n";
    echo "  {$log->description}\n";
    echo "  Database: {$log->created_at}\n";
    echo "  Hour (24h): {$log->hour_24}\n";
    echo "  Display: {$log->time_12hr} {$pmStatus}\n\n";
}

echo "==================================================\n";
