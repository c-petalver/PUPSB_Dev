<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class uploadFileModel extends Model
{
    use HasFactory;

    protected $primaryKey = 'upload_id';
    protected $table = 'upload_file';

    protected $fillable =
    [
     'admin_id',
     'file_name',
     'file_size_kb',
     'file_type',
     'upload_date',
     'load_date'
     ];
}
