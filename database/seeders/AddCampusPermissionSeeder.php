<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AddCampusPermissionSeeder extends Seeder
{
    public function run()
    {
        // Insert the permission if it doesn't exist
        $exists = DB::table('user_permissions')->where('permission_access', 'AddCampus')->exists();
        if (!$exists) {
            // Assign to SuperAdmin role by default (role_id = 1)
            DB::table('user_permissions')->insert([
                'role_id' => 1,
                'permission_access' => 'AddCampus',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
