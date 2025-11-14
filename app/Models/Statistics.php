<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Statistics extends Model
{
    protected $table = 'statistics';
    protected $primaryKey = 'statistic_id';
    
    protected $fillable = [
        'school_year_id',
        'year_level_id',
        'degree_id',
        'program_id',
        'program_name',
        'campus_id',
        'enrollment_count',
        'enrollment_percentage',
        'graduate_count',
        'graduate_percentage',
        'male_count',
        'male_percentage',
        'female_count',
        'female_percentage',
        'upload_id',
        'data_type',
        'sheet_name',
        'excel_row_number',
        'semester_id',
        'level_id',
        'load_date',
        'description',
        'meta_data',
        'year_end_graduate_count',
        'year_end_graduate_percentage',
        'total_graduate_count',
        'total_graduate_percentage'
    ];

    protected $casts = [
        'meta_data' => 'json',
        'load_date' => 'datetime',
        'enrollment_percentage' => 'decimal:3',
        'graduate_percentage' => 'decimal:3',
        'male_percentage' => 'decimal:3',
        'female_percentage' => 'decimal:3',
        'year_end_graduate_percentage' => 'decimal:3',
        'total_graduate_percentage' => 'decimal:3'
    ];
}
