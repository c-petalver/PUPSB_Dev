<?php 

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Statistic extends Model
{
    protected $table = 'statistics';
    protected $primaryKey = 'statistic_id';
    public $timestamps = false;

    protected $fillable = [
        'school_year_id', 'year_level_id', 'degree_id', 'program_id', 'campus_id',
        'enrollment_count', 'enrollment_percentage',
        'graduate_count', 'graduate_percentage',
        'male_count', 'male_percentage',
        'female_count', 'female_percentage',
        'upload_id', 'semester_id', 'education_level_id',
        // New columns
        'data_type', 'sheet_name', 'excel_row_number',
        'program_name', 'description', 'meta_data'
    ];

    protected $casts = [
        'meta_data' => 'json',
        'enrollment_percentage' => 'decimal:3',
        'graduate_percentage' => 'decimal:3',
        'male_percentage' => 'decimal:3',
        'female_percentage' => 'decimal:3'
    ];

    public function uploadFile()
    {
        return $this->belongsTo(\App\Models\UploadFile::class, 'upload_id', 'upload_id');
    }
    
    public function schoolYear()
    {
        return $this->belongsTo(\App\Models\SchoolYear::class, 'school_year_id', 'school_year_id');
    }
    public function yearLevel()
    {
        return $this->belongsTo(\App\Models\YearLevel::class, 'year_level_id', 'year_level_id');
    }
    public function degree()
    {
        return $this->belongsTo(\App\Models\Degree::class, 'degree_id', 'degree_id');
    }
    public function program()
    {
        return $this->belongsTo(\App\Models\Program::class, 'program_id', 'type_id');
    }
    public function campus()
    {
        return $this->belongsTo(\App\Models\Campus::class, 'campus_id', 'campus_id');
    }
}
