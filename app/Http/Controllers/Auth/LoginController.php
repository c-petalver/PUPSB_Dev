<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\CentralizedAuditLog;

class LoginController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');
        if (Auth::guard('admin')->attempt($credentials)) {
            // Audit log for Login
            CentralizedAuditLog::logEvent(
                'admin',
                'LOGIN',
                null,
                null,
                Auth::guard('admin')->id()
            );
            // ...existing code (redirect, etc.)...
        }
        // ...existing code (failed login, etc.)...
    }

    public function logout(Request $request)
    {
        $adminId = Auth::guard('admin')->id();
        Auth::guard('admin')->logout();

        // Audit log for Logout
        CentralizedAuditLog::logEvent(
            'admin',
            'LOGOUT',
            null,
            null,
            $adminId
        );

        // ...existing code (redirect, etc.)...
    }

    // ...existing code...
}