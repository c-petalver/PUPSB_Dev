<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Graduate extends Model
{
    protected $table = 'graduate';
    protected $primaryKey = 'Id';
    public $timestamps = false;
    public $incrementing = true; // Auto-increment primary key

    protected $fillable = [
        'ImportedFileId',
        'ProgramId',
        'GraduateCount',
        'GraduatePercentage',
        'CreatedBy',
        'CreatedOn'
    ];

    protected $casts = [
        'GraduatePercentage' => 'decimal:2',
        'CreatedOn' => 'datetime'
    ];

    // Relationship to ImportedFile
    public function importedFile()
    {
        return $this->belongsTo(ImportedFile::class, 'ImportedFileId', 'Id');
    }

    // Relationship to Program
    public function program()
    {
        return $this->belongsTo(Program::class, 'ProgramId', 'Id');
    }
}
