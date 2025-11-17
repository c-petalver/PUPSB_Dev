<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\StatisticsController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RoleAssignmentController;
use App\Http\Controllers\rolesController;
use App\Http\Controllers\UserPermissionController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Admin\DataUploadController;
use App\Http\Middleware\CheckAdminSession;
use App\Http\Middleware\CheckPermission;
use App\Http\Controllers\EmailController;
use App\Http\Controllers\CampusController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\BulletinPostController;
use App\Http\Controllers\bulletinController;
use App\Http\Controllers\EnrollmentDataController;
use App\Http\Controllers\DatasetSearchController;

// Include schema diagnosis routes
require __DIR__ . '/schema_diagnosis.php';
require __DIR__ . '/fix_verification.php';
require __DIR__ . '/upload_debug.php';
require __DIR__ . '/excel_analyzer.php';
require __DIR__ . '/backup.php';
require __DIR__ . '/security.php'; // Include security routes
use App\Http\Controllers\GraduationDataController;
use App\Http\Controllers\GenderDataController;
use App\Http\Controllers\Api\DashboardStatisticsController;
use App\Http\Controllers\Api\EnhancedDashboardController;

// IMPORTANT: Individual enrollment data routes to avoid any routing conflicts
Route::get('/enrollmentdata', [EnrollmentDataController::class, 'index'])
     ->name('enrollmentdata.page')
     ->middleware('web');

Route::get('/enrollmentdata/variable', [EnrollmentDataController::class, 'variable'])
     ->name('enrollmentdata.variable')
     ->middleware('web');

Route::get('/enrollmentdata/step3', [EnrollmentDataController::class, 'step3'])
     ->name('enrollmentdata.step3')
     ->middleware('web');

Route::post('/enrollmentdata/export', [EnrollmentDataController::class, 'export'])
     ->name('enrollmentdata.export')
     ->middleware('web');


// AJAX route for getting programs by campus
Route::get('/enrollmentdata/programs-by-campus', [EnrollmentDataController::class, 'getProgramsByCampuses'])
    ->name('enrollmentdata.programs-by-campus')
    ->middleware('web');

Route::get('/graduationdata/programs-by-campus', [\App\Http\Controllers\GraduationDataController::class, 'getProgramsByCampuses'])
    ->name('graduationdata.programs-by-campus')
    ->middleware('web');

Route::get('/genderdata/programs-by-campus', [GenderDataController::class, 'getProgramsByCampuses'])
    ->name('genderdata.programs-by-campus')
    ->middleware('web');

// AJAX route for filtering datasets without page reload
Route::get('/enrollmentdata/filter', [EnrollmentDataController::class, 'filterDatasets'])
    ->name('enrollmentdata.filter')
    ->middleware('web');

Route::get('/graduationdata/filter', [GraduationDataController::class, 'filterDatasets'])
    ->name('graduationdata.filter')
    ->middleware('web');

Route::get('/genderdata/filter', [GenderDataController::class, 'filterDatasets'])
    ->name('genderdata.filter')
    ->middleware('web');

// AJAX route for getting all filtered dataset IDs (for Select All functionality)
Route::get('/enrollmentdata/all-ids', [EnrollmentDataController::class, 'getAllFilteredDatasetIds'])
    ->name('enrollmentdata.all-ids')
    ->middleware('web');

Route::get('/graduationdata/all-ids', [\App\Http\Controllers\GraduationDataController::class, 'getAllFilteredDatasetIds'])
    ->name('graduationdata.all-ids')
    ->middleware('web');

Route::get('/genderdata/all-ids', [GenderDataController::class, 'getAllFilteredDatasetIds'])
    ->name('genderdata.all-ids')
    ->middleware('web');

// Dataset Search Route
Route::get('/datasets/search', [DatasetSearchController::class, 'search'])
    ->name('datasets.search')
    ->middleware('web');

// AJAX route for getting dataset names by IDs (for summary table)
Route::get('/enrollmentdata/dataset-names', [EnrollmentDataController::class, 'getDatasetNamesByIds'])
    ->name('enrollmentdata.dataset-names')
    ->middleware('web');

