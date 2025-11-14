<?php
// app/Http/Controllers/RoleController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Role;
use App\Models\CentralizedAuditLog;
use App\Models\rolesModel;

class RoleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $roles = rolesModel::orderBy('role_id')->get();
        return view('dan.roles', compact('roles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'role_type' => 'required|string|max:50|unique:roles,role_type',
        ]);

        $role = rolesModel::create([
            'role_type' => $request->role_type,
        ]);

        CentralizedAuditLog::logEvent(
            'roles',
            'INSERT',
            null,
            $role->toArray(),
            auth()->guard('admin')->id()
        );

        return redirect()->back()->with('success', 'Role added successfully!');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $role = rolesModel::findOrFail($id);
        $old = $role->toArray();

        $request->validate([
            'role_type' => 'required|string|max:50|unique:roles,role_type,' . $id . ',role_id',
        ]);

        $role->update([
            'role_type' => $request->role_type,
        ]);

        CentralizedAuditLog::logEvent(
            'roles',
            'UPDATE',
            $old,
            $role->toArray(),
            auth()->guard('admin')->id()
        );

        return redirect()->back()->with('success', 'Role updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $role = rolesModel::findOrFail($id);
        $old = $role->toArray();
        $role->delete();

        CentralizedAuditLog::logEvent(
            'roles',
            'DELETE',
            $old,
            null,
            auth()->guard('admin')->id()
        );

        return redirect()->back()->with('success', 'Role deleted successfully!');
    }
}