<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ImportedFile extends Model
{
    protected $table = 'imported_file';
    protected $primaryKey = 'Id';
    public $timestamps = false;

    protected $fillable = [
        'UploadFileId',
        'TemplateId',
        'SchoolYearId',
        'CampusId',
        'SemesterId',
        'Status',
        'isShow',
    ];

    public function uploadFile()
    {
        return $this->belongsTo(UploadFileNew::class, 'UploadFileId', 'Id');
    }

    public function template()
    {
        return $this->belongsTo(Template::class, 'TemplateId', 'Id');
    }

    public function schoolYear()
    {
        return $this->belongsTo(\App\Models\SchoolYear::class, 'SchoolYearId', 'school_year_id');
    }

    public function campus()
    {
        return $this->belongsTo(\App\Models\Campus::class, 'CampusId', 'campus_id');
    }

    public function semester()
    {
        return $this->belongsTo(\App\Models\Semester::class, 'SemesterId', 'semester_id');
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class, 'ImportedFileId', 'Id');
    }
}
