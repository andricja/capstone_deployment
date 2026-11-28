<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

$rental = DB::table('rental_requests as rr')
    ->join('equipment as eq', 'rr.equipment_id', '=', 'eq.id')
    ->where('rr.renter_id', 36)
    ->where('eq.id', 81)
    ->select('rr.*', 'eq.name as equipment_name')
    ->first();

if ($rental) {
    echo "Found rental:\n";
    echo "ID: {$rental->id}\n";
    echo "Equipment: {$rental->equipment_name}\n";
    echo "Start Date: {$rental->start_date}\n";
    echo "End Date: {$rental->end_date}\n";
    echo "Created At: {$rental->created_at}\n";
} else {
    echo "No rental found for Beatrez Perez with John Harvester 1\n";
}
