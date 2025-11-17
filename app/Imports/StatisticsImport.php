<?php

namespace App\Imports;

use App\Models\Statistic;
use App\Models\SchoolYear;
use App\Models\YearLevel;
use App\Models\Degree;
use App\Models\Program;
use App\Models\Campus;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithStartRow;
use Maatwebsite\Excel\Concerns\WithCalculatedFormulas;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\WithMapping;

class StatisticsImport implements ToModel, WithMultipleSheets, WithStartRow, WithCalculatedFormulas, SkipsEmptyRows, WithMapping
{
    private $isGraduationTemplate = false;
    private $importedFileId = null;
    private $uploadId;
    private $adminId;
    private $rowCount = 0;
    private $errors = [];
    private $selectedValues;
    private $currentProgram = null;
    private $inDataSection = false;
    private $currentSheet = 'Sheet 1';

    public function __construct($uploadId, $adminId, array $selectedValues)
    {
        // Detect graduation template from selected values
        $templateName = strtolower($selectedValues['template_name'] ?? '');
        $this->isGraduationTemplate = str_contains($templateName, 'graduation');
        $this->importedFileId = $selectedValues['imported_file_id'] ?? null;
        $this->uploadId = $uploadId;
        $this->adminId = $adminId;
        $this->selectedValues = $selectedValues;
    }

    public function sheets(): array
    {
        return [
            0 => $this // Process all sheets using this same importer
        ];
    }

    public function startRow(): int
    {
        return 1; // Start from the first row and we'll handle header detection in the mapping
    }

    protected function isHeaderRow($row): bool
    {
        // Check if this is a header row by looking for common header keywords
        $headerKeywords = ['program', 'enrollment', 'male', 'female', 'total'];
        $rowStr = strtolower(implode(' ', array_map('strval', $row)));
        return str_contains($rowStr, 'program') && count(array_intersect($headerKeywords, explode(' ', $rowStr))) >= 2;
    }

    protected function isTotalRow($row): bool
    {
        // Check if this is a total/subtotal row
        $totalKeywords = ['total', 'sub-total', 'subtotal', 'grand total'];
        $firstCell = strtolower(trim((string)$row[0]));
        return !empty($firstCell) && in_array($firstCell, $totalKeywords);
    }

    protected function isProgramRow($row): bool
    {
        // Check if this row contains actual program data
        // Programs typically have numbers and don't contain total/header keywords
        return !empty($row[0]) && 
               !$this->isHeaderRow($row) && 
               !$this->isTotalRow($row) &&
               isset($row[1]) && is_numeric(str_replace([',', ' '], '', $row[1])); // Handle numbers with commas
    }

    public function map($row): array
    {
        try {
            $this->rowCount++;
            
            // Skip empty rows
            if (empty(array_filter($row))) {
                return [];
            }

            // Skip header rows but save them for reference
            if ($this->isHeaderRow($row)) {
                $this->inDataSection = true;
                return [];
            }

            // Skip total rows
            if ($this->isTotalRow($row)) {
                return [];
            }

            // Only process rows that look like actual program data
            if (!$this->isProgramRow($row)) {
                return [];
            }

            // Clean numeric values
            $cleanNumber = function($value) {
                if (empty($value)) return 0;
                return floatval(str_replace([',', ' '], '', $value));
            };

            // Graduation template mapping
            if ($this->isGraduationTemplate) {
                return [
                    'program_name' => trim($row[0]),
                    'graduate_count' => $cleanNumber($row[1]),
                    'graduate_percentage' => $cleanNumber($row[2] ?? 0),
                    'excel_row_number' => $this->rowCount,
                    'meta_data' => json_encode([
                        'original_row' => $row,
                        'upload_date' => now()->toDateTimeString()
                    ])
                ];
            }
            // Check if this is a gender template
            $templateName = strtolower($this->selectedValues['template_name'] ?? '');
            if (str_contains($templateName, 'gender')) {
                // Gender template mapping: Program, MaleCount, MalePercentage, FemaleCount, FemalePercentage
                return [
                    'program_name' => trim($row[0]),
                    'male_count' => $cleanNumber($row[1]),
                    'male_percentage' => $cleanNumber($row[2] ?? 0),
                    'female_count' => $cleanNumber($row[3] ?? 0),
                    'female_percentage' => $cleanNumber($row[4] ?? 0),
                    'excel_row_number' => $this->rowCount,
                    'meta_data' => json_encode([
                        'original_row' => $row,
                        'upload_date' => now()->toDateTimeString()
                    ])
                ];
            }
            
            // Enrollment and other templates mapping
            return [
                'program_name' => trim($row[0]),
                'enrollment_count' => $cleanNumber($row[1]),
                'enrollment_percentage' => $cleanNumber($row[2] ?? 0),
                'male_count' => $cleanNumber($row[3] ?? 0),
                'male_percentage' => $cleanNumber($row[4] ?? 0),
                'female_count' => $cleanNumber($row[5] ?? 0),
                'female_percentage' => $cleanNumber($row[6] ?? 0),
                'excel_row_number' => $this->rowCount,
                'meta_data' => json_encode([
                    'original_row' => $row,
                    'upload_date' => now()->toDateTimeString()
                ])
            ];
        } catch (\Exception $e) {
            Log::error("Error mapping row {$this->rowCount}", [
                'error' => $e->getMessage(),
                'row_data' => $row,
                'upload_id' => $this->uploadId
            ]);
            return [];
        }
    }

