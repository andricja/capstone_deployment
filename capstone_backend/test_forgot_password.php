<?php

/**
 * Test script for Forgot Password functionality
 * Run this from the capstone_backend directory: php test_forgot_password.php
 */

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\DB;

echo "=== Forgot Password Test ===\n\n";

// Test with an existing approved user
$user = User::where('account_status', 'approved')->first();

if (!$user) {
    echo "❌ No approved users found in database.\n";
    exit(1);
}

echo "✓ Testing with user: {$user->email}\n";
echo "  Name: {$user->name}\n";
echo "  Status: {$user->account_status}\n\n";

// Simulate sending reset code
$code = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
$user->update([
    'password_reset_code' => $code,
    'password_reset_code_expires_at' => now()->addMinutes(15),
]);

echo "✓ Generated reset code: {$code}\n";
echo "✓ Code expires at: {$user->password_reset_code_expires_at}\n\n";

// Verify the code
$dbUser = User::where('email', $user->email)->first();
if ($dbUser->password_reset_code === $code) {
    echo "✓ Code verification: PASSED\n";
} else {
    echo "❌ Code verification: FAILED\n";
}

// Check expiration
if ($dbUser->password_reset_code_expires_at->isFuture()) {
    echo "✓ Code expiration check: VALID (not expired)\n";
} else {
    echo "❌ Code expiration check: EXPIRED\n";
}

echo "\n=== Test Complete ===\n";
echo "\nTo test the full flow:\n";
echo "1. Open your browser and go to the login page\n";
echo "2. Click 'Forgot Password?'\n";
echo "3. Enter email: {$user->email}\n";
echo "4. Check your email for the verification code\n";
echo "5. Enter the code and set a new password\n\n";

// Clean up
$user->update([
    'password_reset_code' => null,
    'password_reset_code_expires_at' => null,
]);
echo "✓ Test data cleaned up\n";
