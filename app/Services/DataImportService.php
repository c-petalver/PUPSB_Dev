<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\StatisticsImport;
use App\Imports\ExcelPreviewImport;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class DataImportService
{
    protected $errors = [];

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
        Log::error($message);
    }

    public function importData(UploadedFile $file, array $data)
    {
        try {
            // Reset errors at start of import
            $this->errors = [];
            
            // Log the incoming data
            Log::info('Import data received:', [
                'program_id' => $data['program_id'],
                'data' => $data
            ]);

            DB::beginTransaction();

            // Format file type to a standard value (excel or csv)
            $fileType = strtolower($file->getClientOriginalExtension());
            $fileType = in_array($fileType, ['xlsx', 'xls']) ? 'excel' : 'csv';

            $uploadId = DB::table('upload_file')->insertGetId([
                'admin_id' => auth()->guard('admin')->id() ?? 1,
                'file_name' => $file->getClientOriginalName(),
                'file_size_kb' => round($file->getSize() / 1024),
                'file_type' => $fileType,
                'upload_date' => now(),
                'approved' => false,
                'data_type' => $data['data_type'],
                'campus_id' => $data['campus_id'],
                'school_year_id' => $data['school_year_id'],
                'semester_id' => $data['semester_id'],
                'level_id' => $data['level_id'],
                'program_id' => $data['program_id']
            ]);

            // Create a new import instance with the upload ID and selected values
            $import = new StatisticsImport(
                $uploadId, 
                auth()->guard('admin')->id() ?? 1,
                [
                    'school_year_id' => $data['school_year_id'],
                    'level_id' => $data['level_id'],
                    'program_id' => $data['program_id'],
                    'campus_id' => $data['campus_id'],
                    'semester_id' => $data['semester_id']
                ]
            );
            
            // Process the Excel file
            Excel::import($import, $file);

            $rowsProcessed = $import->getRowCount();
            
            // Check for any errors during import
            if ($import->hasErrors()) {
                foreach ($import->getErrors() as $error) {
                    $this->addError($error);
                }
            }
            
            DB::commit();

            // Query the imported data for verification
            $statsCount = DB::table('statistics')
                ->where('upload_id', $uploadId)
                ->count();

            Log::info("Import statistics", [
                'upload_id' => $uploadId,
                'rows_processed' => $rowsProcessed,
                'stats_saved' => $statsCount,
                'errors' => $this->errors
            ]);

            return [
                'success' => true,
                'message' => "Successfully processed {$rowsProcessed} rows of data.",
                'stats_saved' => $statsCount,
                'has_errors' => $this->hasErrors(),
                'errors' => $this->getErrors()
            ];

        } catch (\Exception $e) {
            $this->addError($e->getMessage());
            DB::rollBack();
            throw $e;
        }
    }

    public function previewExcelFile(UploadedFile $file, array $selectedValues)
    {
        try {
            $this->errors = [];

            // Log the preview attempt
            Log::info('Starting Excel preview', [
                'filename' => $file->getClientOriginalName(),
                'size' => $file->getSize(),
                'mime' => $file->getMimeType()
            ]);

            // Load all sheets
            $sheets = Excel::toArray([], $file);
            
            if (empty($sheets)) {
                throw new \Exception('No data found in the Excel file.');
            }

            Log::info('Excel file loaded', [
                'sheet_count' => count($sheets),
                'sheets_info' => array_map(function($sheet) { return count($sheet); }, $sheets)
            ]);

            // Process all sheets
            $allSheets = [];
            foreach ($sheets as $sheetIndex => $sheet) {
                $sheetData = [
                    'name' => 'Sheet ' . ($sheetIndex + 1),
                    'headers' => [],
                    'data' => [],
                    'total_rows' => count($sheet)
                ];

                $headerFound = false;

                foreach ($sheet as $index => $row) {
                    // Skip empty rows
                    if (empty(array_filter($row))) {
                        continue;
                    }

                    // If this looks like a header row, save it
                    if (!$headerFound && $this->isLikelyHeaderRow($row)) {
                        $sheetData['headers'] = $row;
                        $headerFound = true;
                        continue;
                    }

                    // Skip totals/subtotals
                    if ($this->isTotalRow($row)) {
                        continue;
                    }

                    // Collect all valid data rows
                    if ($this->isDataRow($row)) {
                        $sheetData['data'][] = $row;
                    }
                }

                if (!empty($sheetData['headers']) || !empty($sheetData['data'])) {
                    $allSheets[] = $sheetData;
                }
            }

            // Structure the preview data
            $structure = [
                'total_sheets' => count($sheets),
                'sheets_summary' => array_map(function($sheet) {
                    return [
                        'name' => $sheet['name'],
                        'total_rows' => $sheet['total_rows'],
                        'data_rows' => count($sheet['data'])
                    ];
                }, $allSheets)
            ];

            Log::info('Preview data prepared', [
                'structure' => $structure,
                'total_sheets' => count($allSheets)
            ]);

            return [
                'structure' => $structure,
                'sheets' => $allSheets,
                'has_errors' => $this->hasErrors(),
                'errors' => $this->getErrors()
            ];

        } catch (\Exception $e) {
            Log::error('Excel preview failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            $this->addError($e->getMessage());
            throw $e;
        }
    }

    protected function detectHeaders($file)
    {
        $headers = [];
        $sheets = Excel::toArray([], $file);
        
        foreach ($sheets as $sheetIndex => $rows) {
            // Look for header row in first few rows
            for ($i = 0; $i < min(5, count($rows)); $i++) {
                $row = $rows[$i];
                if ($this->isLikelyHeaderRow($row)) {
                    $headers["Sheet " . ($sheetIndex + 1)] = $row;
                    break;
                }
            }
        }
        
        return $headers;
    }

    protected function isLikelyHeaderRow($row)
    {
        $headerKeywords = ['program', 'enrollment', 'male', 'female', 'total'];
        $rowStr = strtolower(implode(' ', array_map('strval', $row)));
        return str_contains($rowStr, 'program') && count(array_intersect($headerKeywords, explode(' ', $rowStr))) >= 2;
    }

    protected function analyzeFields($rows)
    {
        $analysis = [];
        
        if (empty($rows)) {
            return $analysis;
        }

        foreach ($rows[0] as $key => $value) {
            $allValues = array_column($rows, $key);
            $analysis[$key] = [
                'type' => $this->detectFieldType($allValues),
                'sample_values' => array_slice($allValues, 0, 3)
            ];
        }

        return $analysis;
    }

    protected function detectFieldType($values)
    {
        $numericCount = 0;
        $totalCount = 0;

        foreach ($values as $value) {
            if ($value !== null && $value !== '') {
                $totalCount++;
                if (is_numeric($value)) {
                    $numericCount++;
                }
            }
        }

        if ($totalCount === 0) {
            return 'empty';
        }

        return ($numericCount / $totalCount > 0.8) ? 'numeric' : 'text';
    }

    protected function isDataRow($row): bool
    {
        // A data row should have at least the program name and a numeric value
        return !empty($row[0]) && 
               !$this->isTotalRow($row) && 
               !$this->isLikelyHeaderRow($row) &&
               isset($row[1]) && 
               is_numeric(str_replace([',', ' '], '', $row[1]));
    }

    protected function isTotalRow($row): bool
    {
        $firstCell = strtolower(trim((string)($row[0] ?? '')));
        return !empty($firstCell) && (
            str_contains($firstCell, 'total') || 
            str_contains($firstCell, 'sub-total') || 
            str_contains($firstCell, 'subtotal') || 
            str_contains($firstCell, 'grand total')
        );
    }
}
