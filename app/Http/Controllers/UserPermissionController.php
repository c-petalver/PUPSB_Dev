<?php
namespace App\Http\Controllers;

use App\Models\UserPermissionModel;
use Illuminate\Http\Request;
use App\Models\Admin;
use Illuminate\Support\Facades\DB;

class UserPermissionController extends Controller
{
    /**
     * Store a newly created permission in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:permissions,name',
            'label' => 'required|string|max:255',
        ]);

        try {
            $permission = new \App\Models\Permission();
            $permission->name = $validated['name'];
            $permission->label = $validated['label'];
            $permission->save();
            return redirect()->route('dan.userpermission')->with('success', 'Permission added successfully.');
        } catch (\Exception $e) {
            return redirect()->route('dan.userpermission')->with('error', 'Failed to add permission: ' . $e->getMessage());
        }
    }
    public function userpermissiondisplay()
    {
        // For a standalone permissions page if needed.
    // Fetch all permissions for the matrix
    $permissions = \App\Models\Permission::paginate(10);
    // Fetch all roles with their direct permissions (belongsToMany)
    $roles = \App\Models\rolesModel::with('permissions')->get();
    return view('dan.userpermission', compact('permissions', 'roles'));
    }

    public function updatePermissions(Request $request, $admin_id)
    {
        // Validate the incoming request.
        $data = $request->validate([
            'permissions' => 'array|nullable',
            'permissions.*' => 'string'
        ]);

        // Find the admin by ID.
        $admin = Admin::findOrFail($admin_id);

        // Retrieve the role via the new relationship name.
        $role = $admin->adminRole;
        if (!$role) {
            return redirect()->back()->with('error', 'No role found for this admin.');
        }


        // Delete existing permissions for the role.
        DB::table('user_permission')->where('role_id', $role->role_id)->delete();

        // Insert the new permissions.
        $newPermissions = $data['permissions'] ?? [];
        foreach ($newPermissions as $perm) {
            DB::table('user_permission')->insert([
                'role_id'           => $role->role_id,
                'permission_access' => $perm,
                'created_at'        => now(),
                'updated_at'        => now()
            ]);
        }

        // Log to audit log
        DB::table('centralized_audit_log')->insert([
            'admin_id' => auth()->guard('admin')->id() ?? null,
            'action' => 'Updated permissions for role_id ' . $role->role_id,
            'details' => json_encode(['permissions' => $newPermissions]),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Redirect back with a success flash message.
        return redirect()->back()->with('success', 'Permissions updated successfully.');
    }
}