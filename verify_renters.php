<?php
/**
 * Verify Renter Registration
 */

require __DIR__ . '/capstone_backend/vendor/autoload.php';

$app = require_once __DIR__ . '/capstone_backend/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;

echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
echo "   RENTER REGISTRATION VERIFICATION\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";

// Count renters by date
$oct12Renters = User::where('role', 'renter')
    ->where('created_at', '2026-10-12 09:30:00')
    ->get();

$allRenters = User::where('role', 'renter')->count();

echo "📊 STATISTICS:\n";
echo "   • Total Renters: {$allRenters}\n";
echo "   • Registered on Oct 12, 2026: " . $oct12Renters->count() . "\n\n";

if ($oct12Renters->count() > 0) {
    echo "👥 RENTERS REGISTERED ON OCTOBER 12, 2026:\n";
    echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
    echo sprintf("%-4s | %-30s | %s\n", "ID", "Name", "Email");
    echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
    
    foreach ($oct12Renters as $user) {
        echo sprintf("%-4d | %-30s | %s\n", 
            $user->id, 
            $user->name, 
            $user->email
        );
    }
    
    echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";
}

echo "🔑 DEFAULT PASSWORD: password123\n";
echo "⚠️  All users should change their password after first login!\n\n";

echo "✅ Verification complete!\n";
