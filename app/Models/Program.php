<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Program extends Model
{
    protected $table = 'dimprogramtype'; // Updated to use dimprogramtype table
    protected $primaryKey = 'type_id'; // Changed to type_id which is the primary key in dimprogramtype
    public $timestamps = false;
    protected $fillable = ['program_type']; // Changed to program_type which is the column name in dimprogramtype
}
