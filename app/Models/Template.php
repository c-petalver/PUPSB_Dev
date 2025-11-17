<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Template extends Model
{
    protected $table = 'template';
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

    public function importedFiles()
    {
        return $this->hasMany(ImportedFile::class, 'TemplateId', 'Id');
    }
}
