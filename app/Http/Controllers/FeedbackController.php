<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Carbon\Carbon;

class FeedbackController extends Controller
{
    /**
     * Submit feedback from public users
     */
    public function submit(Request $request)
    {
        // Rate limiting to prevent spam
        $key = 'feedback-submit:' . $request->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);
            return response()->json([
                'message' => "Too many feedback submissions. Please try again in {$seconds} seconds."
            ], 429);
        }

        // Validate the request
        $validator = Validator::make($request->all(), [
            'name' => 'required_if:anonymous,false|nullable|string|max:255|regex:/^[a-zA-Z\s\.\-\']+$/',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:500',
            'message' => 'required|string|min:10|max:5000',
            'category' => 'required|string|in:' . implode(',', array_keys(Feedback::CATEGORIES)),
            'rating' => 'nullable|integer|min:1|max:5',
            'anonymous' => 'boolean'
        ], [
            'name.regex' => 'Name can only contain letters, spaces, dots, hyphens, and apostrophes.',
            'name.required_if' => 'Name is required when not submitting anonymously.',
            'message.min' => 'Message must be at least 10 characters long.',
            'message.max' => 'Message cannot exceed 5000 characters.',
            'category.in' => 'Please select a valid category.'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Please correct the errors below.',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Create feedback record using model method
            $feedback = Feedback::createFromSubmission($request->all());

            // Log the feedback submission
            Log::info('New feedback submitted', [
                'feedback_id' => $feedback->id,
                'category' => $feedback->category,
                'email' => $feedback->email,
                'ip' => $request->ip()
            ]);

            // Increment rate limiter
            RateLimiter::hit($key, 300); // 5 minutes timeout

            return response()->json([
                'message' => 'Thank you for your feedback! We will review it shortly.',
                'feedback_id' => $feedback->id
            ], 201);

        } catch (\InvalidArgumentException $e) {
            // Handle validation errors from model
            return response()->json([
                'message' => 'Please provide a valid email address.',
                'errors' => ['email' => ['Invalid email format']]
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error submitting feedback', [
                'error' => $e->getMessage(),
                'request_data' => $request->except(['message']), // Don't log sensitive message content
                'ip' => $request->ip()
            ]);

            return response()->json([
                'message' => 'We encountered an error while processing your feedback. Please try again later.'
            ], 500);
        }
    }

    /**
     * Display feedback list for administrators
     */
    public function index(Request $request)
    {
        // Prepare filters from request
        $filters = [
            'status' => $request->input('status'),
            'category' => $request->input('category'),
            'search' => $request->input('search'),
            'date_from' => $request->input('date_from'),
            'date_to' => $request->input('date_to')
        ];

        // Get sorting parameters
        $sortColumn = $request->get('sort_column', 'created_at');
        $sortDirection = $request->get('sort_direction', 'desc');

        // Get filtered and paginated feedback using model method
        $feedback = Feedback::getFilteredPaginated($filters, $sortColumn, $sortDirection, 20);
        
        // Get statistics
        $statistics = Feedback::getStatistics();

        // Handle AJAX requests
        if ($request->ajax()) {
            try {
                // Check if this is a stats refresh request
                $isStatsRefresh = $request->header('Accept') === 'application/json' && 
                                 $request->header('X-Requested-With') === 'XMLHttpRequest' &&
                                 !$request->hasAny(['sort_column', 'sort_direction']);
                
                if ($isStatsRefresh) {
                    // Return just the statistics for refresh
                    return response()->json([
                        'success' => true,
                        'statistics' => $statistics
                    ]);
                }
                
                // Regular table update request
                $html = view('admin.feedback.partials.table-rows', compact('feedback'))->render();
                
                return response()->json([
                    'success' => true,
                    'html' => $html,
                    'statistics' => $statistics
                ]);
            } catch (\Exception $e) {
                Log::error('AJAX feedback index error: ' . $e->getMessage());
                return response()->json([
                    'success' => false,
                    'message' => 'Error loading feedback data'
                ], 500);
            }
        }

        return view('admin.feedback.index', compact('feedback', 'statistics'));
    }

    /**
     * Show specific feedback details
     */
    public function show(Feedback $feedback)
    {
        $feedback->load('admin');
        return view('admin.feedback.show', compact('feedback'));
    }

    /**
     * Update feedback status
     */
    public function updateStatus(Request $request, Feedback $feedback)
    {
        $validator = Validator::make($request->all(), [
            'status' => 'required|string|in:' . implode(',', array_keys(Feedback::STATUSES)),
            'admin_notes' => 'nullable|string|max:1000'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Invalid data provided.',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $adminId = auth('admin')->id();
            $notes = $request->admin_notes ? strip_tags(trim($request->admin_notes)) : null;

            $feedback->updateStatus($request->status, $adminId, $notes);

            Log::info('Feedback status updated', [
                'feedback_id' => $feedback->id,
                'old_status' => $feedback->getOriginal('status'),
                'new_status' => $request->status,
                'admin_id' => $adminId
            ]);

            return response()->json([
                'message' => 'Feedback status updated successfully.',
                'feedback' => $feedback->fresh(['admin'])
            ]);

        } catch (\Exception $e) {
            Log::error('Error updating feedback status', [
                'feedback_id' => $feedback->id,
                'error' => $e->getMessage(),
                'admin_id' => auth('admin')->id()
            ]);

            return response()->json([
                'message' => 'Error updating feedback status. Please try again.'
            ], 500);
        }
    }

    /**
     * Delete feedback (soft delete)
     */
    public function destroy(Feedback $feedback)
    {
        try {
            $feedback->delete();

            Log::info('Feedback deleted', [
                'feedback_id' => $feedback->id,
                'admin_id' => auth('admin')->id()
            ]);

            return response()->json([
                'message' => 'Feedback deleted successfully.'
            ]);

        } catch (\Exception $e) {
            Log::error('Error deleting feedback', [
                'feedback_id' => $feedback->id,
                'error' => $e->getMessage(),
                'admin_id' => auth('admin')->id()
            ]);

            return response()->json([
                'message' => 'Error deleting feedback. Please try again.'
            ], 500);
        }
    }

    /**
     * Get feedback statistics (API endpoint for dashboard widgets)
     */
    public function statistics()
    {
        try {
            $statistics = Feedback::getStatistics();
            return response()->json($statistics);
        } catch (\Exception $e) {
            Log::error('Error fetching feedback statistics', [
                'error' => $e->getMessage()
            ]);
            
            return response()->json([
                'message' => 'Error fetching statistics.'
            ], 500);
        }
    }

    /**
     * Export feedback data
     */
    public function export(Request $request)
    {
        try {
            // Prepare filters from request
            $filters = [
                'status' => $request->input('status'),
                'category' => $request->input('category'),
                'search' => $request->input('search'),
                'date_from' => $request->input('date_from'),
                'date_to' => $request->input('date_to')
            ];

            // Get filtered feedback using model method
            $feedback = Feedback::getFilteredForExport($filters);

            $filename = 'feedback_export_' . date('Y-m-d_H-i-s') . '.csv';
            
            $headers = [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            ];

            $callback = function() use ($feedback) {
                $file = fopen('php://output', 'w');
                
                // CSV Headers
                fputcsv($file, [
                    'ID', 'Name', 'Email', 'Category', 'Subject', 'Message', 
                    'Rating', 'Status', 'Admin Notes', 'Created At', 'Resolved At'
                ]);

                // CSV Data
                foreach ($feedback as $item) {
                    fputcsv($file, [
                        $item->id,
                        $item->name,
                        $item->email,
                        $item->category_label,
                        $item->subject,
                        $item->message,
                        $item->rating ?? 'N/A',
                        $item->status_label,
                        $item->admin_notes ?? '',
                        $item->created_at->format('Y-m-d H:i:s'),
                        $item->resolved_at ? $item->resolved_at->format('Y-m-d H:i:s') : ''
                    ]);
                }

                fclose($file);
            };

            return response()->stream($callback, 200, $headers);

        } catch (\Exception $e) {
            Log::error('Error exporting feedback data', [
                'error' => $e->getMessage(),
                'admin_id' => auth('admin')->id()
            ]);

            return redirect()->back()->with('error', 'Error exporting data. Please try again.');
        }
    }
}