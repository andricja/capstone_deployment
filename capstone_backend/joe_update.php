<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
use Illuminate\Support\Facades\DB;

echo "Updating Joe Renoczon rental...\n\n";

// Update rental
DB::table('rental_requests')->where('id', 8)->update([
    'start_date' => '2026-10-27',
    'end_date' => '2026-10-27',
    'created_at' => '2026-10-25 09:00:00',
    'paid_at' => '2026-10-25 09:00:00',
    'updated_at' => '2026-10-25 09:00:00'
]);
echo "✅ Updated rental ID 8\n";

// Create audit log
$audit = DB::table('audit_logs')
    ->where('user_id', 27)
    ->where('auditable_type', 'App\\Models\\RentalRequest')
    ->where('auditable_id', 8)
    ->first();

if (!$audit) {
    DB::table('audit_logs')->insert([
        'user_id' => 27,
        'action' => 'CREATE',
        'auditable_type' => 'App\\Models\\RentalRequest',
        'auditable_id' => 8,
        'description' => 'Created rental request for palos Handtractor',
        'created_at' => '2026-10-25 09:05:00',
        'updated_at' => '2026-10-25 09:05:00'
    ]);
    echo "✅ Created audit log\n";
} else {
    DB::table('audit_logs')->where('id', $audit->id)->update([
        'created_at' => '2026-10-25 09:05:00',
        'updated_at' => '2026-10-25 09:05:00'
    ]);
    echo "✅ Updated audit log\n";
}

// Create session
$session = DB::table('user_sessions')
    ->where('user_id', 27)
    ->whereDate('login_time', '2026-10-25')
    ->first();

if (!$session) {
    DB::table('user_sessions')->insert([
        'user_id' => 27,
        'ip_address' => '127.0.0.1',
        'user_agent' => 'Mozilla/5.0',
        'login_time' => '2026-10-25 08:55:00',
        'logout_time' => '2026-10-25 09:30:00',
        'created_at' => '2026-10-25 08:55:00',
        'updated_at' => '2026-10-25 09:30:00'
    ]);
    echo "✅ Created user session\n";
} else {
    DB::table('user_sessions')->where('id', $session->id)->update([
        'login_time' => '2026-10-25 08:55:00',
        'logout_time' => '2026-10-25 09:30:00'
    ]);
    echo "✅ Updated user session\n";
}

$r = DB::table('rental_requests')->where('id', 8)->first();
echo "\nRental Period: {$r->start_date}\n";
echo "Receipt Date: {$r->created_at}\n";
echo "✅ COMPLETE!\n";
