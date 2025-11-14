<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin; // Ensure this is imported

class SuperAdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $admin = Auth::guard('admin')->user();

        // Check if $admin is an instance of Admin (so it has hasPermission)
        if ($admin instanceof Admin && $admin->hasPermission('RolesAccess')) {
            return $next($request);
        }
        
        return redirect()->route('admin.dashboard')
                         ->with('error', 'Access Denied!');
    }
}