Route::get('/genderdata/dataset-names', [GenderDataController::class, 'getDatasetNamesByIds'])
    ->name('genderdata.dataset-names')
    ->middleware('web');

     // Toggle Show/Hide for imported files (for both admin and user views)
Route::post('/enrollmentdata/toggle-show/{id}', [App\Http\Controllers\EnrollmentDataController::class, 'toggleShow'])->name('enrollmentdata.toggleShow');
Route::post('/genderdata/toggle-show/{id}', [GenderDataController::class, 'toggleShow'])->name('genderdata.toggleShow');
// Comprehensive diagnostic route for import/data issues
Route::get('/admin/debug-import', function() {
    try {
        $analysis = [];
        
        // 1. Check table schemas
        $analysis['schemas'] = [
            'upload_file_new' => DB::select('DESCRIBE upload_file_new'),
            'imported_file' => DB::select('DESCRIBE imported_file'),
            'enrollment' => DB::select('DESCRIBE enrollment'),
            'programs' => DB::select('DESCRIBE programs')
        ];
        
        // 2. Check foreign key relationships
        $analysis['foreign_keys'] = DB::select("
            SELECT 
                TABLE_NAME,
                COLUMN_NAME,
                CONSTRAINT_NAME,
                REFERENCED_TABLE_NAME,
                REFERENCED_COLUMN_NAME
            FROM information_schema.KEY_COLUMN_USAGE 
            WHERE TABLE_SCHEMA = DATABASE()
            AND REFERENCED_TABLE_NAME IS NOT NULL
            AND TABLE_NAME IN ('upload_file_new', 'imported_file', 'enrollment', 'programs')
        ");
        
        // 3. Check current data state
        $latestUpload = DB::table('upload_file_new')->latest('Id')->first();
        if ($latestUpload) {
            $importedFile = DB::table('imported_file')->where('UploadFileId', $latestUpload->Id)->first();
            
            if ($importedFile) {
                // Check raw enrollment data
                $enrollmentRecords = DB::table('enrollment')
                    ->where('ImportedFileId', $importedFile->Id)
                    ->get();
                
                $analysis['current_data'] = [
                    'upload_file' => $latestUpload,
                    'imported_file' => $importedFile,
                    'enrollment_records' => $enrollmentRecords,
                    'enrollment_count' => $enrollmentRecords->count(),
                    'total_students' => $enrollmentRecords->sum('EnrollmentCount'),
                    'programs_involved' => $enrollmentRecords->pluck('ProgramId')->unique()->values()->toArray()
                ];
                
                // Check if programs exist
                $programsData = DB::table('programs')
                    ->whereIn('Id', $enrollmentRecords->pluck('ProgramId'))
                    ->get();
                
                $analysis['programs_data'] = $programsData;
            }
        }
        
        // 4. Check for any data inconsistencies
        $analysis['data_integrity'] = [
            'enrollment_without_programs' => DB::table('enrollment as e')
                ->leftJoin('programs as p', 'e.ProgramId', '=', 'p.Id')
                ->whereNull('p.Id')
                ->count(),
            'imported_files_without_uploads' => DB::table('imported_file as if')
                ->leftJoin('upload_file_new as uf', 'if.UploadFileId', '=', 'uf.Id')
                ->whereNull('uf.Id')
                ->count(),
            'orphaned_enrollments' => DB::table('enrollment as e')
                ->leftJoin('imported_file as if', 'e.ImportedFileId', '=', 'if.Id')
                ->whereNull('if.Id')
                ->count()
        ];
        
        return response()->json($analysis, JSON_PRETTY_PRINT);
        
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()]);
    }
})->name('admin.debug.import');

// Graduation data routes
Route::get('/graduationdata', [GraduationDataController::class, 'index'])
     ->name('graduationdata.page')
     ->middleware('web');

Route::get('/graduationdata/variable', [GraduationDataController::class, 'variable'])
     ->name('graduationdata.variable')
     ->middleware('web');

Route::get('/graduationdata/step3', [GraduationDataController::class, 'step3'])
     ->name('graduationdata.step3')
     ->middleware('web');

