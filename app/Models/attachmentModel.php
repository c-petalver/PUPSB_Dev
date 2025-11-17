<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class attachmentModel extends Model
{
    use HasFactory;

    protected $primaryKey = 'attachment_id';
    protected $table = 'attachments';

    protected $fillable =
    [
     'post_id',
     'file_path',
     'file_type',
     'uploaded_at'
     ];
}
