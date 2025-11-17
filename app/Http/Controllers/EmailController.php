<?php

namespace App\Http\Controllers;

use App\Mail\DynamicEmail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\Campus;
use App\Models\SchoolYear;
use App\Models\Semester;

class EmailController extends Controller
{
    public function showEmailForm(Request $request)
    {
        try {
            // Get all campuses, school years, and semesters for filters
            $campuses = Campus::orderBy('campus_name')->get();
            $schoolYears = SchoolYear::orderBy('school_year', 'desc')->get();
            $semesters = Semester::orderBy('semester_id')->get();
            
            // Get filter values - default to current/latest school year if not specified
            $selectedSchoolYear = $request->input('school_year_id');
            $selectedSemester = $request->input('semester_id');
            
            // If no filters selected, use the latest school year by default
            if (!$selectedSchoolYear && $schoolYears->isNotEmpty()) {
                $selectedSchoolYear = $schoolYears->first()->school_year_id;
            }
            
            // Fetch upload statistics
            $uploadStats = $this->getUploadStatistics($selectedSchoolYear, $selectedSemester);
            
            return view('email-form', compact('campuses', 'schoolYears', 'semesters', 'uploadStats', 'selectedSchoolYear', 'selectedSemester'));
        } catch (\Exception $e) {
            // Log the error
            Log::error('Email form error: ' . $e->getMessage());
            
            // Return view with empty data to prevent 500 error
            return view('email-form', [
                'campuses' => collect([]),
                'schoolYears' => collect([]),
                'semesters' => collect([]),
                'uploadStats' => collect([]),
                'selectedSchoolYear' => null,
                'selectedSemester' => null
            ])->with('error', 'Unable to load upload statistics. Please try again later.');
        }
    }
    
    public function getUploadStatistics($schoolYearId = null, $semesterId = null)
    {
        // Build the subquery for upload statistics
        $subquery = DB::table('imported_file as if')
            ->join('upload_file_new as uf', 'if.UploadFileId', '=', 'uf.Id')
            ->leftJoin('admin as a', 'uf.CreatedBy', '=', 'a.admin_id')
            ->select(
                'if.CampusId',
                'uf.CreatedBy as uploader_admin_id',
                DB::raw('COUNT(DISTINCT if.Id) as total_uploads'),
                DB::raw('SUM(CASE WHEN if.isShow = 1 THEN 1 ELSE 0 END) as approved_uploads'),
                DB::raw('GROUP_CONCAT(
                    DISTINCT CONCAT(
                        uf.Filename, 
                        " (", 
                        CASE WHEN if.isShow = 1 THEN "Approved" ELSE "Pending" END,
                        ") by ",
                        COALESCE(CONCAT(a.first_name, " ", a.last_name), "Unknown")
                    )
                    ORDER BY uf.CreatedOn DESC
                    SEPARATOR "|||"
                ) as upload_details')
            )
            ->groupBy('if.CampusId', 'uf.CreatedBy');
        
        // Apply filters if provided
        if ($schoolYearId) {
            $subquery->where('if.SchoolYearId', $schoolYearId);
        }
        
        if ($semesterId) {
            $subquery->where('if.SemesterId', $semesterId);
        }
        
        // Main query joining campuses with upload statistics
        // Get the admin who actually uploaded (from CreatedBy in upload_file_new)
        $results = DB::table('campuses as c')
            ->leftJoinSub($subquery, 'stats', function($join) {
                $join->on('c.campus_id', '=', 'stats.CampusId');
            })
            ->leftJoin('admin as uploader', 'stats.uploader_admin_id', '=', 'uploader.admin_id')
            ->select(
                'c.campus_id',
                'c.campus_name',
                'uploader.email as campus_email',
                DB::raw('COALESCE(stats.total_uploads, 0) as total_uploads'),
                DB::raw('COALESCE(stats.approved_uploads, 0) as approved_uploads'),
                'stats.upload_details'
            )
            ->orderBy('c.campus_name')
            ->get();
        
        // Now get all campus admins who didn't upload
        // Get the specific admin IDs who uploaded (not just campus IDs)
        $uploadedAdminIds = $results->where('total_uploads', '>', 0)
            ->pluck('campus_email')
            ->filter()
            ->toArray();
        
        $nonUploaders = DB::table('admin as a')
            ->join('campuses as c', 'a.campus_id', '=', 'c.campus_id')
            ->select(
                'c.campus_id',
                'c.campus_name',
                'a.email as campus_email',
                DB::raw('0 as total_uploads'),
                DB::raw('0 as approved_uploads'),
                DB::raw('NULL as upload_details')
            )
            ->whereNotNull('a.email')
            ->where('a.email', '!=', '')
            ->whereNull('a.deleted_at')
            ->when(!empty($uploadedAdminIds), function($query) use ($uploadedAdminIds) {
                return $query->whereNotIn('a.email', $uploadedAdminIds);
            })
            ->orderBy('c.campus_name')
            ->get();
        
        // Merge the results
        $allResults = $results->where('total_uploads', '>', 0)->merge($nonUploaders);
        
        return $allResults->sortBy('campus_name')->values();
    }
    
