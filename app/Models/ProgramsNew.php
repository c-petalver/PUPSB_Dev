<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProgramsNew extends Model
{
    protected $table = 'programs';
    protected $primaryKey = 'Id';
    public $timestamps = false;

    protected $fillable = [
        'Name',
        'Description',
        'CreatedBy',
        'CreatedOn',
        'UpdatedBy',
        'UpdatedOn',
        'IsActive'
    ];

    protected $casts = [
        'CreatedOn' => 'datetime',
        'UpdatedOn' => 'datetime',
        'IsActive' => 'boolean'
    ];

    public function createdByAdmin()
    {
        return $this->belongsTo(\App\Models\Admin::class, 'CreatedBy', 'admin_id');
    }

    public function updatedByAdmin()
    {
        return $this->belongsTo(\App\Models\Admin::class, 'UpdatedBy', 'admin_id');
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class, 'ProgramId', 'Id');
    }
}
