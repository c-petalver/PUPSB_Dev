<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolYear extends Model
{
    protected $table = 'school_years';
    protected $primaryKey = 'school_year_id';
    public $timestamps = false;

    protected $fillable = [
        'school_year'
    ];

    public function statistics()
    {
        return $this->hasMany(\App\Models\Statistic::class, 'school_year_id', 'school_year_id');
    }
}
