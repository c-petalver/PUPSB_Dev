@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4 py-4">
    <!-- Instructions Card -->
    <div class="card mb-4 border-info shadow-sm">
        <div class="card-body bg-light">
            <h5 class="card-title text-info"><i class="fas fa-info-circle"></i> Feedback Management Guide</h5>
            <ul class="mb-0">
                <li><strong>Review Feedback:</strong> Click <span class="badge bg-primary"><i class="fas fa-eye"></i> View</span> to read feedback details and respond</li>
                <li><strong>Update Status:</strong> Change feedback status from Pending → Reviewed → Resolved → Archived</li>
                <li><strong>Export Data:</strong> Use <span class="badge bg-success"><i class="fas fa-download"></i> Export CSV</span> to download feedback reports</li>
                <li><strong>Filter Results:</strong> Use the dropdowns to filter by category, status, or date range</li>
                <li><strong>Search:</strong> Use the search box to find specific feedback by name, email, or subject</li>
                <li><strong>Bulk Actions:</strong> Select multiple feedback entries for batch status updates</li>
            </ul>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header text-white text-center" style="background-color: maroon;">
            <h5 class="mb-0"><i class="fas fa-comments"></i> Feedback Management Dashboard</h5>
        </div>
        <div class="card-body">
            <!-- No duplicate search - moved to filter section -->
            <!-- Action buttons will be moved to filter row -->

            <!-- Statistics Cards -->
            <div class="row mb-4">
                <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                    <div class="card text-center bg-primary text-white shadow-sm">
                        <div class="card-body py-3">
                            <div class="d-flex align-items-center justify-content-center">
                                <i class="fas fa-comments fa-2x me-3"></i>
                                <div>
                                    <h4 class="mb-0 fw-bold">{{ $statistics['total'] }}</h4>
                                    <small>Total Feedback</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                    <div class="card text-center bg-warning text-white shadow-sm">
                        <div class="card-body py-3">
                            <div class="d-flex align-items-center justify-content-center">
                                <i class="fas fa-clock fa-2x me-3"></i>
                                <div>
                                    <h4 class="mb-0 fw-bold">{{ $statistics['pending'] }}</h4>
                                    <small>Pending</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                    <div class="card text-center bg-info text-white shadow-sm">
                        <div class="card-body py-3">
                            <div class="d-flex align-items-center justify-content-center">
                                <i class="fas fa-eye fa-2x me-3"></i>
                                <div>
                                    <h4 class="mb-0 fw-bold">{{ $statistics['reviewed'] }}</h4>
                                    <small>Reviewed</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                    <div class="card text-center bg-success text-white shadow-sm">
                        <div class="card-body py-3">
                            <div class="d-flex align-items-center justify-content-center">
                                <i class="fas fa-check-circle fa-2x me-3"></i>
                                <div>
                                    <h4 class="mb-0 fw-bold">{{ $statistics['resolved'] }}</h4>
                                    <small>Resolved</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                    <div class="card text-center bg-secondary text-white shadow-sm">
                        <div class="card-body py-3">
                            <div class="d-flex align-items-center justify-content-center">
                                <i class="fas fa-calendar-alt fa-2x me-3"></i>
                                <div>
                                    <h4 class="mb-0 fw-bold">{{ $statistics['recent'] }}</h4>
                                    <small>Last 30 Days</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                    <div class="card text-center bg-dark text-white shadow-sm">
                        <div class="card-body py-3">
                            <div class="d-flex align-items-center justify-content-center">
                                <i class="fas fa-star fa-2x me-3"></i>
                                <div>
                                    <h4 class="mb-0 fw-bold">{{ number_format($statistics['avg_rating'] ?? 0, 1) }}</h4>
                                    <small>Avg Rating</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons Row -->
            <div class="row mb-3">
                <div class="col-12">
                    <div class="d-flex flex-wrap gap-2 justify-content-end">
                        <a href="{{ route('admin.feedback.export', request()->query()) }}" 
                           class="btn btn-success">
                            <i class="fas fa-download me-1"></i>Export CSV
                        </a>
                        <button type="button" class="btn btn-primary" onclick="refreshStats()">
                            <i class="fas fa-sync me-1"></i>Refresh Stats
                        </button>
                        <button type="button" class="btn btn-info" onclick="showQuickStats()">
                            <i class="fas fa-chart-bar me-1"></i>Quick Stats
                        </button>
                        <button type="button" class="btn btn-warning" id="pendingToggleBtn" onclick="togglePendingFilter()">
                            <i class="fas fa-clock me-1"></i><span id="pendingToggleText">Pending Only</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- AJAX Filter Form -->
            <form id="filterForm" method="GET" class="row mb-3 filter-form" onsubmit="event.preventDefault(); applyFilters(); return false;">
                <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 mb-2">
                    <label for="status" class="form-label fw-bold">Status Filter</label>
                    <select name="status" id="filterStatus" class="form-select">
                        <option value="">All Statuses</option>
                        @foreach(App\Models\Feedback::STATUSES as $key => $label)
                            <option value="{{ $key }}" {{ request('status') == $key ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 mb-2">
                    <label for="category" class="form-label fw-bold">Category Filter</label>
                    <select name="category" id="filterCategory" class="form-select">
                        <option value="">All Categories</option>
                        @foreach(App\Models\Feedback::CATEGORIES as $key => $label)
                            <option value="{{ $key }}" {{ request('category') == $key ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 mb-2">
                    <label for="date_from" class="form-label fw-bold">From Date</label>
                    <input type="date" name="date_from" id="date_from" class="form-control" 
                           value="{{ request('date_from') }}">
                </div>
                <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 mb-2">
                    <label for="date_to" class="form-label fw-bold">To Date</label>
                    <input type="date" name="date_to" id="date_to" class="form-control" 
                           value="{{ request('date_to') }}">
                </div>
                <div class="col-xl-4 col-lg-12 col-md-8 col-12 mb-2">
                    <label for="search" class="form-label fw-bold">Search</label>
                    <input type="text" name="search" id="search" class="form-control" 
                           placeholder="Name, email, subject..." value="{{ request('search') }}">
                </div>
            </form>
        </div>
    </div>
    
    <!-- Table Card - separate from filters for edge-to-edge table -->
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center" style="background-color: #f8f9fa;">
            <h5 class="mb-0"><i class="fas fa-list"></i> Feedback Submissions ({{ $feedback->total() }} total)</h5>
            <div class="d-flex align-items-center">
                <span class="text-muted me-3">Page {{ $feedback->currentPage() }} of {{ $feedback->lastPage() }}</span>
                @if(request()->hasAny(['status', 'category', 'search', 'date_from', 'date_to']))
                    <a href="{{ route('admin.feedback.index') }}" class="btn btn-sm btn-outline-secondary">
                        <i class="fas fa-times me-1"></i>Clear Filters
                    </a>
                @endif
            </div>
        </div>
        @if($feedback->count() > 0)
        <div class="table-responsive">
            <table class="table table-bordered table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th class="sortable-header {{ request('sort_column') == 'name' ? 'active' : '' }} {{ request('sort_column') == 'name' && request('sort_direction', 'desc') == 'asc' ? 'sort-asc' : (request('sort_column') == 'name' ? 'sort-desc' : '') }}" onclick="sortColumn('name')" style="cursor: pointer;">
                            <span class="header-content">
                                Submitter Info
                                <span class="sort-arrows">
                                    <span class="sort-arrow up"></span>
                                    <span class="sort-arrow down"></span>
                                </span>
                            </span>
                        </th>
                        <th class="sortable-header {{ request('sort_column') == 'subject' ? 'active' : '' }} {{ request('sort_column') == 'subject' && request('sort_direction', 'desc') == 'asc' ? 'sort-asc' : (request('sort_column') == 'subject' ? 'sort-desc' : '') }}" onclick="sortColumn('subject')" style="cursor: pointer;">
                            <span class="header-content">
                                Subject & Message
                                <span class="sort-arrows">
                                    <span class="sort-arrow up"></span>
                                    <span class="sort-arrow down"></span>
                                </span>
                            </span>
                        </th>
                        <th class="sortable-header {{ request('sort_column') == 'category' ? 'active' : '' }} {{ request('sort_column') == 'category' && request('sort_direction', 'desc') == 'asc' ? 'sort-asc' : (request('sort_column') == 'category' ? 'sort-desc' : '') }}" onclick="sortColumn('category')" style="cursor: pointer;">
                            <span class="header-content">
                                Category
                                <span class="sort-arrows">
                                    <span class="sort-arrow up"></span>
                                    <span class="sort-arrow down"></span>
                                </span>
                            </span>
                        </th>
                        <th class="sortable-header {{ request('sort_column') == 'rating' ? 'active' : '' }} {{ request('sort_column') == 'rating' && request('sort_direction', 'desc') == 'asc' ? 'sort-asc' : (request('sort_column') == 'rating' ? 'sort-desc' : '') }}" onclick="sortColumn('rating')" style="cursor: pointer;">
                            <span class="header-content">
                                Rating
                                <span class="sort-arrows">
                                    <span class="sort-arrow up"></span>
                                    <span class="sort-arrow down"></span>
                                </span>
                            </span>
                        </th>
                        <th class="sortable-header {{ request('sort_column') == 'status' ? 'active' : '' }} {{ request('sort_column') == 'status' && request('sort_direction', 'desc') == 'asc' ? 'sort-asc' : (request('sort_column') == 'status' ? 'sort-desc' : '') }}" onclick="sortColumn('status')" style="cursor: pointer;">
                            <span class="header-content">
                                Status
                                <span class="sort-arrows">
                                    <span class="sort-arrow up"></span>
                                    <span class="sort-arrow down"></span>
                                </span>
                            </span>
                        </th>
                        <th class="sortable-header {{ request('sort_column') == 'created_at' || !request('sort_column') ? 'active' : '' }} {{ (request('sort_column') == 'created_at' || !request('sort_column')) && request('sort_direction', 'desc') == 'asc' ? 'sort-asc' : ((request('sort_column') == 'created_at' || !request('sort_column')) ? 'sort-desc' : '') }}" onclick="sortColumn('created_at')" style="cursor: pointer;">
                            <span class="header-content">
                                Submitted
                                <span class="sort-arrows">
                                    <span class="sort-arrow up"></span>
                                    <span class="sort-arrow down"></span>
                                </span>
                            </span>
                        </th>
                        <th style="min-width: 160px; text-align: center;">
                            <span>Actions</span>
                        </th>
                    </tr>
                </thead>
                <tbody id="feedbackTableBody">
                    @include('admin.feedback.partials.table-rows')
                </tbody>
            </table>
        </div>

        <!-- Mobile Card Layout (hidden on desktop) -->
        <div class="mobile-feedback d-none">
            @foreach($feedback as $item)
                <div class="feedback-card">
                    <div class="feedback-card-header">
                        <h6 class="feedback-card-title">{{ Str::limit($item->name, 30) }}</h6>
                        <span class="badge badge-{{ $item->status === 'resolved' ? 'success' : ($item->status === 'in_progress' ? 'warning' : ($item->status === 'closed' ? 'secondary' : 'primary')) }}">
                            {{ App\Models\Feedback::STATUSES[$item->status] ?? 'Unknown' }}
                        </span>
                    </div>
                    
                    <div class="feedback-card-body">
                        <div class="feedback-card-field">
                            <span class="feedback-card-label">Email:</span>
                            <span class="feedback-card-value">{{ $item->email }}</span>
                        </div>
                        <div class="feedback-card-field">
                            <span class="feedback-card-label">Category:</span>
                            <span class="feedback-card-value">{{ App\Models\Feedback::CATEGORIES[$item->category] ?? 'Other' }}</span>
                        </div>
                        <div class="feedback-card-field">
                            <span class="feedback-card-label">Priority:</span>
                            <span class="feedback-card-value">
                                @if($item->priority === 'high')
                                    <span class="badge bg-danger">High</span>
                                @elseif($item->priority === 'medium')
                                    <span class="badge bg-warning">Medium</span>
                                @else
                                    <span class="badge bg-success">Low</span>
                                @endif
                            </span>
                        </div>
                        <div class="feedback-card-field">
                            <span class="feedback-card-label">Subject:</span>
                            <span class="feedback-card-value">{{ Str::limit($item->subject, 50) }}</span>
                        </div>
                        <div class="feedback-card-field">
                            <span class="feedback-card-label">Message:</span>
                            <span class="feedback-card-value">{{ Str::limit($item->message, 80) }}</span>
                        </div>
                        <div class="feedback-card-field">
                            <span class="feedback-card-label">Submitted:</span>
                            <span class="feedback-card-value">{{ $item->created_at->format('M d, Y H:i') }}</span>
                        </div>
                        @if($item->admin_notes)
                        <div class="feedback-card-field">
                            <span class="feedback-card-label">Admin Notes:</span>
                            <span class="feedback-card-value">{{ Str::limit($item->admin_notes, 60) }}</span>
                        </div>
                        @endif
                    </div>
                    
                    <div class="feedback-card-actions">
                        <div class="row g-2">
                            <!-- View Button -->
                            <div class="col-6">
                                <a href="{{ route('admin.feedback.show', $item) }}" 
                                   class="btn btn-outline-primary btn-sm w-100 d-flex align-items-center justify-content-center"
                                   title="View Details"
                                   style="padding: 8px 12px; font-weight: 500; border-radius: 6px;">
                                    <i class="fas fa-eye me-2"></i>View Details
                                </a>
                            </div>
                            
                            <!-- Status Button -->
                            <div class="col-6">
                                <button type="button" 
                                        class="btn btn-outline-info btn-sm w-100 d-flex align-items-center justify-content-center"
                                        onclick="updateStatus({{ $item->id }})" 
                                        title="Update Status"
                                        style="padding: 8px 12px; font-weight: 500; border-radius: 6px;">
                                    <i class="fas fa-edit me-2"></i>Update Status
                                </button>
                            </div>
                            
                            <!-- Resolve Button -->
                            <div class="col-6">
                                @if($item->status !== 'resolved')
                                    <button type="button" 
                                            class="btn btn-outline-success btn-sm w-100 d-flex align-items-center justify-content-center"
                                            onclick="updateStatus({{ $item->id }}, 'resolved')" 
                                            title="Mark as Resolved"
                                            style="padding: 8px 12px; font-weight: 500; border-radius: 6px;">
                                        <i class="fas fa-check me-2"></i>Mark Resolved
                                    </button>
                                @else
                                    <span class="btn btn-success btn-sm w-100 d-flex align-items-center justify-content-center disabled" 
                                          title="Already Resolved"
                                          style="padding: 8px 12px; font-weight: 500; border-radius: 6px;">
                                        <i class="fas fa-check-circle me-2"></i>Resolved ✓
                                    </span>
                                @endif
                            </div>
                            
                            <!-- Delete Button -->
                            <div class="col-6">
                                <form method="POST" action="{{ route('admin.feedback.destroy', $item) }}" 
                                      style="width: 100%;" 
                                      onsubmit="return confirm('Are you sure you want to delete this feedback?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="btn btn-outline-danger btn-sm w-100 d-flex align-items-center justify-content-center" 
                                            title="Delete Feedback"
                                            style="padding: 8px 12px; font-weight: 500; border-radius: 6px;">
                                        <i class="fas fa-trash me-2"></i>Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="card-footer">
            {{ $feedback->withQueryString()->links('pagination::bootstrap-4') }}
        </div>
        @else
        <div class="text-center py-5">
            <i class="fas fa-comment-slash fa-3x text-muted mb-3"></i>
            <h5 class="text-muted">No feedback found</h5>
            <p class="text-muted">
                @if(request()->hasAny(['status', 'category', 'search', 'date_from', 'date_to']))
                    Try adjusting your filters or 
                    <a href="{{ route('admin.feedback.index') }}">clear all filters</a>.
                @else
                    No feedback submissions have been received yet.
                @endif
            </p>
        </div>
        @endif
            </div>
        </div>
    </div>
</div>

<!-- Status Update Modal -->
<div class="modal fade" id="statusModal" tabindex="-1" aria-labelledby="statusModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="statusModalLabel">Update Feedback Status</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="statusForm">
                    <input type="hidden" id="feedbackId">
                    <div class="mb-3">
                        <label for="newStatus" class="form-label">Status</label>
                        <select class="form-select" id="newStatus" required>
                            @foreach(App\Models\Feedback::STATUSES as $key => $label)
                                <option value="{{ $key }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="adminNotes" class="form-label">Admin Notes (Optional)</label>
                        <textarea class="form-control" id="adminNotes" rows="3" 
                                  placeholder="Add notes about this status change..."></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="submitStatusUpdate()">
                    Update Status
                </button>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
.feedback-management .card {
    border: none;
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
}

.feedback-management .table th {
    font-weight: 600;
    border-bottom: 2px solid #dee2e6;
}

.feedback-management .badge {
    font-size: 0.75em;
}

.feedback-management .btn-group-sm .btn {
    padding: 0.25rem 0.5rem;
    font-size: 0.75rem;
}

.feedback-management .statistics-card {
    transition: transform 0.2s;
}

.feedback-management .statistics-card:hover {
    transform: translateY(-2px);
}

/* Desktop Button Organization */
.feedback-management .table td {
    vertical-align: middle;
}

.feedback-management .btn-sm {
    font-size: 0.75rem;
    padding: 6px 12px;
    border-radius: 4px;
    transition: all 0.2s ease;
    border-width: 1px;
    font-weight: 500;
    min-width: 90px;
}

.feedback-management .btn-sm:hover {
    transform: translateY(-1px);
    box-shadow: 0 3px 8px rgba(0,0,0,0.15);
}

.feedback-management .btn-outline-primary:hover {
    background-color: #0d6efd;
    color: white;
}

.feedback-management .btn-outline-info:hover {
    background-color: #0dcaf0;
    color: white;
}

.feedback-management .btn-outline-success:hover {
    background-color: #198754;
    color: white;
}

.feedback-management .btn-outline-danger:hover {
    background-color: #dc3545;
    color: white;
}

/* Sortable header styling */
.sortable-header {
    user-select: none;
    transition: all 0.3s ease;
    position: relative;
    cursor: pointer;
    background: #343a40 !important;
    color: white !important;
    border-radius: 0;
    padding: 12px 16px;
    margin: 0;
    box-shadow: none;
    border: 1px solid #454d55;
    min-width: 140px;
    max-width: 220px;
    text-align: center;
    font-weight: 600;
    font-size: 14px;
    vertical-align: middle;
}

.sortable-header:hover {
    background: #495057 !important;
    box-shadow: inset 0 0 10px rgba(255,255,255,0.1);
}

.sortable-header .sort-icon-container {
    display: inline-flex;
    flex-direction: column;
    align-items: center;
    margin-left: 8px;
    position: relative;
}

.sortable-header .sort-arrows {
    display: flex;
    flex-direction: column;
    gap: 1px;
    margin-left: 6px;
}

.sortable-header .sort-arrow {
    width: 0;
    height: 0;
    transition: all 0.2s ease;
    opacity: 0.4;
}

.sortable-header .sort-arrow.up {
    border-left: 5px solid transparent;
    border-right: 5px solid transparent;
    border-bottom: 6px solid #adb5bd;
    margin-bottom: 1px;
}

.sortable-header .sort-arrow.down {
    border-left: 5px solid transparent;
    border-right: 5px solid transparent;
    border-top: 6px solid #adb5bd;
}

.sortable-header:hover .sort-arrow {
    opacity: 0.7;
}

.sortable-header:hover .sort-arrow.up {
    border-bottom-color: #ffffff;
}

.sortable-header:hover .sort-arrow.down {
    border-top-color: #ffffff;
}

/* Active sort column styling */
.sortable-header.active {
    background: #343a40 !important;
    color: white !important;
    box-shadow: none;
    border: 1px solid #454d55;
}

.sortable-header.active:hover {
    background: #495057 !important;
}

.sortable-header.active .sort-arrow.up {
    border-bottom-color: #ffffff;
    opacity: 0.6;
}

.sortable-header.active .sort-arrow.down {
    border-top-color: #ffffff;
    opacity: 0.6;
}

.sortable-header.active.sort-asc .sort-arrow.up {
    opacity: 1;
    border-bottom-color: #28a745; /* Green for ascending */
    transform: scale(1.2);
}

.sortable-header.active.sort-desc .sort-arrow.down {
    opacity: 1;
    border-top-color: #dc3545; /* Red for descending */
    transform: scale(1.2);
}

/* Header content layout */
.sortable-header .header-content {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    font-weight: 600;
    letter-spacing: 0.5px;
}

/* Table header improvements */
.table-dark th {
    border: none;
    vertical-align: middle;
    font-size: 14px;
    font-weight: 500;
}

/* Non-sortable headers */
.table-dark th:not(.sortable-header) {
    background: #343a40;
    color: white;
    padding: 12px 16px;
    text-align: center;
    font-weight: 600;
    letter-spacing: 0.5px;
}

/* Mobile Card Styles */
.feedback-card {
    background: white;
    border-radius: 8px;
    border: 1px solid #e3e6f0;
    margin-bottom: 15px;
    box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
    transition: all 0.3s ease;
}

.feedback-card:hover {
    box-shadow: 0 0.25rem 2rem 0 rgba(58, 59, 69, 0.25);
    transform: translateY(-2px);
}

.feedback-card-header {
    padding: 15px 20px 10px;
    border-bottom: 1px solid #e3e6f0;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
}

.feedback-card-title {
    margin: 0;
    font-size: 16px;
    font-weight: 600;
    color: #5a5c69;
}

.feedback-card-body {
    padding: 15px 20px;
}

.feedback-card-field {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 8px;
    gap: 10px;
}

.feedback-card-label {
    font-weight: 600;
    color: #858796;
    font-size: 13px;
    min-width: 90px;
    flex-shrink: 0;
}

.feedback-card-value {
    color: #5a5c69;
    font-size: 13px;
    text-align: right;
    word-break: break-word;
}

.feedback-card-actions {
    padding: 16px 20px;
    border-top: 1px solid #e3e6f0;
    background-color: #f8f9fa;
}

.feedback-card-actions .btn {
    font-size: 12px;
    padding: 8px 12px;
    border-radius: 6px;
    transition: all 0.2s ease;
    border-width: 1.5px;
    font-weight: 500;
    text-align: center;
}

.feedback-card-actions .btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}

.feedback-card-actions .btn-outline-primary:hover {
    background-color: #0d6efd;
    border-color: #0d6efd;
    color: white;
}

.feedback-card-actions .btn-outline-info:hover {
    background-color: #0dcaf0;
    border-color: #0dcaf0;
    color: white;
}

.feedback-card-actions .btn-outline-success:hover {
    background-color: #198754;
    border-color: #198754;
    color: white;
}

.feedback-card-actions .btn-outline-danger:hover {
    background-color: #dc3545;
    border-color: #dc3545;
    color: white;
}

/* Responsive Design */
@media (max-width: 768px) {
    .table-responsive {
        display: none !important;
    }
    
    .mobile-feedback {
        display: block !important;
    }
    
    .feedback-card-actions {
        padding: 12px 15px;
    }
    
    .feedback-card-actions .btn {
        font-size: 12px;
        padding: 6px 10px;
        min-width: 80px;
    }
    
    .feedback-card-field {
        flex-direction: column;
        align-items: flex-start;
        gap: 3px;
        margin-bottom: 10px;
    }
    
    .feedback-card-value {
        text-align: left;
        margin-left: 0;
    }
    
    .feedback-card-label {
        min-width: auto;
        margin-bottom: 2px;
    }
}

@media (min-width: 769px) {
    .mobile-feedback {
        display: none !important;
    }
}

/* Button Organization Improvements */
@media (min-width: 1200px) {
    .feedback-management .table td:last-child {
        min-width: 140px;
        width: 140px;
    }
}
</style>
@endpush

@push('scripts')
<script>
// AJAX filter handling
document.addEventListener('DOMContentLoaded', function() {
    // Handle filter changes with delay for better UX
    let filterTimeout;
    
    function applyFiltersWithDelay() {
        clearTimeout(filterTimeout);
        filterTimeout = setTimeout(function() {
            applyFilters();
        }, 500); // 500ms delay to allow multiple selections
    }

    // Add event listeners to all filter inputs
    const filterInputs = document.querySelectorAll('#filterForm select, #filterForm input[type="date"], #filterForm input[type="text"]');
    filterInputs.forEach(input => {
        input.addEventListener('change', applyFiltersWithDelay);
    });

    // Handle search input with typing delay
    const searchInput = document.getElementById('search');
    if (searchInput) {
        searchInput.addEventListener('input', applyFiltersWithDelay);
    }
});

// AJAX function to apply filters without page reload
function applyFilters() {
    // Show loading indicator
    showLoadingIndicator();
    
    // Get current filter values
    const filters = {
        status: document.getElementById('filterStatus').value || '',
        category: document.getElementById('filterCategory').value || '',
        search: document.getElementById('search').value || '',
        date_from: document.getElementById('date_from').value || '',
        date_to: document.getElementById('date_to').value || '',
        sort_column: new URLSearchParams(window.location.search).get('sort_column') || 'created_at',
        sort_direction: new URLSearchParams(window.location.search).get('sort_direction') || 'desc'
    };

    // Create URL params
    const params = new URLSearchParams();
    
    // Handle parameters
    Object.keys(filters).forEach(key => {
        if (filters[key]) {
            params.append(key, filters[key]);
        }
    });

    // Make AJAX request
    fetch('/admin/feedback?' + params.toString(), {
        method: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        },
        credentials: 'same-origin'
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        return response.json();
    })
    .then(data => {
        if (data.success && data.html !== undefined) {
            // Update the table content
            const tableBody = document.getElementById('feedbackTableBody');
            if (tableBody) {
                tableBody.innerHTML = data.html;
            }
            
            // Update URL without reload
            const newUrl = window.location.pathname + '?' + params.toString();
            window.history.pushState({}, '', newUrl);
            
            hideLoadingIndicator();
        } else {
            throw new Error('Invalid response data');
        }
    })
    .catch(error => {
        console.error('Filter Error:', error);
        hideLoadingIndicator();
        // Fallback to form submission on error
        document.getElementById('filterForm').submit();
    });
}

// Update feedback status
function updateStatus(feedbackId, status = null) {
    document.getElementById('feedbackId').value = feedbackId;
    
    if (status) {
        document.getElementById('newStatus').value = status;
    }
    
    const modal = new bootstrap.Modal(document.getElementById('statusModal'));
    modal.show();
}

// Submit status update
async function submitStatusUpdate() {
    const feedbackId = document.getElementById('feedbackId').value;
    const status = document.getElementById('newStatus').value;
    const notes = document.getElementById('adminNotes').value;
    
    if (!status) {
        alert('Please select a status.');
        return;
    }
    
    try {
        const response = await fetch(`/admin/feedback/${feedbackId}/status`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                status: status,
                admin_notes: notes
            })
        });
        
        const data = await response.json();
        
        if (response.ok) {
            // Update the status badge in the table
            const badge = document.getElementById(`status-badge-${feedbackId}`);
            if (badge) {
                badge.textContent = data.feedback.status_label;
                badge.className = `badge ${data.feedback.status_badge_color}`;
            }
            
            // Close modal and show success
            bootstrap.Modal.getInstance(document.getElementById('statusModal')).hide();
            showAlert('Status updated successfully!', 'success');
            
            // Clear form
            document.getElementById('statusForm').reset();
        } else {
            showAlert(data.message || 'Error updating status', 'danger');
        }
    } catch (error) {
        showAlert('Network error occurred', 'danger');
    }
}

