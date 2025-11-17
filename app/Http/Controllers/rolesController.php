<?php

namespace App\Http\Controllers;

use App\Models\rolesModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class rolesController extends Controller
{
    public function index()
    {
    // Show all roles, including Super Admin.
    $roles = rolesModel::paginate(10);

    // Fetch all permissions from the master permissions table
    $permissions = \App\Models\Permission::all();
    return view('dan.roles', compact('roles', 'permissions'));
    }

    public function toggleStatus($roleId)
    {
        $role = rolesModel::findOrFail($roleId);
        
        // Check if role is in use before deactivating
        if ($role->status === 'active' && $role->admins()->exists()) {
            return redirect()->back()->with('error', 'Cannot deactivate role that is currently assigned to users.');
        }

        $old = $role->toArray();
        $role->status = ($role->status === 'active') ? 'inactive' : 'active';
        $role->save();

        // Audit log for status change
        \App\Models\CentralizedAuditLog::logEvent(
            'roles',
            'UPDATE',
            $old,
            $role->toArray(),
            auth()->guard('admin')->id()
        );

        return redirect()->back()->with('success', 'Role status updated successfully.');
    }

    public function store(Request $request)
    {
        // Validate incoming data. Note: admin_id is no longer required.
        $request->validate([
            'role_type'   => 'required|string|max:255',
            'permissions' => 'nullable|array'
        ]);

        // Create the new role record.
        $role = rolesModel::create([
            'role_type' => $request->role_type,
            'status'    => 'active',
        ]);

        // If permissions were selected, assign them to the new role.
        if ($request->has('permissions')) {
            foreach ($request->permissions as $permissionKey) {
                DB::table('user_permissions')->insert([
                    'role_id'           => $role->role_id,
                    'permission_access' => $permissionKey,
                    'created_at'        => now(),
                    'updated_at'        => now()
                ]);
            }
        }

        // Audit log for Add
        \App\Models\CentralizedAuditLog::logEvent(
            'roles',
            'INSERT',
            null,
            $role->toArray(),
            auth()->guard('admin')->id()
        );

        return redirect()->back()->with('success', 'New role added successfully.');
    }

    public function destroy($id)
    {
        $role = rolesModel::findOrFail($id);
        $old = $role->toArray();
        $role->delete();

        // Audit log for Delete
        \App\Models\CentralizedAuditLog::logEvent(
            'roles',
            'DELETE',
            $old,
            null,
            auth()->guard('admin')->id()
        );

        return redirect()->back()->with('success', 'Role deleted successfully.');
    }

    public function edit($id)
    {
        $role = rolesModel::findOrFail($id);
        $permissions = DB::table('user_permissions')
            ->where('role_id', $id)
            ->pluck('permission_access')
            ->toArray();
        
        return response()->json([
            'role' => $role,
            'permissions' => $permissions
        ]);
    }

    public function update(Request $request, $id)
    {
        $role = rolesModel::findOrFail($id);
        
        $request->validate([
            'role_type' => 'required|string|max:255',
            'permissions' => 'nullable|array'
        ]);

        $old = $role->toArray();
        $role->update(['role_type' => $request->role_type]);

        // Update permissions
        DB::table('user_permissions')->where('role_id', $id)->delete();
        if ($request->has('permissions')) {
            foreach ($request->permissions as $permissionKey) {
                DB::table('user_permissions')->insert([
                    'role_id' => $id,
                    'permission_access' => $permissionKey,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            }
        }

        // Audit log
        \App\Models\CentralizedAuditLog::logEvent(
            'roles',
            'UPDATE',
            $old,
            $role->toArray(),
            auth()->guard('admin')->id()
        );

        return redirect()->back()->with('success', 'Role updated successfully.');
    }
}
