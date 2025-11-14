<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gender extends Model
{
    protected $table = 'gender';
    protected $primaryKey = 'Id';
    public $timestamps = false;
    public $incrementing = true;

    protected $fillable = [
        'ImportedFileId',
        'ProgramId',
        'MaleCount',
        'MalePercentage',
        'FemaleCount',
        'FemalePercentage',
        'GrandTotal',
        'GrandPercentage',
        'CreatedBy',
        'CreatedOn'
    ];

    protected $casts = [
        'MalePercentage' => 'decimal:2',
        'FemalePercentage' => 'decimal:2',
        'GrandPercentage' => 'decimal:2',
        'CreatedOn' => 'datetime'
    ];

    // Relationships
    public function importedFile()
    {
        return $this->belongsTo(ImportedFile::class, 'ImportedFileId', 'Id');
    }

    public function program()
    {
        return $this->belongsTo(ProgramsNew::class, 'ProgramId', 'Id');
    }

    public function createdByAdmin()
    {
        return $this->belongsTo(\App\Models\Admin::class, 'CreatedBy', 'admin_id');
    }

    // Helper: Get all gender records for a specific imported file
    public static function getByImportedFileId($importedFileId)
    {
        return self::where('ImportedFileId', $importedFileId)->get();
    }
}