Route::post('/graduationdata/export', [GraduationDataController::class, 'export'])
     ->name('graduationdata.export')
     ->middleware('web');

Route::get('/graduationdata/export/pdf', [GraduationDataController::class, 'exportPdf'])
     ->name('graduationdata.export.pdf')
     ->middleware('web');

Route::get('/graduationdata/export/excel', [GraduationDataController::class, 'exportExcel'])
     ->name('graduationdata.export.excel')
     ->middleware('web');

Route::get('/graduationdata/export/word', [GraduationDataController::class, 'exportWord'])
     ->name('graduationdata.export.word')
     ->middleware('web');

// Gender data routes
Route::get('/genderdata', [GenderDataController::class, 'index'])
     ->name('genderdata.page')
     ->middleware('web');

Route::get('/genderdata/variable', [GenderDataController::class, 'variable'])
     ->name('genderdata.variable')
     ->middleware('web');

Route::get('/genderdata/step3', [GenderDataController::class, 'step3'])
     ->name('genderdata.step3')
     ->middleware('web');

Route::post('/genderdata/export', [GenderDataController::class, 'export'])
     ->name('genderdata.export')
     ->middleware('web');

Route::get('/genderdata/export/pdf', [GenderDataController::class, 'exportPdf'])
     ->name('genderdata.export.pdf')
     ->middleware('web');

Route::get('/genderdata/export/excel', [GenderDataController::class, 'exportExcel'])
     ->name('genderdata.export.excel')
     ->middleware('web');

Route::get('/genderdata/export/word', [GenderDataController::class, 'exportWord'])
     ->name('genderdata.export.word')
     ->middleware('web');

// Dashboard Statistics API Routes (must be before the admin middleware group)
Route::get('/api/dashboard-statistics', [DashboardStatisticsController::class, 'index']);

// Enhanced Dashboard API Routes
Route::get('/api/enhanced-dashboard-statistics', [EnhancedDashboardController::class, 'getStatistics']);
Route::get('/api/recent-uploads', [EnhancedDashboardController::class, 'getRecentUploads']);
Route::get('/api/latest-feedback', [EnhancedDashboardController::class, 'getLatestFeedback']);

// Protected Dashboard API Routes (require authentication)
Route::middleware(['auth:admin'])->group(function () {
    Route::post('/api/validate-latest-dataset', [EnhancedDashboardController::class, 'validateLatestDataset']);
    Route::post('/api/publish-approved-datasets', [EnhancedDashboardController::class, 'publishApprovedDatasets']);
    Route::post('/api/run-data-quality-check', [EnhancedDashboardController::class, 'runDataQualityCheck']);
    Route::post('/api/uploads/{uploadId}/approve', [EnhancedDashboardController::class, 'approveUpload']);
    Route::get('/api/uploads/{uploadId}/download', [EnhancedDashboardController::class, 'downloadUpload']);
});

// Redirect root "/" to loading screen
Route::get('/', function () {
    return redirect()->route('loading.home');
});

// Route for the loading screen
Route::get('/loading-home', function () {
    return view('statistics.loadingHome');
})->name('loading.home');

// Actual home page
Route::get('/home', [StatisticsController::class, 'index'])->name('home');

// Other public pages
Route::view('/website', 'layouts.website')->name('website');
Route::view('/services', 'website.services')->name('services');
Route::get(
     '/statistics/{upload}/details',
     [StatisticsController::class, 'details']
   )->name('statistics.details');

// Statistics maintenance (admin list)
Route::get('/statistics/maintenance', [StatisticsController::class, 'maintenance'])
    ->middleware(CheckPermission::class . ':File_View')
    ->name('statistics.maintenance');

// Public statistics overview (cards + charts)
Route::get('/statistics', [StatisticsController::class, 'index'])
     ->name('statistics');

// Protected file operations (admin permissions)
Route::post('/statistics/upload', [StatisticsController::class, 'store'])
     ->middleware(CheckPermission::class . ':File_Upload')
     ->name('statistics.upload.store');

Route::get('/statistics/{upload}/edit', [StatisticsController::class, 'edit'])
     ->middleware(CheckPermission::class . ':File_Edit')
     ->name('statistics.edit');
