<?php
/**
 * Export All Owners and Renters
 */

require __DIR__ . '/capstone_backend/vendor/autoload.php';

$app = require_once __DIR__ . '/capstone_backend/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;

echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
echo "   ALL USERS IN DATABASE (laravel_clone)\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";

// Get all owners
$owners = User::where('role', 'owner')
    ->orderBy('id', 'asc')
    ->get(['id', 'name', 'email', 'created_at']);

// Get all renters
$renters = User::where('role', 'renter')
    ->orderBy('id', 'asc')
    ->get(['id', 'name', 'email', 'created_at']);

echo "🚜 ALL OWNERS ({$owners->count()} total):\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
echo sprintf("%-4s | %-35s | %-40s | %s\n", "ID", "Name", "Email", "Registered");
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";

foreach ($owners as $owner) {
    echo sprintf("%-4d | %-35s | %-40s | %s\n", 
        $owner->id, 
        substr($owner->name, 0, 35),
        substr($owner->email, 0, 40),
        $owner->created_at->format('Y-m-d')
    );
}

echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";

echo "👥 ALL RENTERS ({$renters->count()} total):\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
echo sprintf("%-4s | %-35s | %-40s | %s\n", "ID", "Name", "Email", "Registered");
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";

foreach ($renters as $renter) {
    echo sprintf("%-4d | %-35s | %-40s | %s\n", 
        $renter->id, 
        substr($renter->name, 0, 35),
        substr($renter->email, 0, 40),
        $renter->created_at->format('Y-m-d')
    );
}

echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";

// Export to text files
$ownersFile = __DIR__ . '/OWNERS_LIST.txt';
$rentersFile = __DIR__ . '/RENTERS_LIST.txt';

$ownersContent = "OWNERS LIST\n";
$ownersContent .= "Total: {$owners->count()}\n";
$ownersContent .= "Generated: " . date('Y-m-d H:i:s') . "\n\n";
$ownersContent .= "ID | Name | Email | Registered\n";
$ownersContent .= str_repeat("-", 120) . "\n";

foreach ($owners as $owner) {
    $ownersContent .= "{$owner->id} | {$owner->name} | {$owner->email} | {$owner->created_at->format('Y-m-d')}\n";
}

file_put_contents($ownersFile, $ownersContent);

$rentersContent = "RENTERS LIST\n";
$rentersContent .= "Total: {$renters->count()}\n";
$rentersContent .= "Generated: " . date('Y-m-d H:i:s') . "\n\n";
$rentersContent .= "ID | Name | Email | Registered\n";
$rentersContent .= str_repeat("-", 120) . "\n";

foreach ($renters as $renter) {
    $rentersContent .= "{$renter->id} | {$renter->name} | {$renter->email} | {$renter->created_at->format('Y-m-d')}\n";
}

file_put_contents($rentersFile, $rentersContent);

echo "📄 FILES EXPORTED:\n";
echo "   • {$ownersFile}\n";
echo "   • {$rentersFile}\n\n";

echo "✅ Export complete!\n";
