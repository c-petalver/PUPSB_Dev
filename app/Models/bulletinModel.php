<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\UploadFile;

class bulletinModel extends Model
{
    use HasFactory;

    /**
     * The table and primary key.
     */
    protected $table      = 'bulletin_posts';
    protected $primaryKey = 'post_id';

    /**
     * We manage our own date fields, so disable auto timestamps.
     */
    public $timestamps = false;

    /**
     * Mass-assignable attributes.
     */
    protected $fillable = [
        'admin_id',
        'category_id',
        'upload_id',      // ← link to upload_file.upload_id
        'title',
        'content',        // your commentary field
        'post_date',
        'expiry_date',
        'is_published',
        'priority',
        'last_updated',
    ];

    /**
     * Each bulletin post may belong to a statistics upload.
     */
    public function upload()
    {
        return $this->belongsTo(UploadFile::class, 'upload_id', 'upload_id');
    }
}
