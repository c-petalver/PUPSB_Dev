<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin;

class CheckPermission
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string  $permission  The permission string (e.g., "File_Upload")
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next, string $permission)
    {
        // Use the "admin" guard to fetch the authenticated admin.
        $admin = Auth::guard('admin')->user();

        // If no user is found, stop further processing.
        if (!$admin) {
            abort(403, 'No admin is logged in.');
        }
        
        // Reload the admin from the database to get a full model instance 
        // (ensures that the hasPermission method is available).
        $admin = Admin::find($admin->admin_id);
        
        // Check if the authenticated object has the hasPermission method.
        if (!method_exists($admin, 'hasPermission')) {
            abort(403, 'Authenticated user (' . get_class($admin) . ') does not have the hasPermission method. Verify your guard and model configuration.');
        }
        
        // Check permission via the hasPermission method.
        if (!$admin->hasPermission($permission)) {
            abort(403, 'Unauthorized action.');
        }
        
        return $next($request);
    }
}
