<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserPermissionModel extends Model
{
    use HasFactory;

    protected $primaryKey = 'permission_id';
    // Updated table name to use the correct plural form
    protected $table = 'user_permissions';

    protected $fillable = [
        'role_id',
        'permission_access',
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    // Each permission belongs to a role.
    public function role()
    {
        return $this->belongsTo(rolesModel::class, 'role_id', 'role_id');
    }

    // Each user_permission links to a Permission by name
    public function permission()
    {
        return $this->belongsTo(Permission::class, 'permission_access', 'name');
    }
}
