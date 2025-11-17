<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\IOFactory;

Route::post('/analyze-excel-upload', function(Request $request) {
    try {
        $request->validate([
            'excel_file' => 'required|file|mimes:xlsx,xls,csv'
        ]);

        $file = $request->file('excel_file');
        $analysis = [
            'file_info' => [
                'name' => $file->getClientOriginalName(),
                'size' => $file->getSize(),
                'mime_type' => $file->getMimeType()
            ],
            'excel_structure' => [],
            'data_analysis' => [],
            'comparison_with_db' => [],
            'potential_issues' => []
        ];

        // Load and analyze Excel file
        $spreadsheet = IOFactory::load($file->getPathname());
        $worksheet = $spreadsheet->getActiveSheet();
        $rows = $worksheet->toArray();

        $analysis['excel_structure'] = [
            'total_rows' => count($rows),
            'headers' => $rows[0] ?? [],
            'data_rows' => count($rows) - 1,
            'sample_data' => array_slice($rows, 0, min(10, count($rows)))
        ];

        // Analyze data rows (skip header)
        $dataRows = array_slice($rows, 1);
        $programs = [];
        $totalStudents = 0;
        $totalPercentage = 0;

        foreach ($dataRows as $index => $row) {
            if (empty(array_filter($row))) continue; // Skip empty rows

            $programName = trim($row[0] ?? '');
            $enrollmentCount = 0;
            $enrollmentPercentage = 0;

            // Try to parse enrollment count from different possible columns
            for ($i = 1; $i < count($row); $i++) {
                $value = $row[$i] ?? '';
                if (is_numeric($value) && $value > 0) {
                    if (strpos($value, '.') !== false || $value < 100) {
                        // Likely a percentage
                        if ($enrollmentPercentage == 0) {
                            $enrollmentPercentage = (float) $value;
                        }
                    } else {
                        // Likely a count
                        if ($enrollmentCount == 0) {
                            $enrollmentCount = (int) $value;
                        }
                    }
                }
            }

            if (!empty($programName)) {
                $programs[] = [
                    'row_number' => $index + 2,
                    'program_name' => $programName,
                    'enrollment_count' => $enrollmentCount,
                    'enrollment_percentage' => $enrollmentPercentage,
                    'raw_row' => $row
                ];

                $totalStudents += $enrollmentCount;
                $totalPercentage += $enrollmentPercentage;
            }
        }

        $analysis['data_analysis'] = [
            'programs_found' => count($programs),
            'total_students_in_excel' => $totalStudents,
            'total_percentage_in_excel' => round($totalPercentage, 2),
            'programs' => $programs
        ];

        // Compare with database
        $latestUpload = DB::table('upload_file_new')->latest('Id')->first();
        if ($latestUpload) {
            $importedFile = DB::table('imported_file')->where('UploadFileId', $latestUpload->Id)->first();
            if ($importedFile) {
                $dbEnrollments = DB::table('enrollment as e')
                    ->leftJoin('programs as p', 'e.ProgramId', '=', 'p.Id')
                    ->where('e.ImportedFileId', $importedFile->Id)
                    ->select('p.Name as program_name', 'e.EnrollmentCount', 'e.EnrollmentPercentage')
                    ->get();

                $analysis['comparison_with_db'] = [
                    'db_programs_count' => $dbEnrollments->count(),
                    'db_total_students' => $dbEnrollments->sum('EnrollmentCount'),
                    'db_total_percentage' => round($dbEnrollments->sum('EnrollmentPercentage'), 2),
                    'db_programs' => $dbEnrollments->toArray(),
                    'discrepancies' => []
                ];

                // Find discrepancies
                $discrepancies = [];
                
                // Check if counts match
                if (count($programs) != $dbEnrollments->count()) {
                    $discrepancies[] = "Program count mismatch: Excel has " . count($programs) . " programs, DB has " . $dbEnrollments->count();
                }
                
                if ($totalStudents != $dbEnrollments->sum('EnrollmentCount')) {
                    $discrepancies[] = "Total students mismatch: Excel has {$totalStudents}, DB has " . $dbEnrollments->sum('EnrollmentCount');
                }
                
                if (abs($totalPercentage - $dbEnrollments->sum('EnrollmentPercentage')) > 1) {
                    $discrepancies[] = "Total percentage mismatch: Excel has {$totalPercentage}%, DB has " . $dbEnrollments->sum('EnrollmentPercentage') . "%";
                }

                // Check individual programs
                foreach ($programs as $excelProgram) {
                    $matchingDb = $dbEnrollments->filter(function($dbProgram) use ($excelProgram) {
                        return strtolower(trim($dbProgram->program_name)) === strtolower(trim($excelProgram['program_name']));
                    })->first();

                    if (!$matchingDb) {
                        $discrepancies[] = "Program '{$excelProgram['program_name']}' found in Excel but not in DB";
                    } elseif ($matchingDb->EnrollmentCount != $excelProgram['enrollment_count']) {
                        $discrepancies[] = "Count mismatch for '{$excelProgram['program_name']}': Excel={$excelProgram['enrollment_count']}, DB={$matchingDb->EnrollmentCount}";
                    }
                }

                $analysis['comparison_with_db']['discrepancies'] = $discrepancies;
            }
        }

        // Check for potential issues
        $issues = [];
        
        if ($totalPercentage < 95 || $totalPercentage > 105) {
            $issues[] = "Percentage sum ({$totalPercentage}%) is not close to 100%";
        }
        
        if ($totalStudents == 0) {
            $issues[] = "No students found in Excel data";
        }
        
        $emptyPrograms = array_filter($programs, function($p) {
            return $p['enrollment_count'] == 0;
        });
        if (count($emptyPrograms) > 0) {
            $issues[] = count($emptyPrograms) . " programs have zero enrollment";
        }

        $analysis['potential_issues'] = $issues;

        return response()->json($analysis, 200, [], JSON_PRETTY_PRINT);

    } catch (\Exception $e) {
        return response()->json([
            'error' => 'Excel analysis failed: ' . $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ], 500);
    }
});

