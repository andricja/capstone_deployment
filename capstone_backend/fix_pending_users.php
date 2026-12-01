<?php
/**
 * Quick fix script to clean up pending Google auth users
 * Run with: php fix_pending_users.php
 */

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;

echo "🔍 Finding users with pending Google verification...\n\n";

$pendingUsers = User::whereNotNull('pending_google_id')
    ->orWhereNotNull('google_login_code')
    ->get();

if ($pendingUsers->isEmpty()) {
    echo "✅ No pending Google verifications found.\n";
    exit(0);
}

echo "Found {$pendingUsers->count()} user(s) with pending verification:\n\n";

foreach ($pendingUsers as $user) {
    echo "📧 {$user->email}\n";
    echo "   Role: {$user->role}\n";
    echo "   Status: {$user->account_status}\n";
    echo "   Has pending Google ID: " . ($user->pending_google_id ? 'Yes' : 'No') . "\n";
    echo "   Has verification code: " . ($user->google_login_code ? 'Yes' : 'No') . "\n";
    echo "\n";
}

echo "❓ What would you like to do?\n";
echo "1. Clear all pending verifications (users can try again)\n";
echo "2. Delete all users with pending verifications\n";
echo "3. Cancel\n";
echo "\nEnter choice (1-3): ";

$choice = trim(fgets(STDIN));

switch ($choice) {
    case '1':
        echo "\n🧹 Clearing pending verifications...\n";
        foreach ($pendingUsers as $user) {
            $user->update([
                'google_login_code' => null,
                'google_code_expires_at' => null,
                'pending_google_id' => null,
            ]);
            echo "✅ Cleared: {$user->email}\n";
        }
        echo "\n✅ Done! Users can now try logging in again with Google.\n";
        break;
        
    case '2':
        echo "\n⚠️  Are you sure? This will DELETE these users! Type 'yes' to confirm: ";
        $confirm = trim(fgets(STDIN));
        if (strtolower($confirm) === 'yes') {
            foreach ($pendingUsers as $user) {
                echo "🗑️  Deleting: {$user->email}\n";
                $user->delete();
            }
            echo "\n✅ Done! Users deleted.\n";
        } else {
            echo "❌ Cancelled.\n";
        }
        break;
        
    case '3':
        echo "❌ Cancelled.\n";
        break;
        
    default:
        echo "❌ Invalid choice.\n";
}