Route::put('/statistics/{upload_id}', [StatisticsController::class, 'update'])
     ->middleware(CheckPermission::class . ':File_Edit')
     ->name('statistics.update');

// File Delete Routes (requires File_Delete permission)
Route::delete('/statistics/{upload_id}', [StatisticsController::class, 'destroy'])
     ->middleware(CheckPermission::class . ':File_Delete')
     ->name('statistics.destroy');

// File View Route (requires File_View permission)
Route::get('/statistics/{upload_id}', [StatisticsController::class, 'show'])
     ->middleware(CheckPermission::class . ':File_View')
     ->name('statistics.show');

// File Details Route (public, for details page)
Route::get('/statistics/{upload}/details', [StatisticsController::class, 'details'])
     ->name('statistics.details');
Route::get('/statistics/{upload}/export', [StatisticsController::class, 'exportExcel'])
     ->name('statistics.export');
Route::get('/statistics/{upload}/export-pdf', [StatisticsController::class, 'exportPdf'])
     ->name('statistics.export-pdf');

// Search
Route::get('/search', fn() => view('search-results', ['query'=>request('query')]))
     ->name('search');

// Debug delete operation
Route::get('/debug-delete/{id}', function($id) {
    try {
        echo "<h3>Debug Delete Operation for Upload File ID: {$id}</h3>";
        
        // Check if file exists
        $uploadFile = DB::table('upload_file_new')->where('Id', $id)->first();
        echo "<h4>Upload File:</h4>";
        echo "<pre>" . print_r($uploadFile, true) . "</pre>";
        
        if (!$uploadFile) {
            echo "<p style='color: red;'>Upload file not found!</p>";
            return;
        }
        
        // Check related imported files
        $importedFiles = DB::table('imported_file')->where('UploadFileId', $id)->get();
        echo "<h4>Related Imported Files (" . count($importedFiles) . "):</h4>";
        echo "<pre>" . print_r($importedFiles, true) . "</pre>";
        
        // Check related enrollment records
        foreach ($importedFiles as $importedFile) {
            $enrollments = DB::table('enrollment')
                ->where('ImportedFileId', $importedFile->Id)
                ->get();
            echo "<h4>Enrollments for Imported File {$importedFile->Id} (" . count($enrollments) . "):</h4>";
            if (count($enrollments) > 0) {
                echo "<pre>" . print_r($enrollments, true) . "</pre>";
            } else {
                echo "<p>No enrollment records found.</p>";
            }
        }
        
        // Test the delete queries without actually executing
        echo "<h4>Delete Queries (DRY RUN):</h4>";
        foreach ($importedFiles as $importedFile) {
            $query = "DELETE FROM enrollment WHERE ImportedFileId = {$importedFile->Id}";
            echo "<p>Enrollment: {$query}</p>";
        }
        
        $query2 = "DELETE FROM imported_file WHERE UploadFileId = {$id}";
        echo "<p>Imported File: {$query2}</p>";
        
        $query3 = "DELETE FROM upload_file_new WHERE Id = {$id}";
        echo "<p>Upload File: {$query3}</p>";
        
    } catch (Exception $e) {
        echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
        echo "<p style='color: red;'>Stack trace: " . $e->getTraceAsString() . "</p>";
    }
});

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Two-Factor Authentication Routes
Route::get('/2fa/verify', [AuthController::class, 'show2FAForm'])->name('2fa.verify');
Route::post('/2fa/verify', [AuthController::class, 'verify2FA'])->name('2fa.verify.submit');
Route::post('/2fa/resend', [AuthController::class, 'resend2FACode'])->name('2fa.resend');

