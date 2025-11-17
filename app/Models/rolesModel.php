<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class rolesModel extends Model
{
    use HasFactory;

    protected $primaryKey = 'role_id';
    protected $table = 'roles';
    public $timestamps = true;

    protected $fillable = [
        'role_type',
        'status', // add any other columns you use
    ];
    
    // Each role can have many permissions (directly from permissions table via user_permissions pivot)
    public function permissions()
    {
        return $this->belongsToMany(
            \App\Models\Permission::class,
            'user_permissions',
            'role_id',           // Foreign key on pivot table for this model
            'permission_access'  // Foreign key on pivot table for the related model
        );
    }

    public function admins()
    {
        return $this->belongsTo(Admin::class, 'admin_id', 'admin_id');
    }
}
