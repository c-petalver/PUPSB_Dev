<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Degree extends Model
{
    protected $table = 'degrees'; // The table name
    protected $primaryKey = 'degree_id'; // The primary key
    public $timestamps = false; // Disable automatic timestamps if not needed
    protected $fillable = ['degree_name']; // Fillable fields
}