// Device Verification Routes
use App\Http\Controllers\DeviceVerificationController;
Route::get('/device/verify/{token}', [DeviceVerificationController::class, 'verifyDevice'])->name('device.verify');
Route::get('/admin/device/check-current', [DeviceVerificationController::class, 'checkCurrentDevice'])->name('device.check-current')->middleware(['web', CheckAdminSession::class]);
Route::get('/admin/security/trusted-devices', [DeviceVerificationController::class, 'showTrustedDevices'])->name('admin.security.trusted-devices')->middleware(['web', CheckAdminSession::class]);
Route::post('/admin/device/{deviceId}/manage', [DeviceVerificationController::class, 'manageDevice'])->name('device.manage')->middleware(['web', CheckAdminSession::class]);
Route::get('/admin/security/verification-logs', [DeviceVerificationController::class, 'showVerificationLogs'])->name('admin.security.verification-logs')->middleware(['web', CheckAdminSession::class]);

// Debug route to check session
Route::get('/debug-session', function() {
    return response()->json([
        'session_data' => [
            'admin_id' => \Illuminate\Support\Facades\Session::get('admin_id'),
            'email' => \Illuminate\Support\Facades\Session::get('email'),
            'admin_role' => \Illuminate\Support\Facades\Session::get('admin_role'),
            '2fa_admin_id' => \Illuminate\Support\Facades\Session::get('2fa_admin_id'),
            'auth_check' => \Illuminate\Support\Facades\Auth::guard('admin')->check(),
            'auth_user' => \Illuminate\Support\Facades\Auth::guard('admin')->user() ? \Illuminate\Support\Facades\Auth::guard('admin')->user()->email : null,
        ],
        'session_id' => \Illuminate\Support\Facades\Session::getId(),
    ]);
})->name('debug.session');

// User creation (requires UserAccess)
Route::post('/users/store', [UserController::class, 'store'])
     ->middleware(CheckPermission::class . ':UserAccess')
     ->name('users.store');

// Check email availability (requires UserAccess)
Route::post('/users/check-email', [UserController::class, 'checkEmail'])
     ->middleware(CheckPermission::class . ':UserAccess')
     ->name('users.check-email');

// User update (requires UserAccess)
Route::put('/users/{admin_id}', [UserController::class, 'update'])
     ->middleware(CheckPermission::class . ':UserAccess')
     ->name('users.update');

// User deletion (requires UserAccess)
Route::delete('/users/{admin_id}', [UserController::class, 'destroy'])
     ->middleware(CheckPermission::class . ':UserAccess')
     ->name('users.destroy');

