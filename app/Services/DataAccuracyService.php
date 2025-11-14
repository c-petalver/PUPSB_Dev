<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use PhpOffice\PhpSpreadsheet\IOFactory;

class DataAccuracyService
{
    /**
     * Validate Excel data before processing
     */
    public function validateExcelData($filePath, $templateId)
    {
        $issues = [];
        
        try {
            $spreadsheet = IOFactory::load($filePath);
            $worksheet = $spreadsheet->getActiveSheet();
            $rows = $worksheet->toArray();
            
            // Get template information
            $template = DB::table('template')->where('Id', $templateId)->first();
            if (!$template) {
                $issues[] = "Template not found with ID: {$templateId}";
                return $issues;
            }
            
            $templateName = strtolower($template->Name);
            
            // Skip header row
            $dataRows = array_slice($rows, 1);
            
            foreach ($dataRows as $index => $row) {
                $rowNumber = $index + 2; // +2 because we skipped header and arrays are 0-indexed
                
                // Skip empty rows
                if (empty(array_filter($row))) {
                    continue;
                }
                
                // Validate based on template type
                if (str_contains($templateName, 'enrollment')) {
                    $issues = array_merge($issues, $this->validateEnrollmentRow($row, $rowNumber));
                } elseif (str_contains($templateName, 'graduation')) {
                    $issues = array_merge($issues, $this->validateGraduationRow($row, $rowNumber));
                } elseif (str_contains($templateName, 'gender')) {
                    $issues = array_merge($issues, $this->validateGenderRow($row, $rowNumber));
                }
            }
            
        } catch (\Exception $e) {
            $issues[] = "Excel reading error: " . $e->getMessage();
        }
        
        return $issues;
    }
    
    private function validateEnrollmentRow($row, $rowNumber)
    {
        $issues = [];
        
        // Check program name (column 0)
        $programName = trim($row[0] ?? '');
        if (empty($programName)) {
            $issues[] = "Row {$rowNumber}: Missing program name";
        } else {
            // Check if program exists
            $program = $this->findProgramByName($programName);
            if (!$program) {
                $issues[] = "Row {$rowNumber}: Program '{$programName}' not found in database";
            }
        }
        
        // Check enrollment count (column 1)
        $enrollmentCount = $row[1] ?? 0;
        if (!is_numeric($enrollmentCount)) {
            $issues[] = "Row {$rowNumber}: Enrollment count must be numeric (found: '{$enrollmentCount}')";
        } elseif ($enrollmentCount < 0) {
            $issues[] = "Row {$rowNumber}: Enrollment count cannot be negative";
        }
        
        // Check enrollment percentage (column 2)
        $enrollmentPercentage = $row[2] ?? 0;
        if (!is_numeric($enrollmentPercentage)) {
            $issues[] = "Row {$rowNumber}: Enrollment percentage must be numeric (found: '{$enrollmentPercentage}')";
        } elseif ($enrollmentPercentage < 0 || $enrollmentPercentage > 100) {
            $issues[] = "Row {$rowNumber}: Enrollment percentage must be between 0 and 100 (found: {$enrollmentPercentage})";
        }
        
        return $issues;
    }
    
    private function validateGraduationRow($row, $rowNumber)
    {
        $issues = [];
        
        // Check program name (column 1 for graduation template)
        $programName = trim($row[1] ?? '');
        if (empty($programName)) {
            $issues[] = "Row {$rowNumber}: Missing program name";
        } else {
            $program = $this->findProgramByName($programName);
            if (!$program) {
                $issues[] = "Row {$rowNumber}: Program '{$programName}' not found in database";
            }
        }
        
        // Validate all numeric columns
        $columns = [
            2 => 'Mid-Year Count',
            3 => 'Mid-Year Percentage',
            4 => 'End-Year Count', 
            5 => 'End-Year Percentage',
            6 => 'Total Count',
            7 => 'Total Percentage'
        ];
        
        foreach ($columns as $colIndex => $colName) {
            $value = $row[$colIndex] ?? 0;
            if (!is_numeric($value)) {
                $issues[] = "Row {$rowNumber}: {$colName} must be numeric (found: '{$value}')";
            } elseif ($value < 0) {
                $issues[] = "Row {$rowNumber}: {$colName} cannot be negative";
            } elseif (str_contains(strtolower($colName), 'percentage') && $value > 100) {
                $issues[] = "Row {$rowNumber}: {$colName} cannot exceed 100% (found: {$value})";
            }
        }
        
        // Check if totals make sense
        $midYearCount = floatval($row[2] ?? 0);
        $endYearCount = floatval($row[4] ?? 0);
        $totalCount = floatval($row[6] ?? 0);
        
        if ($totalCount > 0 && abs(($midYearCount + $endYearCount) - $totalCount) > 1) {
            $issues[] = "Row {$rowNumber}: Total count ({$totalCount}) doesn't match sum of Mid-Year + End-Year ({$midYearCount} + {$endYearCount})";
        }
        
        return $issues;
    }
    
