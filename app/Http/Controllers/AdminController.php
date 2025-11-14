<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admin;

class AdminController extends Controller
{
    /**
     * Display a listing of the admins.
     */
    public function index(Request $request)
    {
        $campuses = \App\Models\Campus::all();
        $roles = \App\Models\rolesModel::where('status', 'active')->get();
        $permissions = \App\Models\Permission::all();

        $query = \App\Models\Admin::with(['roles', 'campus']);

        // Search by name or email
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('first_name', 'like', "%$search%")
                  ->orWhere('last_name', 'like', "%$search%")
                  ->orWhere('email', 'like', "%$search%");
            });
        }

        if ($request->filled('campus_id')) {
            $query->where('campus_id', $request->campus_id);
        }

        $users = $query->paginate(10);

        return view('dan.usersdb', compact('users', 'campuses', 'roles', 'permissions'));
    }

    /**
     * Update the role for the given admin.
     */
    public function updateRole(Request $request, $admin_id)
    {
        $request->validate([
            'role_id' => 'required|exists:roles,role_id',
        ]);

        $admin = Admin::findOrFail($admin_id);
        $admin->roles()->sync([$request->role_id]);

        return redirect()->back()->with('success', 'Role updated successfully!');
    }

    /**
     * Remove the specified admin from storage.
     */
    public function destroy($admin_id)
    {
        $admin = \App\Models\Admin::findOrFail($admin_id);
        $admin->roles()->detach();
        $admin->delete();

        return redirect()->back()->with('success', 'User has been deleted successfully.');
    }

    /**
     * Handle AJAX search requests.
     */
    public function ajaxSearch(Request $request)
    {
        $campus_id = $request->input('campus_id');
        $search = $request->input('search');

        $query = \App\Models\Admin::with(['roles', 'campus']);

        if ($campus_id) {
            $query->where('campus_id', $campus_id);
        }
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('first_name', 'like', "%$search%")
                  ->orWhere('last_name', 'like', "%$search%")
                  ->orWhere('email', 'like', "%$search%");
            });
        }

        $users = $query->paginate(10);

        // Render both table body rows and pagination as HTML
        $tableHtml = view('dan.partials.admin_table_rows', compact('users'))->render();
        $paginationHtml = view('dan.partials.pagination', compact('users'))->render();

        return response()->json([
            'html' => $tableHtml,
            'pagination' => $paginationHtml
        ]);
    }
}