// Admin-panel (protected)
Route::middleware(CheckAdminSession::class)->group(function () {
    Route::view('/admin', 'layouts.admin')->name('admin.dashboard');
    Route::view('/upload', 'upload')->name('upload');
    
    // JWT Token Info Page
    Route::view('/admin/token-info', 'auth.token-info')->name('admin.token.info');
    Route::get('/university', fn() => view('layouts.university'))
    ->name('university');
Route::get('/degree', fn() => view('layouts.degree'))
    ->name('degree');
Route::get('/program', fn() => view('layouts.program'))
    ->name('program');
Route::get('/year', fn() => view('layouts.year'))
    ->name('year');
Route::get('/sanjuan', fn() => view('layouts.sanjuan'))
    ->name('sanjuan');
Route::get('/taguig', fn() => view('layouts.taguig'))
    ->name('taguig');
Route::get('/reports', fn() => view('layouts.reports'))
    ->name('reports');
Route::get('/printables', fn() => view('layouts.printables'))
    ->name('printables');

    Route::get('/admin/assign-roles', [RoleAssignmentController::class, 'index'])
         ->name('admin.assign-roles');
    Route::post('/admin/assign-roles', [RoleAssignmentController::class, 'assignRole'])
         ->name('admin.assign-roles.submit');

    Route::get('/roles', [rolesController::class, 'index'])
         ->middleware(CheckPermission::class . ':RolesAccess')
         ->name('roles.index');
    Route::post('/roles', [rolesController::class, 'store'])
         ->middleware(CheckPermission::class . ':RolesAccess')
         ->name('roles.store');
    Route::post('/roles/toggle/{role}', [rolesController::class, 'toggleStatus'])
         ->middleware(CheckPermission::class . ':RolesAccess')
         ->name('roles.toggle');
    Route::delete('/roles/{id}', [rolesController::class, 'destroy'])
         ->middleware(CheckPermission::class . ':RolesAccess')
         ->name('roles.destroy');

    Route::group(['prefix' => 'dan'], function () {
       Route::get('/users', [AdminController::class, 'index'])
           ->middleware(CheckPermission::class . ':User_Manage')
           ->name('dan.usersdb');
       Route::put('/admin/{admin_id}/role', [AdminController::class, 'updateRole'])
           ->middleware(CheckPermission::class . ':Role_Manage')
           ->name('dan.admin.role.update');
       Route::get('/roles', [rolesController::class, 'index'])
           ->middleware(CheckPermission::class . ':Role_Manage')
           ->name('dan.roles');
       Route::get('/permissions', [UserPermissionController::class, 'userpermissiondisplay'])
           ->middleware(CheckPermission::class . ':Permission_Manage')
           ->name('dan.userpermission');
           // Add Permission route (must be after all use statements)
       Route::post('/dan/permissions/add', [App\Http\Controllers\UserPermissionController::class, 'store'])->name('permissions.store')->middleware('checkpermission:UserAccess');

       Route::put('/admin/{admin_id}/permissions', [UserPermissionController::class, 'updatePermissions'])
             ->middleware(CheckPermission::class . ':UserAccess');
    });

    Route::get('/dan/admin', [\App\Http\Controllers\AdminController::class, 'index'])->name('admin.index');

    // Campus Management (AddCampus permission required)
    Route::get('/campuses', [CampusController::class, 'index'])
        ->middleware(CheckPermission::class . ':AddCampus')
        ->name('campuses.index');
    Route::post('/campuses', [CampusController::class, 'store'])
        ->middleware(CheckPermission::class . ':AddCampus')
        ->name('campuses.store');
    Route::put('/campuses/{campus}', [CampusController::class, 'update'])
        ->middleware(CheckPermission::class . ':AddCampus')
        ->name('campuses.update');
    Route::delete('/campuses/{campus}', [CampusController::class, 'destroy'])
        ->middleware(CheckPermission::class . ':AddCampus')
        ->name('campuses.destroy');

    // Move maintenance-related routes to management.php

}); // <-- closes Route::middleware(CheckAdminSession::class)->group

// AJAX search for admins (real-time)
Route::get('/dan/admin/search', [\App\Http\Controllers\AdminController::class, 'ajaxSearch'])
    ->middleware(CheckPermission::class . ':RolesAccess')
    ->name('dan.admin.ajaxsearch');

// Miscellaneous pages.
Route::get('/gender', fn() => view('gender.page'))
     ->name('gender.page');

Route::get('/enrollment', fn() => view('enrollment.page'))
     ->name('enrollment.page');

// Email notification routes with upload statistics
Route::get('/email-notification', [EmailController::class, 'showEmailForm'])
     ->name('email.notification');

// Email Form with Upload Statistics (same controller method, different route name)
Route::get('/email/form', [EmailController::class, 'showEmailForm'])->name('email.form');

// Email Notification Send (replace dummy closure with controller)
Route::post('/email/send', [EmailController::class, 'sendEmail'])->name('email.send');

// AJAX endpoint for upload statistics
Route::get('/email/statistics', [EmailController::class, 'getUploadStatisticsAjax'])->name('email.statistics');

// API endpoints
Route::get('/api/graduation-data', [StatisticsController::class, 'getGraduationData']);
Route::get('/api/gender-distribution', [StatisticsController::class, 'getGenderDistribution']);
Route::get('/api/enrollment-data', [StatisticsController::class, 'getEnrollmentData']);

// TEMPORARY ROUTES FOR NAVBAR BUTTONS (for UI testing)
Route::view('/analytics', 'layouts.blank')->name('analytics');
Route::get('/audit-logs', [AuditLogController::class, 'index'])
    ->middleware(CheckPermission::class . ':AuditLog_View')
    ->name('audit.logs');
Route::post('/audit/download/excel', [AuditLogController::class, 'downloadExcel'])->name('audit.download.excel');
Route::post('/audit/download/pdf', [AuditLogController::class, 'downloadPDF'])->name('audit.download.pdf');

