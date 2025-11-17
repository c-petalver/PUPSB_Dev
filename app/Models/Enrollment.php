<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enrollment extends Model
{
    protected $table = 'enrollment';
    protected $primaryKey = 'Id';
    public $timestamps = false;
    public $incrementing = true; // Auto-increment primary key

    protected $fillable = [
        'ImportedFileId',
        'ProgramId',
        'EnrollmentCount',
        'EnrollmentPercentage',
        'CreatedBy',
        'CreatedOn'
    ];

    protected $casts = [
        'EnrollmentPercentage' => 'decimal:2',
        'CreatedOn' => 'datetime'
    ];

    // Relationship to ImportedFile (direct foreign key relationship)
    public function importedFile()
    {
        return $this->belongsTo(ImportedFile::class, 'ImportedFileId', 'Id');
    }

    // DEPRECATED: This was part of the old contaminated system
    // Alternative method to get the original ImportedFileId
    public function getOriginalImportedFileIdAttribute()
    {
        // Return the actual ImportedFileId as-is (no division)
        return $this->ImportedFileId;
    }

    public function program()
    {
        return $this->belongsTo(ProgramsNew::class, 'ProgramId', 'Id');
    }

    public function createdByAdmin()
    {
        return $this->belongsTo(\App\Models\Admin::class, 'CreatedBy', 'admin_id');
    }

    // DEPRECATED: This was part of the old contaminated system
    // Helper method to get all enrollments for a specific imported file
    public static function getByOriginalFileId($originalFileId)
    {
        // Use direct ImportedFileId matching (no multiplication/range logic)
        return self::where('ImportedFileId', $originalFileId)->get();
    }
}
