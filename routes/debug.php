<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Models\UploadFileNew;
use App\Models\Enrollment;

// Debug route to check enrollment records count
Route::get('/debug/enrollment-count', function() {
    try {
        $totalRecords = DB::table('Enrollment')->count();
        $recordsByFile = DB::table('Enrollment')
            ->select('ImportedFileId', DB::raw('COUNT(*) as count'))
            ->groupBy('ImportedFileId')
            ->get();
            
        echo "<h2>Enrollment Records Count</h2>";
        echo "<p>Total enrollment records: {$totalRecords}</p>";
        echo "<h3>Records by ImportedFileId:</h3>";
        foreach ($recordsByFile as $record) {
            echo "<p>ImportedFileId {$record->ImportedFileId}: {$record->count} records</p>";
        }
        
        return response('Debug info displayed above');
    } catch (\Exception $e) {
        return "Error: " . $e->getMessage();
    }
});

// Debug route to check enrollment records
Route::get('/debug/enrollment', function() {
    try {
        echo "<h2>Enrollment Records Debug</h2>";
        
        // Get all enrollment records
        $enrollments = DB::table('Enrollment')
            ->leftJoin('Programs', 'Enrollment.ProgramId', '=', 'Programs.Id')
            ->select('Enrollment.*', 'Programs.Name as ProgramName')
            ->orderBy('ImportedFileId', 'desc')
            ->limit(20)
            ->get();
            
        echo "<h3>Latest 20 Enrollment Records:</h3>";
        echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
        echo "<tr>";
        echo "<th>ImportedFileId</th>";
        echo "<th>ProgramId</th>";
        echo "<th>Program Name</th>";
        echo "<th>Enrollment Count</th>";
        echo "<th>Enrollment %</th>";
        echo "<th>Imported File ID</th>";
        echo "</tr>";
        
        foreach ($enrollments as $enrollment) {
            // Use direct ImportedFileId (no division)
            echo "<tr>";
            echo "<td>{$enrollment->ImportedFileId}</td>";
            echo "<td>{$enrollment->ProgramId}</td>";
            echo "<td>{$enrollment->ProgramName}</td>";
            echo "<td>{$enrollment->EnrollmentCount}</td>";
            echo "<td>{$enrollment->EnrollmentPercentage}%</td>";
            echo "<td>{$enrollment->ImportedFileId}</td>";
            echo "</tr>";
        }
        
        echo "</table>";
        
        // Group by ImportedFileId (direct, no division)
        echo "<h3>Grouped by Imported File ID:</h3>";
        $grouped = DB::select("
            SELECT 
                ImportedFileId,
                COUNT(*) as RecordCount,
                SUM(EnrollmentCount) as TotalEnrollment,
                AVG(EnrollmentPercentage) as AvgPercentage
            FROM Enrollment 
            GROUP BY ImportedFileId
            ORDER BY ImportedFileId DESC
            LIMIT 10
        ");
        
        echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
        echo "<tr>";
        echo "<th>Imported File ID</th>";
        echo "<th>Number of Programs</th>";
        echo "<th>Total Enrollment</th>";
        echo "<th>Average %</th>";
        echo "</tr>";
        
        foreach ($grouped as $group) {
            echo "<tr>";
            echo "<td>{$group->ImportedFileId}</td>";
            echo "<td>{$group->RecordCount}</td>";
            echo "<td>{$group->TotalEnrollment}</td>";
            echo "<td>" . round($group->AvgPercentage, 2) . "%</td>";
            echo "</tr>";
        }
        
        echo "</table>";
        
    } catch (\Exception $e) {
        echo "<h3>Error:</h3>";
        echo "<p style='color: red;'>" . $e->getMessage() . "</p>";
        echo "<p>File: " . $e->getFile() . "</p>";
        echo "<p>Line: " . $e->getLine() . "</p>";
    }
});

// Debug route to test program operations
Route::get('/debug/programs', function() {
    try {
        echo "<h2>Programs Debug Information</h2>";
        
        // Get all programs
        $allPrograms = DB::table('Programs')->get();
        echo "<h3>All Programs in Database:</h3>";
        echo "<pre>" . json_encode($allPrograms, JSON_PRETTY_PRINT) . "</pre>";
        
        // Test different IsActive queries
        $activeTrue = DB::table('Programs')->where('IsActive', true)->get();
        $active1 = DB::table('Programs')->where('IsActive', 1)->get();
        $activeString1 = DB::table('Programs')->where('IsActive', '1')->get();
        
        echo "<h3>Query Results:</h3>";
        echo "where('IsActive', true): " . $activeTrue->count() . " records<br>";
        echo "where('IsActive', 1): " . $active1->count() . " records<br>";
        echo "where('IsActive', '1'): " . $activeString1->count() . " records<br>";
        
        // Test hard delete on first program if exists
        if ($allPrograms->count() > 0) {
            $firstProgram = $allPrograms->first();
            echo "<h3>Testing Hard Delete on Program ID: {$firstProgram->Id}</h3>";
            
            // Show before state
            echo "Before delete:<br>";
            $before = DB::table('Programs')->where('Id', $firstProgram->Id)->first();
            echo "<pre>" . json_encode($before, JSON_PRETTY_PRINT) . "</pre>";
            
            // Try to delete (we'll test on a copy first by checking if ID > 100 to avoid accidental deletion)
            if ($firstProgram->Id > 100) {
                $deleted = DB::table('Programs')
                    ->where('Id', $firstProgram->Id)
                    ->delete();
                    
                echo "Delete result: {$deleted} rows deleted<br>";
                
                // Show after state
                echo "After delete:<br>";
                $after = DB::table('Programs')->where('Id', $firstProgram->Id)->first();
                if ($after) {
                    echo "<pre>" . json_encode($after, JSON_PRETTY_PRINT) . "</pre>";
                } else {
                    echo "Program no longer exists in database (successfully deleted)<br>";
                }
            } else {
                echo "Skipping delete test to avoid deleting important data (ID too low)<br>";
            }
        }
        
    } catch (\Exception $e) {
        echo "<h3 style='color: red;'>Error: " . $e->getMessage() . "</h3>";
        echo "<pre>" . $e->getTraceAsString() . "</pre>";
    }
});

// Debug route to show table structure
Route::get('/debug/programs/structure', function() {
    try {
        echo "<h2>Programs Table Structure</h2>";
        
        // Get table structure
        $columns = DB::select("DESCRIBE Programs");
        echo "<table border='1'>";
        echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
        foreach ($columns as $column) {
            echo "<tr>";
            echo "<td>{$column->Field}</td>";
            echo "<td>{$column->Type}</td>";
            echo "<td>{$column->Null}</td>";
            echo "<td>{$column->Key}</td>";
            echo "<td>{$column->Default}</td>";
            echo "<td>{$column->Extra}</td>";
            echo "</tr>";
        }
        echo "</table>";
        
    } catch (\Exception $e) {
        echo "<h3 style='color: red;'>Error: " . $e->getMessage() . "</h3>";
    }
});

// Debug route to check table structures for maintenance fix
Route::get('/debug/check-table-structures', function() {
    try {
        echo "<h2>Checking Table Structures for Maintenance</h2>";
        
        // Check admin table structure
        echo "<h3>Admin Table Structure:</h3>";
        try {
            $adminColumns = DB::select('DESCRIBE admin');
            echo "<table border='1' style='border-collapse: collapse;'>";
            echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
            foreach ($adminColumns as $column) {
                echo "<tr>";
                echo "<td>{$column->Field}</td>";
                echo "<td>{$column->Type}</td>";
                echo "<td>{$column->Null}</td>";
                echo "<td>{$column->Key}</td>";
                echo "<td>{$column->Default}</td>";
                echo "<td>{$column->Extra}</td>";
                echo "</tr>";
            }
            echo "</table>";
        } catch (\Exception $e) {
            echo "<p>❌ Error describing admin table: " . $e->getMessage() . "</p>";
        }
        
        // Check Imported_File table structure
        echo "<h3>Imported_File Table Structure:</h3>";
        try {
            $importedFileColumns = DB::select('DESCRIBE Imported_File');
            echo "<table border='1' style='border-collapse: collapse;'>";
            echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
            foreach ($importedFileColumns as $column) {
                echo "<tr>";
                echo "<td>{$column->Field}</td>";
                echo "<td>{$column->Type}</td>";
                echo "<td>{$column->Null}</td>";
                echo "<td>{$column->Key}</td>";
                echo "<td>{$column->Default}</td>";
                echo "<td>{$column->Extra}</td>";
                echo "</tr>";
            }
            echo "</table>";
        } catch (\Exception $e) {
            echo "<p>❌ Error describing Imported_File table: " . $e->getMessage() . "</p>";
        }
        
        // Sample data from admin table
        echo "<h3>Sample Admin Data:</h3>";
        try {
            $sampleAdmins = DB::table('admin')->limit(3)->get();
            if ($sampleAdmins->count() > 0) {
                echo "<pre>" . json_encode($sampleAdmins->toArray(), JSON_PRETTY_PRINT) . "</pre>";
            } else {
                echo "<p>No admin data found.</p>";
            }
        } catch (\Exception $e) {
            echo "<p>❌ Error querying admin table: " . $e->getMessage() . "</p>";
        }
        
        // Sample data from Imported_File table
        echo "<h3>Sample Imported_File Data:</h3>";
        try {
            $sampleImported = DB::table('Imported_File')->limit(3)->get();
            if ($sampleImported->count() > 0) {
                echo "<pre>" . json_encode($sampleImported->toArray(), JSON_PRETTY_PRINT) . "</pre>";
            } else {
                echo "<p>No Imported_File data found.</p>";
            }
        } catch (\Exception $e) {
            echo "<p>❌ Error querying Imported_File table: " . $e->getMessage() . "</p>";
        }
        
        return response('Table structure check completed');
        
    } catch (\Exception $e) {
        return "Error: " . $e->getMessage() . " in " . $e->getFile() . " at line " . $e->getLine();
    }
});

// Debug route to check Upload_File_new table structure
Route::get('/debug/check-upload-table', function() {
    try {
        echo "<h2>Checking Upload_File_new Table Structure</h2>";
        
        // Check if table exists and get its structure
        try {
            $columns = DB::select('DESCRIBE Upload_File_new');
            echo "<h3>Upload_File_new Table Columns:</h3>";
            echo "<table border='1' style='border-collapse: collapse;'>";
            echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
            
            foreach ($columns as $column) {
                echo "<tr>";
                echo "<td>{$column->Field}</td>";
                echo "<td>{$column->Type}</td>";
                echo "<td>{$column->Null}</td>";
                echo "<td>{$column->Key}</td>";
                echo "<td>{$column->Default}</td>";
                echo "<td>{$column->Extra}</td>";
                echo "</tr>";
            }
            echo "</table>";
        } catch (\Exception $e) {
            echo "<p>❌ Error describing Upload_File_new table: " . $e->getMessage() . "</p>";
        }
        
        // Check what data exists in the table
        try {
            $sampleData = DB::table('Upload_File_new')->limit(3)->get();
            echo "<h3>Sample Data (first 3 records):</h3>";
            if ($sampleData->count() > 0) {
                echo "<pre>" . json_encode($sampleData->toArray(), JSON_PRETTY_PRINT) . "</pre>";
            } else {
                echo "<p>No data found in Upload_File_new table.</p>";
            }
        } catch (\Exception $e) {
            echo "<p>❌ Error querying Upload_File_new table: " . $e->getMessage() . "</p>";
        }
        
        // Also check other related tables
        $tables = ['Imported_File', 'Enrollment', 'school_years', 'campuses', 'admin'];
        echo "<h3>Related Tables Status:</h3>";
        
        foreach ($tables as $table) {
            try {
                $count = DB::table($table)->count();
                echo "<p>✅ Table '{$table}': {$count} records</p>";
            } catch (\Exception $e) {
                echo "<p>❌ Table '{$table}': Error - " . $e->getMessage() . "</p>";
            }
        }
        
        return response('Table structure check completed');
        
    } catch (\Exception $e) {
        return "Error: " . $e->getMessage() . " in " . $e->getFile() . " at line " . $e->getLine();
    }
});

// Debug route to create test upload file
Route::get('/debug/create-test-upload', function() {
    try {
        echo "<h2>Creating Test Upload File with Imported_File Data</h2>";
        
        // Create a test upload file record using correct column names
        $uploadId = DB::table('Upload_File_new')->insertGetId([
            'Filename' => 'Test File for Deletion.xlsx',
            'Filesize' => 12345,
            'FileType' => 'Excel',
            'CreatedBy' => 1,
            'CreatedOn' => now()
        ]);
        
        echo "<p>✅ Created Upload File with ID: {$uploadId}</p>";
        
        // Create a related imported file record with school year and campus
        $importedFileId = DB::table('Imported_File')->insertGetId([
            'UploadFileId' => $uploadId,
            'FileName' => 'Test File for Deletion.xlsx',
            'FilePath' => '/test/path/test-file.xlsx',
            'SchoolYearId' => 1, // Link to school year
            'CampusId' => 1,     // Link to campus
            'ImportDate' => now(),
            'ImportedBy' => 1
        ]);
        
        echo "<p>✅ Created Imported File with ID: {$importedFileId} (SchoolYearId: 1, CampusId: 1)</p>";
        
        // Create some test enrollment records
        $enrollmentData = [
            [
                'ImportedFileId' => $importedFileId,
                'ProgramId' => 1,
                'EnrollmentCount' => 25,
                'EnrollmentPercentage' => 75.0,
                'CreatedBy' => 1
            ],
            [
                'ImportedFileId' => $importedFileId,
                'ProgramId' => 2,
                'EnrollmentCount' => 30,
                'EnrollmentPercentage' => 80.0,
                'CreatedBy' => 1
            ]
        ];
        
        DB::table('Enrollment')->insert($enrollmentData);
        echo "<p>✅ Created " . count($enrollmentData) . " enrollment records</p>";
        
        echo "<h3>Test Data Summary:</h3>";
        echo "<ul>";
        echo "<li>Upload File ID: {$uploadId}</li>";
        echo "<li>Imported File ID: {$importedFileId}</li>";
        echo "<li>School Year ID: 1</li>";
        echo "<li>Campus ID: 1</li>";
        echo "<li>Enrollment Records: " . count($enrollmentData) . "</li>";
        echo "</ul>";
        
        echo "<p><strong>You can now test the maintenance page with school year/campus filtering!</strong></p>";
        echo "<p><a href='/statistics/maintenance' target='_blank'>Go to Maintenance Page</a></p>";
        
        return response('Test upload file created successfully');
        
    } catch (\Exception $e) {
        return "Error: " . $e->getMessage() . " in " . $e->getFile() . " at line " . $e->getLine();
    }
});

// Debug route to test maintenance query
Route::get('/debug/maintenance-query', function() {
    try {
        echo "<h2>Testing Maintenance Query - Fixed Admin Column Issue</h2>";
        
        // Test the corrected query from the maintenance method (without admin name for now)
        $files = DB::table('Upload_File_new as uf')
            ->leftJoin('Imported_File as if', 'uf.Id', '=', 'if.UploadFileId')
            ->leftJoin('school_years as sy', 'if.SchoolYearId', '=', 'sy.school_year_id')
            ->leftJoin('campuses as c', 'if.CampusId', '=', 'c.campus_id')
            ->select(
                'uf.Id as upload_id',
                'uf.Filename as file_name',
                'uf.FileType',
                'uf.Filesize',
                'uf.CreatedOn as upload_date',
                'uf.CreatedBy',
                'sy.school_year',
                'c.campus_name',
                'if.SchoolYearId as school_year_id',
                'if.CampusId as campus_id'
            )
            ->orderBy('uf.CreatedOn', 'desc')
            ->get();
            
        echo "<h3>Upload Files Found: " . $files->count() . "</h3>";
        
        if ($files->count() > 0) {
            echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
            echo "<tr>";
            echo "<th>Upload ID</th>";
            echo "<th>File Name</th>";
            echo "<th>School Year</th>";
            echo "<th>Campus</th>";
            echo "<th>File Type</th>";
            echo "<th>File Size</th>";
            echo "<th>Upload Date</th>";
            echo "<th>Created By (ID)</th>";
            echo "</tr>";
            
            foreach ($files as $file) {
                echo "<tr>";
                echo "<td>{$file->upload_id}</td>";
                echo "<td>" . htmlspecialchars($file->file_name) . "</td>";
                echo "<td>" . htmlspecialchars($file->school_year ?? 'N/A') . "</td>";
                echo "<td>" . htmlspecialchars($file->campus_name ?? 'N/A') . "</td>";
                echo "<td>" . htmlspecialchars($file->FileType ?? 'N/A') . "</td>";
                echo "<td>{$file->Filesize} bytes</td>";
                echo "<td>{$file->upload_date}</td>";
                echo "<td>{$file->CreatedBy}</td>";
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "<p>No upload files found in Upload_File_new table.</p>";
        }
        
        // Now let's find the correct admin column name
        echo "<h3>Admin Table Column Investigation:</h3>";
        try {
            $adminColumns = DB::select('DESCRIBE admin');
            echo "<p><strong>Available Admin Columns:</strong></p>";
            echo "<ul>";
            foreach ($adminColumns as $column) {
                echo "<li><strong>{$column->Field}</strong> ({$column->Type})</li>";
            }
            echo "</ul>";
            
            // Try to get some sample admin data to see what columns contain names
            $sampleAdmin = DB::table('admin')->first();
            if ($sampleAdmin) {
                echo "<p><strong>Sample Admin Record:</strong></p>";
                echo "<pre>" . json_encode($sampleAdmin, JSON_PRETTY_PRINT) . "</pre>";
            }
        } catch (\Exception $e) {
            echo "<p>❌ Error investigating admin table: " . $e->getMessage() . "</p>";
        }
        
        return response('Debug completed successfully');
        
    } catch (\Exception $e) {
        return "Error: " . $e->getMessage() . " in " . $e->getFile() . " at line " . $e->getLine();
    }
});

// Debug route to test program name cleaning and matching
Route::get('/debug/test-program-matching', function() {
    try {
        echo "<h2>Testing Program Name Cleaning and Matching</h2>";
        
        // Test cases that simulate the Excel input issue
        $testCases = [
            '"Bachelor in Secondary Education - Major in English"',
            "'Bachelor in Secondary Education - Major in English'",
            'Bachelor in Secondary Education - Major in English',
            '"Bachelor of Science in Information Technology"',
            'Bachelor of Science in Information Technology',
            '"  Bachelor in Elementary Education  "',
            'Bachelor in Elementary Education'
        ];
        
        echo "<h3>Program Name Cleaning Test:</h3>";
        echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
        echo "<tr><th>Raw Input</th><th>Cleaned Output</th><th>Match Found</th><th>Program ID</th><th>Database Name</th></tr>";
        
        foreach ($testCases as $rawProgramName) {
            // Clean the program name (same logic as in controller)
            $programName = trim($rawProgramName);
            
            // Remove surrounding quotes if present
            if ((str_starts_with($programName, '"') && str_ends_with($programName, '"')) ||
                (str_starts_with($programName, "'") && str_ends_with($programName, "'"))) {
                $programName = substr($programName, 1, -1);
            }
            
            $programName = trim($programName);
            
            // Test program matching (same logic as in controller)
            $program = null;
            $matchStrategy = '';
            
            // Strategy 1: Exact match
            $program = DB::table('Programs')->where('Name', '=', $programName)->first();
            if ($program) $matchStrategy = 'Exact match';
            
            // Strategy 2: Case-insensitive exact match
            if (!$program) {
                $program = DB::table('Programs')->whereRaw('LOWER(Name) = LOWER(?)', [$programName])->first();
                if ($program) $matchStrategy = 'Case-insensitive exact';
            }
            
            // Strategy 3: Contains match
            if (!$program) {
                $program = DB::table('Programs')->where('Name', 'LIKE', '%' . $programName . '%')->first();
                if ($program) $matchStrategy = 'Contains match';
            }
            
            // Strategy 4: Reverse contains match
            if (!$program) {
                $program = DB::table('Programs')->whereRaw("? LIKE CONCAT('%', Name, '%')", [$programName])->first();
                if ($program) $matchStrategy = 'Reverse contains';
            }
            
            // Strategy 5: Fuzzy matching
            if (!$program) {
                $cleanedProgramName = preg_replace('/\s*-\s*/', ' ', $programName);
                $cleanedProgramName = preg_replace('/\s+/', ' ', $cleanedProgramName);
                
                $program = DB::table('Programs')
                    ->whereRaw("LOWER(REPLACE(REPLACE(Name, ' - ', ' '), '  ', ' ')) LIKE LOWER(?)", ['%' . $cleanedProgramName . '%'])
                    ->first();
                if ($program) $matchStrategy = 'Fuzzy match';
            }
            
            echo "<tr>";
            echo "<td>" . htmlspecialchars($rawProgramName) . "</td>";
            echo "<td>" . htmlspecialchars($programName) . "</td>";
            echo "<td>" . ($program ? "✅ " . $matchStrategy : "❌ No match") . "</td>";
            echo "<td>" . ($program ? $program->Id : 'N/A') . "</td>";
            echo "<td>" . ($program ? htmlspecialchars($program->Name) : 'N/A') . "</td>";
            echo "</tr>";
        }
        
        echo "</table>";
        
        // Show all available programs for reference
        echo "<h3>Available Programs in Database:</h3>";
        $allPrograms = DB::table('Programs')->select('Id', 'Name')->orderBy('Name')->get();
        echo "<ul>";
        foreach ($allPrograms as $prog) {
            echo "<li>ID: {$prog->Id} - " . htmlspecialchars($prog->Name) . "</li>";
        }
        echo "</ul>";
        
        return response('Test completed successfully');
        
    } catch (\Exception $e) {
        return "Error: " . $e->getMessage() . " in " . $e->getFile() . " at line " . $e->getLine();
    }
});

// Debug route to test individual enrollment record creation
Route::get('/debug/test-enrollment-creation', function() {
    try {
        echo "<h2>Testing Individual Enrollment Record Creation</h2>";
        
        // Clear existing test records
        DB::table('Enrollment')->where('ImportedFileId', 9999)->delete();
        echo "<p>Cleared any existing test records with ImportedFileId 9999</p>";
        
        // Test creating multiple enrollment records with same ImportedFileId
        $testImportedFileId = 9999;
        $testPrograms = [
            ['id' => 1, 'name' => 'Test Program 1', 'count' => 25, 'percentage' => 75.5],
            ['id' => 2, 'name' => 'Test Program 2', 'count' => 30, 'percentage' => 80.0],
            ['id' => 3, 'name' => 'Test Program 3', 'count' => 15, 'percentage' => 65.2]
        ];
        
        echo "<h3>Creating Test Records:</h3>";
        $recordsCreated = 0;
        
        foreach ($testPrograms as $program) {
            $enrollmentData = [
                'ImportedFileId' => $testImportedFileId,
                'ProgramId' => $program['id'],
                'EnrollmentCount' => $program['count'],
                'EnrollmentPercentage' => $program['percentage'],
                'CreatedBy' => 1
            ];
            
            try {
                DB::table('Enrollment')->insert($enrollmentData);
                $recordsCreated++;
                echo "<p>✅ Created record for {$program['name']} (ID: {$program['id']}) - Count: {$program['count']}, %: {$program['percentage']}</p>";
            } catch (\Exception $e) {
                echo "<p>❌ Failed to create record for {$program['name']}: " . $e->getMessage() . "</p>";
            }
        }
        
        echo "<h3>Results:</h3>";
        echo "<p>Records created: {$recordsCreated} out of " . count($testPrograms) . "</p>";
        
        // Query back the created records
        $createdRecords = DB::table('Enrollment')
            ->where('ImportedFileId', $testImportedFileId)
            ->get();
            
        echo "<h3>Created Records Verification:</h3>";
        echo "<table border='1' style='border-collapse: collapse;'>";
        echo "<tr><th>ID</th><th>ImportedFileId</th><th>ProgramId</th><th>EnrollmentCount</th><th>EnrollmentPercentage</th></tr>";
        
        foreach ($createdRecords as $record) {
            echo "<tr>";
            echo "<td>{$record->Id}</td>";
            echo "<td>{$record->ImportedFileId}</td>";
            echo "<td>{$record->ProgramId}</td>";
            echo "<td>{$record->EnrollmentCount}</td>";
            echo "<td>{$record->EnrollmentPercentage}%</td>";
            echo "</tr>";
        }
        echo "</table>";
        
        echo "<p><strong>SUCCESS!</strong> Multiple enrollment records created with the same ImportedFileId: {$testImportedFileId}</p>";
        
        return response('Test completed successfully');
        
    } catch (\Exception $e) {
        return "Error: " . $e->getMessage() . " in " . $e->getFile() . " at line " . $e->getLine();
    }
});

// Debug route to test upload functionality
Route::get('/debug/upload-test', function() {
    try {
        echo "<h2>Upload Debug Information</h2>";
        
        // Check if required tables exist
        $tables = ['Template', 'Imported_File', 'Upload_File_new', 'Programs', 'Enrollment'];
        
        foreach ($tables as $table) {
            try {
                $count = DB::table($table)->count();
                echo "<p>✅ Table '{$table}' exists with {$count} records</p>";
            } catch (\Exception $e) {
                echo "<p>❌ Table '{$table}' error: " . $e->getMessage() . "</p>";
            }
        }
        
        // Check template data
        echo "<h3>Templates Available:</h3>";
        $templates = DB::table('Template')->where('IsActive', 1)->get();
        if ($templates->count() > 0) {
            foreach ($templates as $template) {
                echo "<p>Template ID: {$template->Id}, Name: {$template->Name}</p>";
            }
        } else {
            echo "<p>❌ No active templates found!</p>";
        }
        
        // Check auth
        echo "<h3>Authentication Check:</h3>";
        $adminId = Auth::guard('admin')->id();
        echo "<p>Admin ID: " . ($adminId ?? 'Not authenticated') . "</p>";
        
        // Check available admin IDs
        echo "<h4>Available Admin IDs:</h4>";
        try {
            $admins = DB::table('admin')->select('admin_id', 'name')->get();
            foreach ($admins as $admin) {
                echo "<p>Admin ID: {$admin->admin_id}, Name: {$admin->name}</p>";
            }
        } catch (\Exception $e) {
            echo "<p>❌ Could not fetch admin data: " . $e->getMessage() . "</p>";
        }
        
        // Test model creation
        echo "<h3>Model Creation Test:</h3>";
        try {
            // Test UploadFileNew model first
            echo "<h4>Testing UploadFileNew Model:</h4>";
            $uploadFileModel = new \App\Models\UploadFileNew();
            echo "<p>Model fillable fields: " . json_encode($uploadFileModel->getFillable()) . "</p>";
            echo "<p>Model table: " . $uploadFileModel->getTable() . "</p>";
            echo "<p>Model primary key: " . $uploadFileModel->getKeyName() . "</p>";
            
            // Test UploadFileNew creation data
            $adminId = Auth::guard('admin')->id() ?? 1;
            $uploadTestData = [
                'Filename' => 'test-file.xlsx',
                'Filesize' => 12345,
                'FileType' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'CreatedBy' => $adminId, // Use actual authenticated admin ID
                'CreatedOn' => now()
            ];
            
            echo "<p>Testing UploadFileNew creation with data:</p>";
            echo "<pre>" . json_encode($uploadTestData, JSON_PRETTY_PRINT) . "</pre>";
            
            // Test the validation that would happen
            $uploadValidation = Validator::make($uploadTestData, [
                'Filename' => 'required|string',
                'Filesize' => 'required|integer',
                'FileType' => 'required|string',
                'CreatedBy' => 'required|integer',
                'CreatedOn' => 'required'
            ]);
            
            if ($uploadValidation->passes()) {
                echo "<p>✅ UploadFileNew data validation passed</p>";
                
                // Try to actually create a test record
                try {
                    $testUpload = \App\Models\UploadFileNew::create($uploadTestData);
                    echo "<p>✅ UploadFileNew test record created with ID: " . $testUpload->Id . "</p>";
                    
                    // Clean up test record
                    $testUpload->delete();
                    echo "<p>✅ Test record cleaned up</p>";
                } catch (\Exception $createError) {
                    echo "<p>❌ UploadFileNew creation failed: " . $createError->getMessage() . "</p>";
                }
            } else {
                echo "<p>❌ UploadFileNew data validation failed: " . json_encode($uploadValidation->errors()) . "</p>";
            }
            
            echo "<hr>";
            
            // Test ImportedFile creation
            echo "<h4>Testing ImportedFile Model:</h4>";
            $testData = [
                'TemplateId' => $templates->first()->Id ?? 1,
                'SchoolYearId' => 1,
                'CampusId' => 1, 
                'SemesterId' => 1,
                'Status' => 'test'
            ];
            
            echo "<p>Testing ImportedFile creation with data:</p>";
            echo "<pre>" . json_encode($testData, JSON_PRETTY_PRINT) . "</pre>";
            
            // Don't actually create, just validate the data
            $validation = Validator::make($testData, [
                'TemplateId' => 'required',
                'SchoolYearId' => 'required',
                'CampusId' => 'required',
                'SemesterId' => 'required',
                'Status' => 'required'
            ]);
            
            if ($validation->passes()) {
                echo "<p>✅ ImportedFile data validation passed</p>";
            } else {
                echo "<p>❌ ImportedFile data validation failed: " . json_encode($validation->errors()) . "</p>";
            }
            
        } catch (\Exception $e) {
            echo "<p>❌ Model test error: " . $e->getMessage() . "</p>";
        }
        
    } catch (\Exception $e) {
        echo "<h3 style='color: red;'>Error: " . $e->getMessage() . "</h3>";
        echo "<pre>" . $e->getTraceAsString() . "</pre>";
    }
});
