<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class YearLevel extends Model
{
    protected $table = 'year_levels'; // Fix: use the correct table name
    protected $primaryKey = 'year_level_id'; // The primary key
    public $timestamps = false; // Disable automatic timestamps if not needed

    protected $fillable = [
        'year_level'
    ]; // Fillable fields

    public function statistics()
    {
        return $this->hasMany(\App\Models\Statistic::class, 'year_level_id', 'year_level_id');
    }
}
