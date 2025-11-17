<?php
// app/Http/Controllers/RoleAssignmentController.php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\rolesModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class RoleAssignmentController extends Controller
{
    public function index()
    {
        // Allow access only if logged-in admin is a SuperAdmin
        if (Session::get('admin_role') !== 'SuperAdmin') {
            abort(403, 'Unauthorized action.');
        }

        $users = User::all();
        // Exclude the SuperAdmin role from assignment options
        $roles = rolesModel::where('role_type', '!=', 'SuperAdmin')->get();

        return view('admin.assign_roles', compact('users', 'roles'));
    }

    public function assignRole(Request $request)
    {
        // Allow access only if logged-in admin is a SuperAdmin
        if (Session::get('admin_role') !== 'SuperAdmin') {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'user_id'   => 'required|exists:users,id',
            'role_type' => 'required|exists:roles,role_type'
        ]);

        $user = User::find($request->user_id);
        // Assign the selected role to the user (assuming the users table has a 'role' column)
        $user->role = $request->role_type;
        $user->save();

        return redirect()->back()->with('success', 'Role Assigned Successfully!');
    }
}