// Password Reset Routes (cleaned up, middleware temporarily removed for testing)
Route::get('/forgot-password', [AuthController::class, 'showForgotPasswordForm'])
     ->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])
     ->name('password.email');
Route::get('/reset-password/{token}', [AuthController::class, 'showResetForm'])
     ->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])
     ->name('password.update');

// Move these routes outside of admin-protected/statistics folder for public access:
Route::get('/graduation-data', [StatisticsController::class, 'graduationTable'])->name('public.graduation');
Route::get('/gender-data', [StatisticsController::class, 'genderTable'])->name('public.gender');
Route::get('/enrollment-data', [StatisticsController::class, 'enrollmentTable'])->name('public.enrollment');

// Gender data management routes
Route::middleware(['auth:admin'])->group(function () {
    Route::get('/admin/gender-data', [GenderDataController::class, 'index'])->name('gender.index');
    Route::get('/admin/gender-statistics', [GenderDataController::class, 'statistics'])->name('gender.statistics');
});

// Add this single resource route for dynamic CRUD
Route::resource('bulletin-posts', BulletinPostController::class)->names([
    'index'   => 'bulletin.posts.index',
    'create'  => 'bulletin.posts.create',
    'store'   => 'bulletin.posts.store',
    'show'    => 'bulletin.show', // <-- change here
    'edit'    => 'bulletin.posts.edit',
    'update'  => 'bulletin.posts.update',
    'destroy' => 'bulletin.posts.destroy',
]);

// Public paginated bulletin posts for website "Latest Releases"
Route::get('/latest-releases', [BulletinPostController::class, 'publicIndex'])->name('latest.releases');

// Do NOT send DELETE requests to /bulletin-posts or /bulletin-posts/{id}.
// To delete, use the admin route: /maintenance/bulletin-posts/{id} with DELETE method.
// Example (for admin): <form action="/maintenance/bulletin-posts/123" method="POST">@method('DELETE')</form>

// Public statistics routes - place these BEFORE any protected routes
Route::get('/statistics/graduation', [StatisticsController::class, 'graduation'])
    ->name('statistics.graduation');
Route::get('/statistics/gender', [StatisticsController::class, 'gender'])
    ->name('statistics.gender');
Route::get('/statistics/enrollment', [StatisticsController::class, 'enrollment'])
    ->name('statistics.enrollment');

// File View Route (requires File_View permission)
// This must come AFTER the public statistics routes above!
Route::get('/statistics/{upload_id}', [StatisticsController::class, 'show'])
    ->middleware(CheckPermission::class . ':File_View')
    ->name('statistics.show');

// Update bulletin routes
Route::get('/bulletin', [bulletinController::class, 'index'])->name('bulletin.index');
Route::get('/bulletin/all', [bulletinController::class, 'all'])->name('bulletin.all');
Route::get('/bulletin/{id}', [bulletinController::class, 'show'])->name('bulletin.show');

// IMPORTANT: If your file names may contain slashes or dots, use a "where" constraint to match the full file name.
Route::get('/bulletin/posts/file/{file}', [\App\Http\Controllers\BulletinPostController::class, 'serveFile'])
    ->where('file', '.*')
    ->name('bulletin.posts.file');

// Route to return PDF as images (array of URLs for each page)
// NOTE: This route must accept the post ID, not the file name.
Route::get('/bulletin/posts/file-images/{post}', [BulletinPostController::class, 'fileImages'])
    ->where('post', '[0-9]+')
    ->name('bulletin.posts.file-images');

Route::middleware(CheckPermission::class . ':RolesAccess')->group(function () {
    Route::get('/dan/roles/{role}/edit', [rolesController::class, 'edit']);
    Route::put('/dan/roles/{role}', [rolesController::class, 'update']);
    Route::delete('/dan/roles/{role}', [rolesController::class, 'destroy'])->name('roles.destroy'); // Add this line
});

// Publicly accessible download route for bulletin post files
Route::get('/bulletin-posts/download/{filename}', [BulletinPostController::class, 'download'])
    ->name('bulletin.posts.download')
    ->where('filename', '.*');  // Allow any characters in filename

