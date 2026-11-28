<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
use Illuminate\Support\Facades\DB;

echo "Fixing Rico Handtractor rental for Rejie Dudas...\n\n";

// Update all fields for Rico Handtractor rental
DB::table('rental_requests')->where('id', 19)->update([
    'start_date' => '2026-11-05',
    'end_date' => '2026-11-05',
    'created_at' => '2026-11-04 09:00:00',
    'paid_at' => '2026-11-04 09:00:00',
    'updated_at' => '2026-11-04 09:00:00'
]);

echo "✅ Updated Rico Handtractor (Rental ID: 19)\n";
echo "   Start Date: 2026-11-05\n";
echo "   End Date: 2026-11-05\n";
echo "   Created At: 2026-11-04 09:00:00\n";
echo "   Paid At: 2026-11-04 09:00:00\n\n";

// Update audit log
$audit = DB::table('audit_logs')
    ->where('user_id', 50)
    ->where('auditable_type', 'App\\Models\\RentalRequest')
    ->where('auditable_id', 19)
    ->first();

if ($audit) {
    DB::table('audit_logs')->where('id', $audit->id)->update([
        'created_at' => '2026-11-04 09:05:00',
        'updated_at' => '2026-11-04 09:05:00'
    ]);
    echo "✅ Updated audit log\n";
} else {
    DB::table('audit_logs')->insert([
        'user_id' => 50,
        'action' => 'CREATE',
        'auditable_type' => 'App\\Models\\RentalRequest',
        'auditable_id' => 19,
        'description' => 'Created rental request for Rico Handtractor',
        'created_at' => '2026-11-04 09:05:00',
        'updated_at' => '2026-11-04 09:05:00'
    ]);
    echo "✅ Created audit log\n";
}

// Verify
$rental = DB::table('rental_requests')->where('id', 19)->first();
echo "\nVerification:\n";
echo "  Start: {$rental->start_date}\n";
echo "  Created: {$rental->created_at}\n";
echo "\n✅ COMPLETE!\n";
