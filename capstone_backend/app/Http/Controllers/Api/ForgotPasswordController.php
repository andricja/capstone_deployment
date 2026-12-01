<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Helpers\DynamicMailer;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rules\Password;

class ForgotPasswordController extends Controller
{
    /**
     * Send password reset code via Email
     */
    public function sendResetCode(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'exists:users,email'],
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (!$user) {
            return response()->json(['message' => 'User not found.'], 404);
        }

        // Check if user is active
        if ($user->account_status !== 'approved') {
            return response()->json([
                'message' => 'Your account is not active. Please contact support.'
            ], 403);
        }

        // Generate 6-digit code
        $code = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        // Update user with reset code
        $user->update([
            'password_reset_code' => $code,
            'password_reset_code_expires_at' => now()->addMinutes(15),
        ]);

        // Send verification email
        try {
            DynamicMailer::send(
                new \App\Mail\PasswordResetCode($user->name, $code),
                $user->email
            );
        } catch (\Throwable $e) {
            Log::error('Password reset email failed: ' . $e->getMessage());
            return response()->json([
                'message' => 'Failed to send verification email. Please try again or contact support.',
            ], 500);
        }

        Log::info("Password Reset Code sent to {$user->email}");

        return response()->json([
            'message' => 'Password reset code has been sent to your email.',
            'email' => $user->email,
        ]);
    }

    /**
     * Verify the reset code
     */
    public function verifyResetCode(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'code' => ['required', 'string', 'size:6'],
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (!$user) {
            return response()->json(['message' => 'User not found.'], 404);
        }

        if (!$user->password_reset_code) {
            return response()->json(['message' => 'No reset code found. Please request a new one.'], 422);
        }

        if ($user->password_reset_code !== $validated['code']) {
            return response()->json(['message' => 'Invalid reset code.'], 422);
        }

        if ($user->password_reset_code_expires_at && $user->password_reset_code_expires_at->isPast()) {
            return response()->json(['message' => 'Reset code has expired. Please request a new one.'], 422);
        }

        return response()->json([
            'message' => 'Code verified successfully.',
            'email' => $user->email,
        ]);
    }

    /**
     * Reset password with verified code
     */
    public function resetPassword(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'code' => ['required', 'string', 'size:6'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (!$user) {
            return response()->json(['message' => 'User not found.'], 404);
        }

        if (!$user->password_reset_code) {
            return response()->json(['message' => 'No reset code found. Please request a new one.'], 422);
        }

        if ($user->password_reset_code !== $validated['code']) {
            return response()->json(['message' => 'Invalid reset code.'], 422);
        }

        if ($user->password_reset_code_expires_at && $user->password_reset_code_expires_at->isPast()) {
            return response()->json(['message' => 'Reset code has expired. Please request a new one.'], 422);
        }

        // Update password and clear reset code
        $user->update([
            'password' => Hash::make($validated['password']),
            'password_reset_code' => null,
            'password_reset_code_expires_at' => null,
        ]);

        Log::info("Password reset successful for user: {$user->email}");

        return response()->json([
            'message' => 'Password has been reset successfully. You can now login with your new password.',
        ]);
    }
}
