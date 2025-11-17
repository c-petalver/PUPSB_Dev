<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class UploadFile extends Model
{
    protected $table = 'upload_file';

    // Use your custom primary key if not 'id'
    protected $primaryKey = 'upload_id';

    protected $fillable = [
        'admin_id', 
        'file_name', 
        'file_size_kb', 
        'file_type', 
        'upload_date',
        'approved',
        'file_path',
        'school_year_id',
        'campus_id',
        'semester_id'
    ];

    protected $casts = [
        'upload_date' => 'datetime',
        'approved' => 'boolean'
    ];

    public function statistics()
    {
        return $this->hasMany(\App\Models\Statistic::class, 'upload_id', 'upload_id');
    }
    
    public function schoolYear()
    {
        return $this->belongsTo(\App\Models\SchoolYear::class, 'school_year_id', 'school_year_id');
    }

    public function campus()
    {
        return $this->belongsTo(\App\Models\Campus::class, 'campus_id', 'campus_id');
    }

    public function admin()
    {
        return $this->belongsTo(\App\Models\Admin::class, 'admin_id', 'admin_id');
    }

    public function semester()
    {
        return $this->belongsTo(\App\Models\Semester::class, 'semester_id', 'semester_id');
    }
    // If you do not use timestamps, set this to false.
    public $timestamps = false;
}


