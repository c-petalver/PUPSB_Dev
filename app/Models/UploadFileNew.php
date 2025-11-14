<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UploadFileNew extends Model
{
    protected $table = 'upload_file_new';
    protected $primaryKey = 'Id';
    public $timestamps = false;

    protected $fillable = [
        'Filename',
        'Filesize',
        'FileType',
        'CreatedBy',
        'CreatedOn'
    ];

    protected $casts = [
        'CreatedOn' => 'datetime'
    ];

    public function createdByAdmin()
    {
        return $this->belongsTo(\App\Models\Admin::class, 'CreatedBy', 'admin_id');
    }
}