    public function getUploadStatisticsAjax(Request $request)
    {
        $schoolYearId = $request->input('school_year_id');
        $semesterId = $request->input('semester_id');
        
        $uploadStats = $this->getUploadStatistics($schoolYearId, $semesterId);
        
        return response()->json([
            'success' => true,
            'stats' => $uploadStats
        ]);
    }

    public function sendEmail(Request $request)
    {
        $recipientType = $request->input('recipient_type');
        
        // Validate based on recipient type
        if ($recipientType === 'custom') {
            // Custom mode - validate emails as comma-separated string
            $request->validate([
                'emails' => 'required|string',
                'message' => 'required|string',
                'school_year_id' => 'nullable|exists:school_years,school_year_id',
                'semester_id' => 'nullable|exists:dimsemester,semester_id',
            ]);
            
            // Convert comma-separated string to array and clean
            $emailString = $request->input('emails');
            $recipients = array_filter(array_map('trim', explode(',', $emailString)));
            
            // Validate each email format
            foreach ($recipients as $email) {
                if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    return back()->withErrors(['emails' => "Invalid email format: {$email}"])->withInput();
                }
            }
        } else {
            // Auto mode - emails come as hidden input
            $request->validate([
                'emails' => 'required|string',
                'message' => 'required|string',
                'recipient_type' => 'required|in:success,reminder',
                'school_year_id' => 'nullable|exists:school_years,school_year_id',
                'semester_id' => 'nullable|exists:dimsemester,semester_id',
            ]);
            
            // Convert comma-separated string to array
            $emailString = $request->input('emails');
            $recipients = array_filter(array_map('trim', explode(',', $emailString)));
        }
        
        if (empty($recipients)) {
            return back()->withErrors(['emails' => 'No valid email addresses provided.'])->withInput();
        }
        
        // Validate each email exists in admin table (only for non-custom mode)
        if ($recipientType !== 'custom') {
            foreach ($recipients as $email) {
                $adminExists = \App\Models\Admin::where('email', $email)
                    ->whereNull('deleted_at')
                    ->exists();
                
                if (!$adminExists) {
                    return back()->withErrors(['emails' => "Email {$email} is not a registered admin."])->withInput();
                }
            }
        }
        
        // Get upload statistics for the selected filters
        $uploadStats = $this->getUploadStatistics(
            $request->input('school_year_id'),
            $request->input('semester_id')
        );
        
        // Get school year and semester names
        $schoolYearName = $request->input('school_year_id') 
            ? SchoolYear::find($request->input('school_year_id'))->school_year 
            : 'All School Years';
        $semesterName = $request->input('semester_id') 
            ? Semester::find($request->input('semester_id'))->semester_type 
            : 'All Semesters';
        
        // Prepare email data with actual upload statistics
        $emailData = [
            'message' => $request->input('message'),
            'uploadStats' => $uploadStats,
            'schoolYear' => $schoolYearName,
            'semester' => $semesterName,
            'totalCampuses' => $uploadStats->count(),
            'campusesWithUploads' => $uploadStats->where('total_uploads', '>', 0)->count(),
            'totalUploads' => $uploadStats->sum('total_uploads'),
            'totalApproved' => $uploadStats->sum('approved_uploads'),
            'recipientType' => $recipientType,
        ];

        // Send emails to all recipients
        $successCount = 0;
        $failedEmails = [];
        
        foreach ($recipients as $email) {
            try {
                Mail::to($email)->send(new DynamicEmail($emailData));
                $successCount++;
            } catch (\Exception $e) {
                $failedEmails[] = $email;
                Log::error("Failed to send email to {$email}: " . $e->getMessage());
            }
        }
        
        if ($successCount > 0) {
            $message = "Successfully sent {$successCount} email(s)";
            if (!empty($failedEmails)) {
                $message .= " (Failed: " . implode(', ', $failedEmails) . ")";
            }
            return back()->with('success', $message);
        } else {
            return back()->withErrors(['emails' => 'Failed to send any emails. Please check the logs.'])->withInput();
        }
    }
}