    public function model(array $row)
    {
        try {
            // Skip empty mappings (headers, totals, etc.)
            if (empty($row)) {
                return null;
            }

            // Log the processed data
            Log::info("Processing mapped row {$this->rowCount}", [
                'processed_data' => $row,
                'upload_id' => $this->uploadId
            ]);

            // Validate required values
            if ($this->isGraduationTemplate) {
                if (empty($this->importedFileId) || empty($this->adminId)) {
                    $this->addError("Missing required field for graduation import");
                    return null;
                }
            } else {
                foreach (['school_year_id', 'year_level_id', 'program_id', 'campus_id', 'semester_id'] as $field) {
                    if (empty($this->selectedValues[$field])) {
                        $this->addError("Missing required field: {$field}");
                        return null;
                    }
                }
            }

            // Graduation template: insert into graduate table
            if ($this->isGraduationTemplate && !empty($row['program_name'])) {
                $program = \App\Models\Program::where('Name', $row['program_name'])->first();
                if ($program && $this->importedFileId) {
                    DB::table('graduate')->insert([
                        'ImportedFileId' => $this->importedFileId,
                        'ProgramId' => $program->Id,
                        'GraduateCount' => $row['graduate_count'] ?? 0,
                        'GraduatePercentage' => $row['graduate_percentage'] ?? 0.0,
                        'CreatedBy' => $this->adminId,
                        'CreatedOn' => now(),
                    ]);
                    Log::info("Inserted graduation record", [
                        'row_number' => $this->rowCount,
                        'imported_file_id' => $this->importedFileId,
                        'program_id' => $program->Id,
                        'graduate_count' => $row['graduate_count'] ?? 0
                    ]);
                } else {
                    $this->addError("Program not found or missing importedFileId for graduation row: " . $row['program_name']);
                }
                return null;
            }
            
            // Gender template: insert into gender table
            $templateName = strtolower($this->selectedValues['template_name'] ?? '');
            if (str_contains($templateName, 'gender') && !empty($row['program_name'])) {
                $program = \App\Models\Program::where('Name', $row['program_name'])->first();
                if ($program && $this->importedFileId) {
                    DB::table('gender')->insert([
                        'ImportedFileId' => $this->importedFileId,
                        'ProgramId' => $program->Id,
                        'MaleCount' => $row['male_count'] ?? 0,
                        'MalePercentage' => $row['male_percentage'] ?? 0.0,
                        'FemaleCount' => $row['female_count'] ?? 0,
                        'FemalePercentage' => $row['female_percentage'] ?? 0.0,
                        'CreatedBy' => $this->adminId,
                        'CreatedOn' => now(),
                    ]);
                    Log::info("Inserted gender record", [
                        'row_number' => $this->rowCount,
                        'imported_file_id' => $this->importedFileId,
                        'program_id' => $program->Id,
                        'male_count' => $row['male_count'] ?? 0,
                        'female_count' => $row['female_count'] ?? 0
                    ]);
                } else {
                    $this->addError("Program not found or missing importedFileId for gender row: " . $row['program_name']);
                }
                return null;
            }
            // Enrollment and other templates: create Statistic record
            $statistic = new Statistic([
                'school_year_id' => $this->selectedValues['school_year_id'],
                'year_level_id' => $this->selectedValues['year_level_id'],
                'program_id' => $this->selectedValues['program_id'],
                'campus_id' => $this->selectedValues['campus_id'],
                'enrollment_count' => $row['enrollment_count'] ?? 0,
                'enrollment_percentage' => $row['enrollment_percentage'] ?? 0.0,
                'male_count' => $row['male_count'] ?? 0,
                'male_percentage' => $row['male_percentage'] ?? 0.0,
                'female_count' => $row['female_count'] ?? 0,
                'female_percentage' => $row['female_percentage'] ?? 0.0,
                'upload_id' => $this->uploadId,
                'semester_id' => $this->selectedValues['semester_id'],
                'education_level_id' => $this->selectedValues['education_level_id'],
                'program_name' => $row['program_name'],
                'sheet_name' => $this->currentSheet,
                'excel_row_number' => $row['excel_row_number'],
                'data_type' => $this->selectedValues['data_type'] ?? null,
                'meta_data' => $row['meta_data']
            ]);

            Log::info("Successfully created statistic record", [
                'row_number' => $this->rowCount,
                'upload_id' => $this->uploadId,
                'program_name' => $row['program_name'] ?? 'Unknown'
            ]);

            return $statistic;

        } catch (\Exception $e) {
            $this->addError("Error in row {$this->rowCount}: " . $e->getMessage());
            Log::error("Error processing row {$this->rowCount}", [
                'error' => $e->getMessage(),
                'exception_trace' => $e->getTraceAsString(),
                'upload_id' => $this->uploadId,
                'row_data' => $row
            ]);
            return null;
        }
    }

    public function hasErrors(): bool
    {
        return !empty($this->errors);
    }

    public function getErrors(): array
    {
        return $this->errors;
    }

    protected function addError(string $message): void
    {
        $this->errors[] = $message;
        Log::error("Import error in row {$this->rowCount}: {$message}", [
            'upload_id' => $this->uploadId,
            'row_count' => $this->rowCount
        ]);
    }

    public function getRowCount(): int
    {
        return $this->rowCount;
    }
}
