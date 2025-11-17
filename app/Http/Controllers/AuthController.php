<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use App\Models\Admin;
use App\Models\TwoFactorCode;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\ResetPasswordMail;
use App\Mail\TwoFactorCodeMail;
use App\Services\DeviceDetectionService;

class AuthController extends Controller
{
    /**
     * Show the login form with a random background.
     */
    public function showLoginForm()
    {
        $backgrounds = [
            'login-bg1.jpg',
            'login-bg2.jpg',
            'login-bg3.jpg',
        ];
        
        $randomBg = $backgrounds[array_rand($backgrounds)];

        return view('login.login', compact('randomBg'));
    }

    /**
     * Handle the login submission.
     */
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|string',
            'password' => 'required|string',
        ]);

        // Use hashed password check for login
        $admin = Admin::with('roles.permissions')
            ->where('email', $request->email)
            ->first();

        if ($admin) {
            try {
                $passwordValid = \Illuminate\Support\Facades\Hash::check($request->password, $admin->password);
            } catch (\Exception $e) {
                // If password is not hashed (old account), fallback to plain text comparison
                $passwordValid = $request->password === $admin->password;
            }
            
            if ($passwordValid) {
                // Check if 2FA is enabled for this admin
                if ($admin->hasTwoFactorEnabled()) {
                    // Store admin ID in session temporarily
                    Session::put('2fa_admin_id', $admin->admin_id);
                    Session::put('2fa_login_time', now());
                    
                    // Generate and send 2FA code
                    $twoFactorCode = TwoFactorCode::createForAdmin($admin->admin_id, $request);
                    
                    try {
                        Mail::to($admin->email)->send(new TwoFactorCodeMail(
                            $admin, 
                            $twoFactorCode, 
                            $request->ip(), 
                            $request->userAgent()
                        ));
                        
                        return redirect()->route('2fa.verify')
                            ->with('status', 'A verification code has been sent to your email address.');
                    } catch (\Exception $e) {
                        Log::error('2FA email failed: ' . $e->getMessage());
                        return redirect()->back()->withErrors(['2fa' => 'Failed to send verification code. Please try again.']);
                    }
                } else {
                    // 2FA not enabled, check device verification
                    return $this->handleDeviceVerificationAndLogin($admin, $request);
                }
            }
        }
        
        return redirect()->back()->withErrors(['Invalid email or password.']);
    }

    /**
     * Complete the login process after successful authentication
     */
    private function completeLogin(Admin $admin)
    {
        Log::info('Starting completeLogin process', ['admin_id' => $admin->admin_id]);
        
        // Log the admin in using the admin guard
        Auth::guard('admin')->login($admin);
        
        Log::info('Admin logged in with guard', [
            'admin_id' => $admin->admin_id,
            'authenticated' => Auth::guard('admin')->check()
        ]);

        // Set session data
        Session::put('admin_id', $admin->admin_id);
        Session::put('email', $admin->email);
        Session::put('admin_first_name', $admin->first_name);
        
        $firstRole = $admin->roles->first();
        $roleType = 'User';
        if ($firstRole && $firstRole->role_type === 'SuperAdmin') {
            Session::put('admin_role', 'SuperAdmin');
            $roleType = 'SuperAdmin';
        } else {
            Session::put('admin_role', 'User');
        }

        // Generate JWT token for API authentication (optional)
        try {
            $jwtService = app(\App\Services\JWTService::class);
            $tokenData = $jwtService->generateToken(
                userId: $admin->admin_id,
                userType: 'admin',
                additionalClaims: [
                    'email' => $admin->email,
                    'role' => $roleType,
                    'ip' => request()->ip(),
                ]
            );
            
            // Store token in session for API use
            Session::put('jwt_token', $tokenData['token']);
            Session::put('jwt_token_id', $tokenData['token_id']);
            
            Log::info('JWT token generated', [
                'token_id' => $tokenData['token_id'],
                'admin_id' => $admin->admin_id
            ]);
        } catch (\Exception $e) {
            Log::warning('Failed to generate JWT token', [
                'error' => $e->getMessage(),
                'admin_id' => $admin->admin_id
            ]);
        }

        // Clear any 2FA session data
        Session::forget(['2fa_admin_id', '2fa_login_time']);
        
        // Force session save
        Session::save();
        
        // Log the successful login to audit
        \App\Models\CentralizedAuditLog::logLogin($admin->admin_id);
        
        Log::info('Session data set and saved', [
            'admin_id' => Session::get('admin_id'),
            'admin_role' => Session::get('admin_role'),
            'session_id' => Session::getId()
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Logged in successfully!');
    }

    /**
     * Handle device verification and login process
     */
    private function handleDeviceVerificationAndLogin(Admin $admin, Request $request)
    {
        // Check if the current device is trusted
        if (DeviceDetectionService::isDeviceTrusted($admin->admin_id, $request)) {
            // Device is trusted, proceed with login
            return $this->completeLogin($admin);
        }

        // Device is not trusted, but since 2FA is already verified, 
        // we'll automatically trust this device and complete login
        // Then send a notification email about the new trusted device
        $deviceTrusted = DeviceDetectionService::trustCurrentDevice($admin->admin_id, $request);

        if ($deviceTrusted) {
            // Send notification email about new trusted device (non-blocking)
            try {
                DeviceDetectionService::sendNewDeviceNotification($admin->admin_id, $request);
            } catch (\Exception $e) {
                Log::warning('Failed to send new device notification', [
                    'admin_id' => $admin->admin_id,
                    'error' => $e->getMessage()
                ]);
            }

            // Complete login immediately since 2FA was successful
            return $this->completeLogin($admin);
        } else {
            Log::error('Failed to trust device after successful 2FA', [
                'admin_id' => $admin->admin_id,
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
            
            // Fallback: still complete login but warn about device trust failure
            return $this->completeLogin($admin);
        }
    }

    /**
     * Show the 2FA verification form
     */
    public function show2FAForm()
    {
        // Check if we have a pending 2FA verification
        if (!Session::has('2fa_admin_id')) {
            return redirect()->route('login')->withErrors(['Please log in first.']);
        }

        // Check if 2FA session hasn't expired (10 minutes)
        $loginTime = Session::get('2fa_login_time');
        if (!$loginTime || now()->diffInMinutes($loginTime) > 10) {
            Session::forget(['2fa_admin_id', '2fa_login_time']);
            return redirect()->route('login')->withErrors(['Your session has expired. Please log in again.']);
        }

        $adminId = Session::get('2fa_admin_id');
        $admin = Admin::find($adminId);
        
        if (!$admin) {
            Session::forget(['2fa_admin_id', '2fa_login_time']);
            return redirect()->route('login')->withErrors(['Invalid session. Please log in again.']);
        }

        // Check if there's a pending verification code
        $latestCode = TwoFactorCode::getLatestForAdmin($adminId);
        $expiresIn = $latestCode ? $latestCode->getMinutesUntilExpiration() : 0;

        return view('auth.two-factor', compact('admin', 'expiresIn'));
    }

    /**
     * Verify the 2FA code
     */
    public function verify2FA(Request $request)
    {
        $request->validate([
            'code' => 'required|string|size:6',
        ]);

        $adminId = Session::get('2fa_admin_id');
        if (!$adminId) {
            Log::warning('2FA verification failed: No admin_id in session');
            return redirect()->route('login')->withErrors(['Please log in first.']);
        }

        $admin = Admin::find($adminId);
        if (!$admin) {
            Log::warning('2FA verification failed: Admin not found', ['admin_id' => $adminId]);
            return redirect()->route('login')->withErrors(['Invalid session. Please log in again.']);
        }

        Log::info('2FA verification attempt', [
            'admin_id' => $adminId,
            'code' => $request->code,
            'admin_email' => $admin->email
        ]);

        // Check if code is correct
        if (TwoFactorCode::verifyCode($adminId, $request->code)) {
            Log::info('2FA verification successful', ['admin_id' => $adminId]);
            // Code is correct, now check device verification
            return $this->handleDeviceVerificationAndLogin($admin, $request);
        }

        // Check if it's a backup code
        if ($admin->useBackupCode($request->code)) {
            Log::info('2FA backup code used successfully', ['admin_id' => $adminId]);
            // Backup code is correct, now check device verification
            return $this->handleDeviceVerificationAndLogin($admin, $request);
        }

        Log::warning('2FA verification failed: Invalid code', [
            'admin_id' => $adminId,
            'code' => $request->code
        ]);

        return redirect()->back()
            ->withErrors(['code' => 'Invalid verification code. Please try again.'])
            ->withInput();
    }

    /**
     * Resend 2FA code
     */
    public function resend2FACode(Request $request)
    {
        $adminId = Session::get('2fa_admin_id');
        if (!$adminId) {
            return redirect()->route('login')->withErrors(['Please log in first.']);
        }

        $admin = Admin::find($adminId);
        if (!$admin) {
            return redirect()->route('login')->withErrors(['Invalid session. Please log in again.']);
        }

        // Check rate limiting (only allow resend every 2 minutes)
        $latestCode = TwoFactorCode::getLatestForAdmin($adminId);
        if ($latestCode) {
            $secondsSinceCreated = now()->diffInSeconds($latestCode->created_at);
            $waitSeconds = max(0, 120 - $secondsSinceCreated); // 2 minutes = 120 seconds
            if ($waitSeconds > 0) {
                return redirect()->back()->with(['wait_seconds' => $waitSeconds]);
            }
        }

        // Generate and send new code
        $twoFactorCode = TwoFactorCode::createForAdmin($adminId, $request);
        
        try {
            Mail::to($admin->email)->send(new TwoFactorCodeMail(
                $admin, 
                $twoFactorCode, 
                $request->ip(), 
                $request->userAgent()
            ));
            
            return redirect()->back()->with('status', 'A new verification code has been sent to your email.');
        } catch (\Exception $e) {
            Log::error('2FA resend failed: ' . $e->getMessage());
            return redirect()->back()->withErrors(['code' => 'Failed to send verification code. Please try again.']);
        }
    }
    
    /**
     * Handle logout.
     */
    public function logout(Request $request)
    {
        $adminId = Auth::guard('admin')->id();
        
        // Revoke JWT token if exists
        $jwtToken = Session::get('jwt_token');
        if ($jwtToken) {
            try {
                $jwtService = app(\App\Services\JWTService::class);
                $jwtService->revokeToken(
                    token: $jwtToken,
                    reason: 'User logout',
                    revokedBy: $adminId ? 'admin_' . $adminId : null
                );
                
                Log::info('JWT token revoked on logout', [
                    'admin_id' => $adminId,
                    'token_id' => Session::get('jwt_token_id')
                ]);
            } catch (\Exception $e) {
                Log::warning('Failed to revoke JWT token on logout', [
                    'error' => $e->getMessage(),
                    'admin_id' => $adminId
                ]);
            }
        }
        
        // Log the logout event before clearing session
        if ($adminId) {
            \App\Models\CentralizedAuditLog::logLogout($adminId);
        }
        
        Auth::guard('admin')->logout();
        Session::flush();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('status', 'You have been successfully logged out.');
    }

    public function showForgotPasswordForm()
    {
        return view('auth.forgot-password');
    }

    /**
     * Clean up expired password reset tokens
     */
    private function cleanupExpiredTokens()
    {
        DB::table('password_resets')
            ->where('created_at', '<', now()->subMinutes(15))
            ->delete();
    }

    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:admin,email'
        ], [
            'email.exists' => 'We could not find a user with that email address.'
        ]);

        // Clean up expired tokens first
        $this->cleanupExpiredTokens();

        // Check for recent reset attempts (throttling)
        $recentReset = DB::table('password_resets')
            ->where('email', $request->email)
            ->where('created_at', '>', now()->subMinutes(1))
            ->first();

        if ($recentReset) {
            return back()->withErrors(['email' => 'Please wait before requesting another password reset.']);
        }

        // Generate unique token
        $token = Str::random(64);
        
        // Remove any existing tokens for this email
        DB::table('password_resets')->where('email', $request->email)->delete();
        
        // Store new token in password_resets table (store plain token, not hashed)
        DB::table('password_resets')->insert([
            'email' => $request->email,
            'token' => Hash::make($token), // Hash for security but verify differently
            'created_at' => now()
        ]);

        try {
            // Send reset link email using Mailable class for better structure
            Mail::to($request->email)->send(new ResetPasswordMail($token, $request->email));
            
            return back()->with('status', 'Password reset link sent successfully! Please check your email.');
        } catch (\Exception $e) {
            // Log the error for debugging
            Log::error('Password reset email failed: ' . $e->getMessage());
            
            // Clean up the token since email failed
            DB::table('password_resets')->where('email', $request->email)->delete();
            
            return back()->withErrors(['email' => 'Failed to send password reset email. Please try again later.']);
        }
    }

    // Show reset password form
    public function showResetForm(Request $request, $token)
    {
        // Clean up expired tokens
        $this->cleanupExpiredTokens();
        
        // Check if token exists and is valid
        $resetRecord = DB::table('password_resets')
            ->where('created_at', '>', now()->subMinutes(15))
            ->first();

        if (!$resetRecord) {
            return redirect()->route('login')
                ->withErrors(['email' => 'This password reset token is invalid or has expired.']);
        }

        $email = $request->email ?? $resetRecord->email;
        
        return view('auth.reset-password', [
            'token' => $token, 
            'email' => $email
        ]);
    }

    // Handle reset password submission
    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email|exists:admin,email',
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).+$/'
            ],
        ], [
            'password.regex' => 'Password must contain at least one uppercase letter, one lowercase letter, and one number.',
            'email.exists' => 'We could not find a user with that email address.'
        ]);

        // Clean up expired tokens first
        $this->cleanupExpiredTokens();

        // Find the reset record
        $resetRecord = DB::table('password_resets')
            ->where('email', $request->email)
            ->where('created_at', '>', now()->subMinutes(15))
            ->first();

        if (!$resetRecord) {
            return back()->withErrors(['email' => 'This password reset token is invalid or has expired.']);
        }

        // Verify the token (we need to check all possible tokens for this email since we hash them)
        $validToken = false;
        $allResetRecords = DB::table('password_resets')
            ->where('email', $request->email)
            ->where('created_at', '>', now()->subMinutes(15))
            ->get();

        foreach ($allResetRecords as $record) {
            if (Hash::check($request->token, $record->token)) {
                $validToken = true;
                break;
            }
        }

        if (!$validToken) {
            return back()->withErrors(['email' => 'This password reset token is invalid.']);
        }

        // Find the admin user
        $admin = Admin::where('email', $request->email)->first();
        
        if (!$admin) {
            return back()->withErrors(['email' => 'We could not find a user with that email address.']);
        }

        // Check if the new password is the same as the current password
        if (Hash::check($request->password, $admin->password)) {
            return back()->withErrors(['password' => 'Your new password cannot be the same as your current password. Please choose a different password.'])->withInput();
        }

        try {
            // Update the password
            $admin->password = Hash::make($request->password);
            $admin->save();

            // Delete all password reset tokens for this email
            DB::table('password_resets')->where('email', $request->email)->delete();

            // Log the password reset for security audit
            Log::info('Password reset completed', [
                'email' => $request->email,
                'admin_id' => $admin->admin_id,
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent()
            ]);

            return redirect()->route('login')->with('status', 'Password reset successfully! You can now login with your new password.');
        } catch (\Exception $e) {
            Log::error('Password reset failed: ' . $e->getMessage(), [
                'email' => $request->email,
                'ip' => $request->ip()
            ]);
            
            return back()->withErrors(['email' => 'An error occurred while resetting your password. Please try again.']);
        }
    }
}
