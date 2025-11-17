<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Feedback extends Model
{

    protected $table = 'feedback';

    protected $fillable = [
        'name',
        'email',
        'subject',
        'message',
        'rating',
        'category',
        'status',
        'ip_address',
        'user_agent',
        'admin_notes',
        'admin_id',
        'resolved_at'
    ];

    protected $casts = [
        'rating' => 'integer',
        'admin_id' => 'integer',
        'resolved_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    protected $dates = [
        'resolved_at',
        'created_at',
        'updated_at'
    ];

    // Define the valid categories
    const CATEGORIES = [
        'general_feedback' => 'General Feedback',
        'bug_report' => 'Bug Report',
        'feature_request' => 'Feature Request',
        'suggestion' => 'Suggestion',
        'complaint' => 'Complaint'
    ];

    // Define the valid statuses
    const STATUSES = [
        'pending' => 'Pending',
        'reviewed' => 'Reviewed',
        'resolved' => 'Resolved',
        'archived' => 'Archived'
    ];

    /**
     * Get the admin who handled this feedback
     */
    public function admin()
    {
        return $this->belongsTo(\App\Models\Admin::class, 'admin_id');
    }

    /**
     * Scope for filtering by status
     */
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope for filtering by category
     */
    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    /**
     * Scope for recent feedback (last 30 days)
     */
    public function scopeRecent($query)
    {
        return $query->where('created_at', '>=', Carbon::now()->subDays(30));
    }

    /**
     * Scope for searching in feedback content
     */
    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%")
              ->orWhere('subject', 'like', "%{$search}%")
              ->orWhere('message', 'like', "%{$search}%");
        });
    }

    /**
     * Get the category label
     */
    public function getCategoryLabelAttribute()
    {
        return self::CATEGORIES[$this->category] ?? $this->category;
    }

    /**
     * Get the status label
     */
    public function getStatusLabelAttribute()
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    /**
     * Get the status badge color
     */
    public function getStatusBadgeColorAttribute()
    {
        return match($this->status) {
            'pending' => 'bg-warning text-dark',
            'reviewed' => 'bg-info text-white',
            'resolved' => 'bg-success text-white',
            'archived' => 'bg-secondary text-white',
            default => 'bg-primary text-white'
        };
    }

    /**
     * Get the category badge color
     */
    public function getCategoryBadgeColorAttribute()
    {
        return match($this->category) {
            'bug_report' => 'bg-danger text-white',
            'feature_request' => 'bg-info text-white',
            'complaint' => 'bg-warning text-dark',
            'suggestion' => 'bg-success text-white',
            'general_feedback' => 'bg-primary text-white',
            default => 'bg-secondary text-white'
        };
    }

    /**
     * Get formatted rating display
     */
    public function getRatingDisplayAttribute()
    {
        if (!$this->rating) {
            return 'No rating';
        }
        
        $stars = str_repeat('★', $this->rating) . str_repeat('☆', 5 - $this->rating);
        return $stars . ' (' . $this->rating . '/5)';
    }

    /**
     * Mark feedback as resolved
     */
    public function markAsResolved($adminId = null, $notes = null)
    {
        $this->update([
            'status' => 'resolved',
            'admin_id' => $adminId,
            'admin_notes' => $notes,
            'resolved_at' => Carbon::now()
        ]);
    }

    /**
     * Update feedback status
     */
    public function updateStatus($status, $adminId = null, $notes = null)
    {
        $updateData = [
            'status' => $status,
            'admin_id' => $adminId,
        ];

        if ($notes) {
            $updateData['admin_notes'] = $notes;
        }

        if ($status === 'resolved' && !$this->resolved_at) {
            $updateData['resolved_at'] = Carbon::now();
        }

        $this->update($updateData);
    }

    /**
     * Apply filters to a query based on request parameters
     */
    public static function applyFilters($query, $filters)
    {
        // Status filter
        if (!empty($filters['status']) && array_key_exists($filters['status'], self::STATUSES)) {
            $query->where('status', $filters['status']);
        }

        // Category filter
        if (!empty($filters['category']) && array_key_exists($filters['category'], self::CATEGORIES)) {
            $query->where('category', $filters['category']);
        }

        // Search filter
        if (!empty($filters['search'])) {
            $search = trim($filters['search']);
            if (strlen($search) >= 2) {
                $query->search($search);
            }
        }

        // Date range filters
        if (!empty($filters['date_from'])) {
            try {
                $dateFrom = Carbon::parse($filters['date_from'])->startOfDay();
                $query->where('created_at', '>=', $dateFrom);
            } catch (\Exception $e) {
                // Invalid date format - skip filter
            }
        }

        if (!empty($filters['date_to'])) {
            try {
                $dateTo = Carbon::parse($filters['date_to'])->endOfDay();
                $query->where('created_at', '<=', $dateTo);
            } catch (\Exception $e) {
                // Invalid date format - skip filter
            }
        }

        return $query;
    }

    /**
     * Apply sorting to a query with validation
     */
    public static function applySorting($query, $sortColumn = 'created_at', $sortDirection = 'desc')
    {
        // Validate sort column to prevent SQL injection
        $allowedColumns = ['name', 'email', 'subject', 'category', 'status', 'rating', 'created_at'];
        if (!in_array($sortColumn, $allowedColumns)) {
            $sortColumn = 'created_at';
        }

        // Validate sort direction
        if (!in_array(strtolower($sortDirection), ['asc', 'desc'])) {
            $sortDirection = 'desc';
        }

        return $query->orderBy($sortColumn, $sortDirection);
    }

    /**
     * Get filtered and paginated feedback for admin interface
     */
    public static function getFilteredPaginated($filters = [], $sortColumn = 'created_at', $sortDirection = 'desc', $perPage = 20)
    {
        $query = self::query()->with('admin');
        
        // Apply filters
        $query = self::applyFilters($query, $filters);
        
        // Apply sorting
        $query = self::applySorting($query, $sortColumn, $sortDirection);
        
        return $query->paginate($perPage);
    }

    /**
     * Get filtered feedback for export (no pagination)
     */
    public static function getFilteredForExport($filters = [])
    {
        $query = self::query()->with('admin');
        
        // Apply same filters as index
        $query = self::applyFilters($query, $filters);
        
        return $query->orderBy('created_at', 'desc')->get();
    }

    /**
     * Get feedback statistics
     */
    public static function getStatistics()
    {
        return [
            'total' => self::count(),
            'pending' => self::where('status', 'pending')->count(),
            'reviewed' => self::where('status', 'reviewed')->count(),
            'resolved' => self::where('status', 'resolved')->count(),
            'archived' => self::where('status', 'archived')->count(),
            'recent' => self::recent()->count(),
            'avg_rating' => self::whereNotNull('rating')->avg('rating'),
            'by_category' => self::selectRaw('category, COUNT(*) as count')
                              ->groupBy('category')
                              ->pluck('count', 'category')
                              ->toArray()
        ];
    }

    /**
     * Create sanitized feedback data for submission
     */
    public static function createFromSubmission($requestData)
    {
        // Handle anonymous submissions
        $isAnonymous = $requestData['anonymous'] ?? false;
        $name = $isAnonymous ? 'Anonymous' : strip_tags(trim($requestData['name']));
        
        // Sanitize input data
        $sanitizedData = [
            'name' => $name,
            'email' => filter_var(trim($requestData['email']), FILTER_SANITIZE_EMAIL),
            'subject' => strip_tags(trim($requestData['subject'])),
            'message' => strip_tags(trim($requestData['message'])),
            'category' => $requestData['category'],
            'rating' => !empty($requestData['rating']) ? (int) $requestData['rating'] : null,
            'status' => 'pending',
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent()
        ];

        // Validate email after sanitization
        if (!filter_var($sanitizedData['email'], FILTER_VALIDATE_EMAIL)) {
            throw new \InvalidArgumentException('Invalid email format');
        }

        return self::create($sanitizedData);
    }

    /**
     * Boot the model
     */
    protected static function boot()
    {
        parent::boot();

        // Auto-capture IP and User Agent when creating
        static::creating(function ($feedback) {
            if (request()) {
                $feedback->ip_address = request()->ip();
                $feedback->user_agent = request()->userAgent();
            }
        });
    }
}