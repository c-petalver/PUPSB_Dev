<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Semester extends Model
{    protected $table = 'dimsemester';
    protected $primaryKey = 'semester_id';
    public $timestamps = false;

    protected $fillable = [
        'semester_type'
    ];

    // Cast attributes to ensure they're always the expected type
    protected $casts = [
        'semester_id' => 'integer',
        'semester_type' => 'string'
    ];

    public function uploads()
    {
        return $this->hasMany(UploadFile::class, 'semester_id', 'semester_id');
    }
}
