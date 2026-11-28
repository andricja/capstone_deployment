<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

// Get some CREATE logs
$logs = DB::table('audit_logs')
    ->where('action', 'CREATE')
    ->whereIn('user_id', DB::table('users')->where('role', 'owner')->pluck('id'))
    ->join('users', 'audit_logs.user_id', '=', 'users.id')
    ->select('audit_logs.created_at', 'users.name', 'audit_logs.description')
    ->orderBy('audit_logs.created_at', 'desc')
    ->limit(10)
    ->get();

foreach ($logs as $log) {
    echo $log->name . ": " . $log->created_at . " - " . $log->description . "\n";
}
