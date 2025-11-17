<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class sessionModel extends Model
{
    use HasFactory;

    protected $primaryKey = 'admin_id';
    protected $table = 'admin';

    protected $fillable =
    [
     'admin_id',
     'username',
     'password_hash',
     'first_name',
     'last_name',
     'email',
     'load_date'
     ];
}