// Create a simple upload form for testing
Route::get('/excel-analyzer', function() {
    return '
<!DOCTYPE html>
<html>
<head>
    <title>Excel File Analyzer</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h5>Excel File Data Analyzer</h5>
                        <small class="text-muted">Upload your Excel file to analyze its structure and compare with database</small>
                    </div>
                    <div class="card-body">
                        <form id="analyzeForm" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label for="excel_file" class="form-label">Excel File</label>
                                <input type="file" class="form-control" id="excel_file" name="excel_file" accept=".xlsx,.xls,.csv" required>
                            </div>
                            <button type="submit" class="btn btn-primary">Analyze File</button>
                        </form>
                    </div>
                </div>
                
                <div id="results" class="mt-4" style="display: none;">
                    <div class="card">
                        <div class="card-header">
                            <h5>Analysis Results</h5>
                        </div>
                        <div class="card-body">
                            <pre id="resultsContent" class="bg-light p-3" style="white-space: pre-wrap; font-size: 12px;"></pre>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById("analyzeForm").onsubmit = function(e) {
            e.preventDefault();
            
            const formData = new FormData();
            const fileInput = document.getElementById("excel_file");
            formData.append("excel_file", fileInput.files[0]);
            
            fetch("/analyze-excel-upload", {
                method: "POST",
                body: formData,
                headers: {
                    "X-CSRF-TOKEN": "' . csrf_token() . '"
                }
            })
            .then(response => response.json())
            .then(data => {
                document.getElementById("resultsContent").textContent = JSON.stringify(data, null, 2);
                document.getElementById("results").style.display = "block";
            })
            .catch(error => {
                console.error("Error:", error);
                alert("Analysis failed: " + error.message);
            });
        };
    </script>
</body>
</html>';
});
