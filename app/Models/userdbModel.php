<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;

class userdbController extends Controller
{
    public function userDBdisplay()
    {
        // Eager load each admin's role and its permissions.
        $users = Admin::with('role.permissions')->get();

        // Fixed list of all available permissions.
        $permissions = [
            'manage_roles',
            'manage_permissions',
            'view_statistics',
            'upload_files',
            'manage_notifications',
            'manage_bulletin',
            'create_posts',
            'edit_posts',
            'delete_posts'
        ];

        return view('dan.usersdb', compact('users', 'permissions'));
    }
}
