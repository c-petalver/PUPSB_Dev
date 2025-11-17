<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Campus extends Model
{
    protected $table = 'campuses'; // The table name
    protected $primaryKey = 'campus_id'; // The primary key
    public $timestamps = false; // Disable automatic timestamps if not needed

    protected $fillable = ['campus_name']; // Fillable fields
}
