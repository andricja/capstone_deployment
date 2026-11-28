<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

echo "==================================================\n";
echo "BEATREZ PEREZ RENTAL VERIFICATION\n";
echo "==================================================\n\n";

$rental = DB::table('rental_requests')
    ->where('id', 7)
    ->first();

echo "Rental Details:\n";
echo "  ID: {$rental->id}\n";
echo "  Start Date: {$rental->start_date}\n";
echo "  End Date: {$rental->end_date}\n";
echo "  Created At: {$rental->created_at}\n";
echo "  Paid At: " . ($rental->paid_at ?? 'NULL') . "\n";
echo "  Status: {$rental->status}\n";
echo "  Payment Status: {$rental->payment_status}\n\n";

$audit = DB::table('audit_logs')
    ->where('user_id', 36)
    ->where('table_name', 'rental_requests')
    ->where('record_id', 7)
    ->first();

if ($audit) {
    echo "Audit Log:\n";
    echo "  ID: {$audit->id}\n";
    echo "  Action: {$audit->action}\n";
    echo "  Created At: {$audit->created_at}\n\n";
} else {
    echo "Audit Log: Not found\n\n";
}

$session = DB::table('user_sessions')
    ->where('user_id', 36)
    ->whereDate('login_time', '2026-10-15')
    ->first();

if ($session) {
    echo "User Session:\n";
    echo "  ID: {$session->id}\n";
    echo "  Login Time: {$session->login_time}\n";
    echo "  Logout Time: " . ($session->logout_time ?? 'NULL') . "\n\n";
} else {
    echo "User Session: Not found for 10/15/2026\n\n";
}

echo "✅ Verification complete!\n";
