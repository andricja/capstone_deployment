<?php
/**
 * Verify All User Registrations
 */

require __DIR__ . '/capstone_backend/vendor/autoload.php';

$app = require_once __DIR__ . '/capstone_backend/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;

echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
echo "   FERMS USER REGISTRATION SUMMARY\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";

// Get counts by role
$totalOwners = User::where('role', 'owner')->count();
$totalRenters = User::where('role', 'renter')->count();
$totalAdmins = User::where('role', 'admin')->count();
$totalUsers = $totalOwners + $totalRenters + $totalAdmins;

// Get Oct 12 counts
$oct12Owners = User::where('role', 'owner')
    ->where('created_at', '2026-10-12 09:30:00')
    ->count();
    
$oct12Renters = User::where('role', 'renter')
    ->where('created_at', '2026-10-12 09:30:00')
    ->count();

echo "📊 SYSTEM-WIDE STATISTICS:\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
echo "   🚜 Total Owners:  {$totalOwners}\n";
echo "   👥 Total Renters: {$totalRenters}\n";
echo "   🔐 Total Admins:  {$totalAdmins}\n";
echo "   📊 TOTAL USERS:   {$totalUsers}\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";

echo "📅 OCTOBER 12, 2026 REGISTRATIONS:\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
echo "   🚜 Owners:  {$oct12Owners}\n";
echo "   👥 Renters: {$oct12Renters}\n";
echo "   📊 Total:   " . ($oct12Owners + $oct12Renters) . "\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";

// Get latest owners
$latestOwners = User::where('role', 'owner')
    ->where('created_at', '2026-10-12 09:30:00')
    ->orderBy('id', 'asc')
    ->get();

if ($latestOwners->count() > 0) {
    echo "🚜 OWNERS REGISTERED ON OCTOBER 12, 2026:\n";
    echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
    echo sprintf("%-4s | %-35s | %s\n", "ID", "Name", "Email");
    echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
    
    foreach ($latestOwners as $user) {
        echo sprintf("%-4d | %-35s | %s\n", 
            $user->id, 
            substr($user->name, 0, 35),
            $user->email
        );
    }
    
    echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";
}

echo "🔑 DEFAULT PASSWORD FOR ALL USERS: password123\n";
echo "⚠️  All users should change their password after first login!\n\n";

echo "🚜 OWNER CAPABILITIES:\n";
echo "   ✅ List equipment for rent\n";
echo "   ✅ Manage equipment inventory\n";
echo "   ✅ Approve/reject rental requests\n";
echo "   ✅ Configure GCash payment settings\n";
echo "   ✅ Track revenue and statistics\n\n";

echo "👥 RENTER CAPABILITIES:\n";
echo "   ✅ Browse available equipment\n";
echo "   ✅ Submit rental requests\n";
echo "   ✅ Upload payment proofs\n";
echo "   ✅ Track rental history\n\n";

echo "✅ Verification complete!\n";