// Public Statistics Routes
Route::group(['prefix' => 'statistics', 'as' => 'statistics.'], function () {
    Route::get('/graduation', [App\Http\Controllers\StatisticsController::class, 'graduation'])->name('graduation');
    Route::get('/gender', [App\Http\Controllers\StatisticsController::class, 'gender'])->name('gender');
    Route::get('/enrollment', [App\Http\Controllers\StatisticsController::class, 'enrollment'])->name('enrollment');
});

// Admin Upload Routes
Route::prefix('admin')->middleware(['auth:admin'])->group(function () {
    // Upload statistics routes
    Route::get('upload', [StatisticsController::class, 'uploadForm'])->name('admin.upload.form');
    Route::get('upload-statistics', [DataUploadController::class, 'showSimpleUploadForm'])->name('admin.upload.statistics');
    Route::post('upload/preview', [DataUploadController::class, 'previewExcel'])->name('admin.upload.preview');
    Route::post('upload/process', [DataUploadController::class, 'processUpload'])->name('admin.upload.process');
    Route::post('upload/simple', [DataUploadController::class, 'processSimpleUpload'])->name('admin.upload.simple');
    Route::post('check-duplicate-upload', [DataUploadController::class, 'checkDuplicateUpload'])->name('admin.check.duplicate');
    Route::get('analyze-duplicates', [StatisticsController::class, 'analyzeDuplicates'])->name('admin.analyze.duplicates');
    
    // Data validation routes
    Route::get('validate/file/{upload_id}', [\App\Http\Controllers\Admin\DataValidationController::class, 'compareFileData'])->name('admin.validate.file');
    Route::get('validate/debug/{upload_id}', [\App\Http\Controllers\Admin\DataValidationController::class, 'debugProgramMatching'])->name('admin.validate.debug');
    Route::get('validate/analyze/{upload_id}', [\App\Http\Controllers\Admin\DataValidationController::class, 'analyzeFileProcessing'])->name('admin.validate.analyze');
    Route::get('validate/isolate/{upload_id}', [\App\Http\Controllers\Admin\DataValidationController::class, 'isolateImportData'])->name('admin.validate.isolate');
    Route::post('validate/fix/{upload_id}', [\App\Http\Controllers\Admin\DataValidationController::class, 'fixDataContamination'])->name('admin.validate.fix');
    Route::post('validate/excel-preview', [\App\Http\Controllers\Admin\DataValidationController::class, 'previewRawExcel'])->name('admin.validate.excel');
    Route::get('validate/accuracy-report', [\App\Http\Controllers\Admin\DataValidationController::class, 'generateAccuracyReport'])->name('admin.validate.report');
});

// Feedback Routes
use App\Http\Controllers\FeedbackController;

// Public feedback submission
Route::post('/feedback/submit', [FeedbackController::class, 'submit'])->name('feedback.submit')->middleware('web');

// Admin feedback management routes (requires admin authentication)
Route::middleware(['web', CheckAdminSession::class])->prefix('admin/feedback')->name('admin.feedback.')->group(function () {
    Route::get('/', [FeedbackController::class, 'index'])->name('index');
    Route::get('/{feedback}', [FeedbackController::class, 'show'])->name('show');
    Route::put('/{feedback}/status', [FeedbackController::class, 'updateStatus'])->name('update-status');
    Route::delete('/{feedback}', [FeedbackController::class, 'destroy'])->name('destroy');
    Route::get('/export/csv', [FeedbackController::class, 'export'])->name('export');
    Route::get('/statistics/data', [FeedbackController::class, 'statistics'])->name('statistics');
});

// Include debug routes (only for development)
if (app()->environment(['local', 'testing'])) {
    require __DIR__.'/debug.php';
}

// Test route for error handling (remove in production)
if (config('app.debug')) {
    Route::get('/test-error', function() {
        throw new \Exception('This is a test error to verify error handling is working properly.');
    })->name('test.error');
    
    Route::get('/test-ajax-error', function() {
        if (request()->expectsJson()) {
            throw new \Exception('This is a test AJAX error.');
        }
        return response()->json(['message' => 'Send AJAX request to test error handling']);
    })->name('test.ajax.error');
}
