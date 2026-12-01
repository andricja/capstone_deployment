<?php

namespace App\Http\Controllers\Api;

use App\Helpers\DynamicMailer;
use App\Http\Controllers\Controller;
use App\Mail\GoogleLoginVerificationCode;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;

class GoogleAuthController extends Controller
{
    /**
     * Redirect to Google OAuth
     */
    public function redirectToGoogle(Request $request)
    {
        try {
            // Get role and mode from request
            $role = $request->input('role', 'renter');
            $mode = $request->input('mode', 'login');
            
            // Generate a unique key for this OAuth attempt
            $oauthKey = 'google_oauth_' . uniqid() . '_' . time();
            
            // Store role and mode in cache for 10 minutes
            \Cache::put($oauthKey, [
                'role' => $role,
                'mode' => $mode,
            ], now()->addMinutes(10));
            
            // Pass the key as part of the state parameter
            $url = Socialite::driver('google')
                ->stateless()
                ->with(['state' => $oauthKey])
                ->redirect()
                ->getTargetUrl();

            return response()->json([
                'url' => $url
            ])->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
              ->header('Pragma', 'no-cache')
              ->header('Expires', '0');
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to generate Google auth URL',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Handle Google OAuth callback
     */
    public function handleGoogleCallback(Request $request)
    {
        try {
            // Get the oauth key from state parameter
            $oauthKey = $request->input('state');
            
            // Retrieve role and mode from cache
            $data = \Cache::get($oauthKey, ['mode' => 'login', 'role' => 'renter']);
            $mode = $data['mode'];
            $role = $data['role'];
            
            // Clear the cache entry
            \Cache::forget($oauthKey);
            
            // Get user info from Google
            $googleUser = Socialite::driver('google')->stateless()->user();

            // Check if user exists by email
            $user = User::where('email', $googleUser->email)->first();

            if ($user) {
                // EXISTING USER - Login directly without verification code
                
                // Update user's Google ID and avatar if not already set
                if (!$user->google_id) {
                    $user->google_id = $googleUser->id;
                }
                $user->avatar = $googleUser->avatar;
                $user->save();

                // Check account status before allowing login
                if ($user->role !== 'admin') {
                    if ($user->account_status === 'pending') {
                        $frontendUrl = config('app.frontend_url', env('FRONTEND_URL', 'http://localhost:5173'));
                        $errorUrl = $frontendUrl . '/auth/google/callback?error=verification_required&message=' . urlencode('Please verify your email first.');
                        return redirect($errorUrl);
                    }

                    if ($user->account_status === 'email_verified') {
                        $frontendUrl = config('app.frontend_url', env('FRONTEND_URL', 'http://localhost:5173'));
                        $errorUrl = $frontendUrl . '/auth/google/callback?error=pending_approval&message=' . urlencode('Your account is pending admin approval. You will receive an email once approved.');
                        return redirect($errorUrl);
                    }

                    if ($user->account_status === 'rejected') {
                        $frontendUrl = config('app.frontend_url', env('FRONTEND_URL', 'http://localhost:5173'));
                        $errorUrl = $frontendUrl . '/auth/google/callback?error=account_rejected&message=' . urlencode('Your account has been rejected. Please contact the administrator.');
                        return redirect($errorUrl);
                    }

                    if ($user->account_status !== 'approved') {
                        $frontendUrl = config('app.frontend_url', env('FRONTEND_URL', 'http://localhost:5173'));
                        $errorUrl = $frontendUrl . '/auth/google/callback?error=account_not_active&message=' . urlencode('Account not active.');
                        return redirect($errorUrl);
                    }
                }

                // Generate authentication token
                $token = $user->createToken('auth_token')->plainTextToken;

                // Prepare user data
                $userData = [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                    'avatar' => $user->avatar,
                    'email_verified_at' => $user->email_verified_at,
                ];

                // Build frontend callback URL with data
                $frontendUrl = config('app.frontend_url', env('FRONTEND_URL', 'http://localhost:5173'));
                $callbackUrl = $frontendUrl . '/auth/google/callback';
                
                // Encode data as query parameters
                $queryParams = http_build_query([
                    'success' => 'true',
                    'token' => $token,
                    'user' => json_encode($userData),
                ]);

                // Redirect to frontend callback - LOGIN SUCCESSFUL
                return redirect($callbackUrl . '?' . $queryParams);
                
            } else {
                // NEW USER - Registration requires email verification
                
                if ($mode === 'login') {
                    // Login mode - do NOT create new account
                    $frontendUrl = config('app.frontend_url', env('FRONTEND_URL', 'http://localhost:5173'));
                    $errorUrl = $frontendUrl . '/auth/google/callback?error=account_not_found&message=' . urlencode('No account found with this Google email. Please register first.');
                    return redirect($errorUrl);
                }
                
                // Register mode - create new user WITHOUT google_id yet
                $user = User::create([
                    'name' => $googleUser->name,
                    'email' => $googleUser->email,
                    'google_id' => null, // Don't link yet - wait for verification
                    'avatar' => $googleUser->avatar,
                    'role' => $role,
                    'email_verified_at' => null, // Not verified yet
                    'account_status' => 'pending', // All new users start as pending
                    'password' => null,
                ]);
                
                // Generate verification code for new user
                $verificationCode = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
                
                // Store verification code and pending Google ID
                $user->update([
                    'google_login_code' => $verificationCode,
                    'google_code_expires_at' => now()->addMinutes(10),
                    'pending_google_id' => $googleUser->id,
                ]);
                
                // Send verification email
                DynamicMailer::send(
                    new GoogleLoginVerificationCode($user->name, $verificationCode),
                    $user->email
                );
                
                // Redirect to frontend verification page
                $frontendUrl = config('app.frontend_url', env('FRONTEND_URL', 'http://localhost:5173'));
                $verificationUrl = $frontendUrl . '/auth/google/verify?email=' . urlencode($user->email) . '&message=' . urlencode('Welcome! A verification code has been sent to your email to complete registration.');
                return redirect($verificationUrl);
            }

        } catch (\Exception $e) {
            // Redirect to frontend with error
            $frontendUrl = config('app.frontend_url', env('FRONTEND_URL', 'http://localhost:5173'));
            $errorUrl = $frontendUrl . '/?error=google_auth_failed&message=' . urlencode($e->getMessage());
            return redirect($errorUrl);
        }
    }

    /**
     * Link Google account to existing user
     */
    public function linkGoogleAccount(Request $request)
    {
        try {
            $googleUser = Socialite::driver('google')->stateless()->user();
            $user = Auth::user();

            // Check if Google account is already linked to another user
            $existingUser = User::where('google_id', $googleUser->id)
                ->where('id', '!=', $user->id)
                ->first();

            if ($existingUser) {
                return response()->json([
                    'success' => false,
                    'message' => 'This Google account is already linked to another user',
                ], 400);
            }

            // Link Google account
            $user->update([
                'google_id' => $googleUser->id,
                'avatar' => $googleUser->avatar,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Google account linked successfully',
                'user' => $user,
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to link Google account',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Unlink Google account from user
     */
    public function unlinkGoogleAccount(Request $request)
    {
        try {
            $user = Auth::user();

            // Check if user has a password (so they can still log in)
            if (!$user->password) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot unlink Google account. Please set a password first.',
                ], 400);
            }

            $user->update([
                'google_id' => null,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Google account unlinked successfully',
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to unlink Google account',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Verify Google login with email code
     */
    public function verifyGoogleLogin(Request $request)
    {
        try {
            $request->validate([
                'email' => 'required|email',
                'code' => 'required|string|size:6',
            ]);

            $user = User::where('email', $request->email)->first();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not found',
                ], 404);
            }

            // Check if code exists and hasn't expired
            if (!$user->google_login_code || !$user->google_code_expires_at) {
                return response()->json([
                    'success' => false,
                    'message' => 'No verification code found. Please try logging in again.',
                ], 400);
            }

            if (now()->greaterThan($user->google_code_expires_at)) {
                // Clear expired code
                $user->update([
                    'google_login_code' => null,
                    'google_code_expires_at' => null,
                    'pending_google_id' => null,
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Verification code has expired. Please try logging in again.',
                ], 400);
            }

            // Verify the code
            if ($user->google_login_code !== $request->code) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid verification code',
                ], 400);
            }

            // Code is valid! Now process the verification
            
            // Update user with Google ID and clear verification code
            $user->google_id = $user->pending_google_id;
            $user->google_login_code = null;
            $user->google_code_expires_at = null;
            $user->pending_google_id = null;
            $user->email_verified_at = now();

            // Handle account status based on current status and role
            if ($user->account_status === 'pending') {
                // New user just verified email
                if ($user->role === 'renter') {
                    $user->account_status = 'approved'; // Auto-approve renters
                } elseif ($user->role === 'owner') {
                    $user->account_status = 'email_verified'; // Owners need admin approval
                }
            }
            // If already approved/email_verified/etc, keep that status
            
            $user->save();

            // Refresh user to get updated data
            $user->refresh();

            // Now check if user can login based on their final status
            if ($user->role !== 'admin') {
                if ($user->account_status === 'email_verified') {
                    return response()->json([
                        'success' => true,
                        'message' => 'Email verified! Your account is pending admin approval. You will be notified once approved.',
                        'requires_approval' => true,
                    ], 200);
                }

                if ($user->account_status === 'rejected') {
                    return response()->json([
                        'success' => false,
                        'message' => 'Your account has been rejected. Please contact the administrator.',
                    ], 403);
                }

                if ($user->account_status === 'pending') {
                    return response()->json([
                        'success' => false,
                        'message' => 'Your account is still pending. Please contact the administrator.',
                    ], 403);
                }

                if ($user->account_status !== 'approved') {
                    return response()->json([
                        'success' => false,
                        'message' => 'Account not active.',
                    ], 403);
                }
            }

            // User is approved! Generate token and login
            $token = $user->createToken('auth_token')->plainTextToken;

            // Prepare user data
            $userData = [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'avatar' => $user->avatar,
                'email_verified_at' => $user->email_verified_at,
            ];

            return response()->json([
                'success' => true,
                'message' => 'Login successful',
                'token' => $token,
                'user' => $userData,
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Verification failed',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Resend Google login verification code
     */
    public function resendGoogleVerification(Request $request)
    {
        try {
            $request->validate([
                'email' => 'required|email',
            ]);

            $user = User::where('email', $request->email)->first();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not found',
                ], 404);
            }

            // Check if there's a pending Google login
            if (!$user->pending_google_id) {
                return response()->json([
                    'success' => false,
                    'message' => 'No pending Google login found. Please try logging in again.',
                ], 400);
            }

            // Generate a new verification code
            $verificationCode = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
            
            // Update verification code and expiration
            $user->update([
                'google_login_code' => $verificationCode,
                'google_code_expires_at' => now()->addMinutes(10),
            ]);
            
            // Send verification email
            Mail::to($user->email)->send(
                new GoogleLoginVerificationCode($user->name, $verificationCode)
            );

            return response()->json([
                'success' => true,
                'message' => 'Verification code has been resent to your email',
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to resend verification code',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
