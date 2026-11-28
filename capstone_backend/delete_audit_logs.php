<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

$before = DB::table('audit_logs')->where('action', 'DELETE')->count();
$deleted = DB::table('audit_logs')->where('action', 'DELETE')->delete();
$after = DB::table('audit_logs')->count();

echo "✅ Deleted {$deleted} DELETE action logs\n";
echo "📊 Remaining total logs: {$after}\n";