    private function validateGenderRow($row, $rowNumber)
    {
        $issues = [];
        
        // Check program name (column 0 for gender template)
        $programName = trim($row[0] ?? '');
        if (empty($programName)) {
            $issues[] = "Row {$rowNumber}: Missing program name";
        } else {
            $program = $this->findProgramByName($programName);
            if (!$program) {
                $issues[] = "Row {$rowNumber}: Program '{$programName}' not found in database";
            }
        }
        
        // Validate gender columns - Expected: Program, MaleCount, MalePercentage, FemaleCount, FemalePercentage
        $columns = [
            1 => 'Male Count',
            2 => 'Male Percentage',
            3 => 'Female Count', 
            4 => 'Female Percentage'
        ];
        
        foreach ($columns as $colIndex => $colName) {
            $value = $row[$colIndex] ?? 0;
            if (!is_numeric($value)) {
                $issues[] = "Row {$rowNumber}: {$colName} must be numeric (found: '{$value}')";
            } elseif ($value < 0) {
                $issues[] = "Row {$rowNumber}: {$colName} cannot be negative";
            } elseif (str_contains(strtolower($colName), 'percentage') && $value > 100) {
                $issues[] = "Row {$rowNumber}: {$colName} cannot exceed 100% (found: {$value})";
            }
        }
        
        // Validate Grand Total and Grand Percentage if they exist
        $maleCount = intval($row[1] ?? 0);
        $femaleCount = intval($row[3] ?? 0);
        $expectedGrandTotal = $maleCount + $femaleCount;
        
        // Check if Grand Total matches Male + Female counts
        if (isset($row[5])) {
            $grandTotal = intval($row[5] ?? 0);
            if ($grandTotal !== $expectedGrandTotal) {
                $issues[] = "Row {$rowNumber}: Grand Total ({$grandTotal}) should equal Male Count + Female Count ({$expectedGrandTotal})";
            }
        }
        
        // Check if Grand Percentage makes sense (should be 100% in most cases)
        if (isset($row[6])) {
            $grandPercentage = floatval($row[6] ?? 0);
            if ($grandPercentage < 99 || $grandPercentage > 101) {
                $issues[] = "Row {$rowNumber}: Grand Percentage should typically be 100% (found: {$grandPercentage}%)";
            }
        }
        
        // Check if percentages add up to roughly 100%
        $malePercentage = floatval($row[2] ?? 0);
        $femalePercentage = floatval($row[4] ?? 0);
        
        if ($malePercentage > 0 && $femalePercentage > 0) {
            $totalPercentage = $malePercentage + $femalePercentage;
            if (abs($totalPercentage - 100) > 5) {
                $issues[] = "Row {$rowNumber}: Male + Female percentages should add up to ~100% (found: {$malePercentage}% + {$femalePercentage}% = {$totalPercentage}%)";
            }
        }
        
        return $issues;
    }
    
    private function findProgramByName($programName)
    {
        // Clean the program name
        $cleanName = trim($programName);
        $cleanName = preg_replace('/^["\']|["\']$/', '', $cleanName); // Remove quotes
        
        // Try exact match first
        $program = DB::table('programs')
            ->where('Name', '=', $cleanName)
            ->first();
            
        if ($program) {
            return $program;
        }
        
        // Try case-insensitive match
        $program = DB::table('programs')
            ->whereRaw('LOWER(Name) = LOWER(?)', [$cleanName])
            ->first();
            
        return $program;
    }
    
    /**
     * Generate data quality report for uploaded data
     */
    public function generateQualityReport($importedFileId)
    {
        $report = [
            'imported_file_id' => $importedFileId,
            'timestamp' => now(),
            'issues' => []
        ];
        
        // Check enrollment data quality
        $enrollments = DB::table('enrollment')->where('ImportedFileId', $importedFileId)->get();
        foreach ($enrollments as $enrollment) {
            if ($enrollment->EnrollmentCount == 0) {
                $report['issues'][] = "Enrollment record has zero count (ID: {$enrollment->Id})";
            }
            if ($enrollment->EnrollmentPercentage > 100) {
                $report['issues'][] = "Enrollment percentage exceeds 100% (ID: {$enrollment->Id}, Value: {$enrollment->EnrollmentPercentage}%)";
            }
        }
        
        // Check graduation data quality
        $graduations = DB::table('graduate')->where('ImportedFileId', $importedFileId)->get();
        foreach ($graduations as $graduation) {
            if ($graduation->GraduateCount == 0) {
                $report['issues'][] = "Graduation record has zero count (ID: {$graduation->Id})";
            }
            if ($graduation->GraduatePercentage > 100) {
                $report['issues'][] = "Graduation percentage exceeds 100% (ID: {$graduation->Id}, Value: {$graduation->GraduatePercentage}%)";
            }
        }
        
        // Check gender data quality
        $genders = DB::table('gender')->where('ImportedFileId', $importedFileId)->get();
        foreach ($genders as $gender) {
            // Check if counts are zero
            if ($gender->MaleCount == 0 && $gender->FemaleCount == 0) {
                $report['issues'][] = "Gender record has zero counts for both male and female (ID: {$gender->Id})";
            }
            
            // Check if percentages exceed 100%
            if ($gender->MalePercentage > 100) {
                $report['issues'][] = "Male percentage exceeds 100% (ID: {$gender->Id}, Value: {$gender->MalePercentage}%)";
            }
            if ($gender->FemalePercentage > 100) {
                $report['issues'][] = "Female percentage exceeds 100% (ID: {$gender->Id}, Value: {$gender->FemalePercentage}%)";
            }
            
            // Check Grand Total consistency (if available)
            if (isset($gender->GrandTotal)) {
                $expectedGrandTotal = $gender->MaleCount + $gender->FemaleCount;
                if ($gender->GrandTotal !== $expectedGrandTotal) {
                    $report['issues'][] = "Grand Total mismatch (ID: {$gender->Id}, Expected: {$expectedGrandTotal}, Found: {$gender->GrandTotal})";
                }
            }
            
            // Check Grand Percentage (if available)
            if (isset($gender->GrandPercentage)) {
                if ($gender->GrandPercentage < 99 || $gender->GrandPercentage > 101) {
                    $report['issues'][] = "Grand Percentage should be ~100% (ID: {$gender->Id}, Value: {$gender->GrandPercentage}%)";
                }
            }
        }
        
        $report['quality_score'] = empty($report['issues']) ? 100 : max(0, 100 - (count($report['issues']) * 10));
        
        return $report;
    }
}