// Delete feedback
async function deleteFeedback(feedbackId) {
    if (!confirm('Are you sure you want to delete this feedback? This action cannot be undone.')) {
        return;
    }
    
    try {
        const response = await fetch(`/admin/feedback/${feedbackId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        });
        
        const data = await response.json();
        
        if (response.ok) {
            showAlert('Feedback deleted successfully!', 'success');
            // Reload page after a short delay
            setTimeout(() => {
                window.location.reload();
            }, 1500);
        } else {
            showAlert(data.message || 'Error deleting feedback', 'danger');
        }
    } catch (error) {
        showAlert('Network error occurred', 'danger');
    }
}

// Enhanced refresh stats function with modal support
function refreshStats() {
    // Show loading state if modal is open
    const modal = document.getElementById('quickStatsModal');
    const isModalOpen = modal && modal.classList.contains('show');
    
    if (isModalOpen) {
        // Add loading state to modal
        const modalBody = modal.querySelector('.modal-body');
        const originalContent = modalBody.innerHTML;
        
        modalBody.innerHTML = `
            <div class="d-flex justify-content-center align-items-center" style="min-height: 200px;">
                <div class="text-center">
                    <div class="spinner-border text-primary mb-3" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <div class="text-muted">Refreshing statistics...</div>
                </div>
            </div>
        `;
        
        // Fetch fresh stats via AJAX
        fetch(window.location.href, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.statistics) {
                // Restore original content and update with new stats
                modalBody.innerHTML = originalContent;
                updateModalStats(data.statistics);
            } else {
                throw new Error('Invalid response format');
            }
        })
        .catch(error => {
            console.error('Error refreshing stats:', error);
            modalBody.innerHTML = originalContent;
            // Show error message
            const errorDiv = document.createElement('div');
            errorDiv.className = 'alert alert-warning mb-3';
            errorDiv.innerHTML = '<i class="fas fa-exclamation-triangle me-1"></i>Could not refresh statistics. Please try reloading the page.';
            modalBody.insertBefore(errorDiv, modalBody.firstChild);
        });
    } else {
        // If modal is not open, just reload the page
        window.location.reload();
    }
}

function showQuickStats() {
    // Show the modal
    const modal = new bootstrap.Modal(document.getElementById('quickStatsModal'));
    modal.show();
}

// Update modal stats dynamically
function updateModalStats(stats) {
    document.getElementById('statsTotal').textContent = stats.total;
    document.getElementById('statsPending').textContent = stats.pending;
    document.getElementById('statsReviewed').textContent = stats.reviewed;
    document.getElementById('statsResolved').textContent = stats.resolved;
    document.getElementById('statsRecent').textContent = stats.recent;
    document.getElementById('statsRating').textContent = (stats.avgRating || 0).toFixed(1) + '/5';
    
    // Update progress bars
    const responseRate = stats.total > 0 ? Math.round((stats.reviewed + stats.resolved) / stats.total * 100) : 0;
    const resolutionRate = stats.total > 0 ? Math.round(stats.resolved / stats.total * 100) : 0;
    
    document.getElementById('responseRate').textContent = responseRate + '%';
    document.getElementById('resolutionRate').textContent = resolutionRate + '%';
    document.getElementById('responseProgressBar').style.width = responseRate + '%';
    document.getElementById('resolutionProgressBar').style.width = resolutionRate + '%';
}

// Toggle between Pending Only and Show All
function togglePendingFilter() {
    const button = document.getElementById('pendingToggleBtn');
    const buttonText = document.getElementById('pendingToggleText');
    const statusSelect = document.getElementById('filterStatus');
    
    // Check current state
    const currentStatus = statusSelect.value;
    
    if (currentStatus === 'pending') {
        // Currently showing pending only, switch to show all
        statusSelect.value = '';
        buttonText.textContent = 'Pending Only';
        button.className = 'btn btn-warning btn-sm';
        button.innerHTML = '<i class="fas fa-clock me-1"></i><span id="pendingToggleText">Pending Only</span>';
    } else {
        // Currently showing all or other filter, switch to pending only
        statusSelect.value = 'pending';
        buttonText.textContent = 'Show All';
        button.className = 'btn btn-outline-warning btn-sm';
        button.innerHTML = '<i class="fas fa-list me-1"></i><span id="pendingToggleText">Show All</span>';
    }
    
    // Apply the filter change
    applyFilters();
}

// Initialize button state on page load
document.addEventListener('DOMContentLoaded', function() {
    // Set initial button state based on current status filter
    const statusSelect = document.getElementById('filterStatus');
    const button = document.getElementById('pendingToggleBtn');
    const buttonText = document.getElementById('pendingToggleText');
    
    if (statusSelect && button && buttonText) {
        if (statusSelect.value === 'pending') {
            buttonText.textContent = 'Show All';
            button.className = 'btn btn-outline-warning btn-sm';
            button.innerHTML = '<i class="fas fa-list me-1"></i><span id="pendingToggleText">Show All</span>';
        } else {
            buttonText.textContent = 'Pending Only';
            button.className = 'btn btn-warning btn-sm';
            button.innerHTML = '<i class="fas fa-clock me-1"></i><span id="pendingToggleText">Pending Only</span>';
        }
    }
});

// Show alert messages
function showAlert(message, type = 'info') {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
    alertDiv.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    document.querySelector('.container-fluid').insertBefore(alertDiv, document.querySelector('.row'));
    
    // Auto-dismiss after 5 seconds
    setTimeout(() => {
        if (alertDiv.parentNode) {
            alertDiv.remove();
        }
    }, 5000);
}

// Sort by column with AJAX
function sortColumn(column) {
    const currentColumn = new URLSearchParams(window.location.search).get('sort_column') || 'created_at';
    const currentDirection = new URLSearchParams(window.location.search).get('sort_direction') || 'desc';
    
    // Determine new sort direction
    let newDirection = 'desc';
    if (column === currentColumn) {
        // Toggle direction if same column
        newDirection = currentDirection === 'desc' ? 'asc' : 'desc';
    }
    
    // Immediately update the visual state for instant feedback
    updateTableHeaders(column, newDirection);
    
    // Get current filter values
    const filters = {
        status: document.querySelector('select[name="status"]')?.value || '',
        category: document.querySelector('select[name="category"]')?.value || '',
        search: document.querySelector('input[name="search"]')?.value || '',
        date_from: document.querySelector('input[name="date_from"]')?.value || '',
        date_to: document.querySelector('input[name="date_to"]')?.value || '',
        sort_column: column,
        sort_direction: newDirection
    };

    // Create URL params
    const params = new URLSearchParams();
    
    // Handle parameters
    Object.keys(filters).forEach(key => {
        if (filters[key]) {
            params.append(key, filters[key]);
        }
    });

    // Apply the new sort via AJAX with improved error handling
    showLoadingIndicator();
    
    // Use the current route for feedback
    const baseUrl = window.location.origin + '/admin/feedback';
    
    fetch(baseUrl + '?' + params.toString(), {
        method: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        },
        credentials: 'same-origin'
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        if (data.success && data.html !== undefined) {
            // Update the table content with smooth transition
            const tableBody = document.querySelector('#feedbackTableBody, .table tbody');
            if (tableBody) {
                tableBody.style.opacity = '0.7';
                
                setTimeout(() => {
                    tableBody.innerHTML = data.html;
                    tableBody.style.opacity = '1';
                }, 150);
            }
            
            // Update pagination if available
            if (data.pagination !== undefined) {
                const paginationContainer = document.querySelector('.card-footer');
                if (paginationContainer) {
                    paginationContainer.innerHTML = data.pagination;
                }
            }
            
            // Update URL without reload
            const newUrl = window.location.pathname + '?' + params.toString();
            window.history.replaceState({}, '', newUrl);
            
            hideLoadingIndicator();
        } else {
            throw new Error('Invalid response data structure');
        }
    })
    .catch(error => {
        console.error('Sort AJAX Error:', error);
        hideLoadingIndicator();
        
        // Fallback to page reload on error
        const newUrl = window.location.pathname + '?' + params.toString();
        window.location.href = newUrl;
    });
}

// Update table headers to show current sort state
function updateTableHeaders(activeColumn, direction) {
    // Reset all sortable headers to default state
    document.querySelectorAll('.sortable-header').forEach(header => {
        header.classList.remove('active', 'sort-asc', 'sort-desc');
    });
    
    // Update the active column header
    const activeHeader = document.querySelector(`[onclick="sortColumn('${activeColumn}')"]`);
    if (activeHeader) {
        activeHeader.classList.add('active');
        if (direction === 'asc') {
            activeHeader.classList.add('sort-asc');
        } else {
            activeHeader.classList.add('sort-desc');
        }
    }
}

function showLoadingIndicator() {
    const tableBody = document.querySelector('#feedbackTableBody, .table tbody');
    if (tableBody) {
        tableBody.style.opacity = '0.6';
        tableBody.style.pointerEvents = 'none';
        
        // Add loading spinner if it doesn't exist
        if (!document.getElementById('loadingSpinner')) {
            const spinner = document.createElement('div');
            spinner.id = 'loadingSpinner';
            spinner.className = 'text-center p-3 position-absolute';
            spinner.style.cssText = `
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                z-index: 1000;
                background: rgba(255, 255, 255, 0.9);
                border-radius: 8px;
                padding: 15px 25px;
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            `;
            spinner.innerHTML = `
                <div class="spinner-border text-primary" role="status" style="width: 2rem; height: 2rem;">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <div class="mt-2 text-muted small">Sorting feedback...</div>
            `;
            
            // Position relative to table container
            const tableContainer = tableBody.closest('.table-responsive');
            if (tableContainer) {
                tableContainer.style.position = 'relative';
                tableContainer.appendChild(spinner);
            }
        }
    }
}

function hideLoadingIndicator() {
    const tableBody = document.querySelector('#feedbackTableBody, .table tbody');
    const spinner = document.getElementById('loadingSpinner');
    
    if (tableBody) {
        tableBody.style.opacity = '1';
        tableBody.style.pointerEvents = 'auto';
    }
    
    if (spinner) {
        spinner.remove();
    }
}
</script>

<!-- Quick Stats Modal -->
<div class="modal fade" id="quickStatsModal" tabindex="-1" aria-labelledby="quickStatsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title" id="quickStatsModalLabel">
                    <i class="fas fa-chart-bar me-2"></i>Feedback Statistics Dashboard
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <!-- Total Feedback Card -->
                    <div class="col-md-4">
                        <div class="card bg-primary text-white h-100">
                            <div class="card-body text-center">
                                <i class="fas fa-comments fa-2x mb-2"></i>
                                <h3 class="mb-1" id="statsTotal">{{ $statistics['total'] }}</h3>
                                <p class="card-text mb-0">Total Feedback</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Pending Card -->
                    <div class="col-md-4">
                        <div class="card bg-warning text-white h-100">
                            <div class="card-body text-center">
                                <i class="fas fa-clock fa-2x mb-2"></i>
                                <h3 class="mb-1" id="statsPending">{{ $statistics['pending'] }}</h3>
                                <p class="card-text mb-0">Pending Review</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Reviewed Card -->
                    <div class="col-md-4">
                        <div class="card bg-info text-white h-100">
                            <div class="card-body text-center">
                                <i class="fas fa-eye fa-2x mb-2"></i>
                                <h3 class="mb-1" id="statsReviewed">{{ $statistics['reviewed'] }}</h3>
                                <p class="card-text mb-0">Reviewed</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Resolved Card -->
                    <div class="col-md-4">
                        <div class="card bg-success text-white h-100">
                            <div class="card-body text-center">
                                <i class="fas fa-check-circle fa-2x mb-2"></i>
                                <h3 class="mb-1" id="statsResolved">{{ $statistics['resolved'] }}</h3>
                                <p class="card-text mb-0">Resolved</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Recent Submissions Card -->
                    <div class="col-md-4">
                        <div class="card bg-secondary text-white h-100">
                            <div class="card-body text-center">
                                <i class="fas fa-calendar-alt fa-2x mb-2"></i>
                                <h3 class="mb-1" id="statsRecent">{{ $statistics['recent'] }}</h3>
                                <p class="card-text mb-0">Last 30 Days</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Average Rating Card -->
                    <div class="col-md-4">
                        <div class="card bg-dark text-white h-100">
                            <div class="card-body text-center">
                                <i class="fas fa-star fa-2x mb-2"></i>
                                <h3 class="mb-1" id="statsRating">{{ number_format($statistics['avg_rating'] ?? 0, 1) }}/5</h3>
                                <p class="card-text mb-0">Average Rating</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Progress Bars Section -->
                <div class="row mt-4">
                    <div class="col-12">
                        <h6 class="fw-bold mb-3"><i class="fas fa-chart-line me-1"></i>Response Progress</h6>
                        
                        <!-- Response Rate Progress -->
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="text-muted">Response Rate</span>
                                <span class="fw-bold" id="responseRate">
                                    {{ $statistics['total'] > 0 ? round(($statistics['reviewed'] + $statistics['resolved']) / $statistics['total'] * 100) : 0 }}%
                                </span>
                            </div>
                            <div class="progress" style="height: 8px;">
                                <div class="progress-bar bg-success" role="progressbar" 
                                     style="width: {{ $statistics['total'] > 0 ? round(($statistics['reviewed'] + $statistics['resolved']) / $statistics['total'] * 100) : 0 }}%"
                                     id="responseProgressBar"></div>
                            </div>
                        </div>
                        
                        <!-- Resolution Rate Progress -->
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="text-muted">Resolution Rate</span>
                                <span class="fw-bold" id="resolutionRate">
                                    {{ $statistics['total'] > 0 ? round($statistics['resolved'] / $statistics['total'] * 100) : 0 }}%
                                </span>
                            </div>
                            <div class="progress" style="height: 8px;">
                                <div class="progress-bar bg-info" role="progressbar" 
                                     style="width: {{ $statistics['total'] > 0 ? round($statistics['resolved'] / $statistics['total'] * 100) : 0 }}%"
                                     id="resolutionProgressBar"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i>Close
                </button>
                <button type="button" class="btn btn-primary" onclick="refreshStats()">
                    <i class="fas fa-sync me-1"></i>Refresh Data
                </button>
            </div>
        </div>
    </div>
</div>

@endpush
@endsection