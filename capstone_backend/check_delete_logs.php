<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

$deleteCount = DB::table('audit_logs')->where('action', 'DELETE')->count();
$totalCount = DB::table('audit_logs')->count();

echo "DELETE action logs: {$deleteCount}\n";
echo "Total audit logs: {$totalCount}\n";

if ($deleteCount === 0) {
    echo "✅ SUCCESS - All DELETE logs removed!\n";
} else {
    echo "⚠️  {$deleteCount} DELETE logs still exist\n";
}
