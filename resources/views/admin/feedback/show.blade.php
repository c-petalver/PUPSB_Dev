@extends('layouts.admin')

@section('content')
<div class="feedback-detail">
    <div class="container-fluid">
        <!-- Navigation -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('admin.feedback.index') }}">Feedback Management</a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">
                    Feedback #{{ $feedback->id }}
                </li>
            </ol>
        </nav>

        <!-- Page Header -->
        <div class="row mb-4">
            <div class="col-md-8">
                <h2 class="mb-1">Feedback Details</h2>
                <div class="d-flex align-items-center gap-3">
                    <span class="badge {{ $feedback->status_badge_color }} fs-6">
                        {{ $feedback->status_label }}
                    </span>
                    <span class="badge {{ $feedback->category_badge_color }} fs-6">
                        {{ $feedback->category_label }}
                    </span>
                    @if($feedback->rating)
                        <div class="text-warning">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= $feedback->rating)
                                    ★
                                @else
                                    ☆
                                @endif
                            @endfor
                            <small class="text-muted ms-1">({{ $feedback->rating }}/5)</small>
                        </div>
                    @endif
                </div>
            </div>
            <div class="col-md-4 text-end">
                <div class="btn-group" role="group">
                    <button type="button" class="btn btn-primary" onclick="updateStatus()">
                        <i class="fas fa-edit me-2"></i>Update Status
                    </button>
                    <button type="button" class="btn btn-outline-danger" onclick="deleteFeedback()">
                        <i class="fas fa-trash me-2"></i>Delete
                    </button>
                    <a href="{{ route('admin.feedback.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Back to List
                    </a>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Main Content -->
            <div class="col-lg-8">
                <!-- Feedback Content -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-comment-dots me-2"></i>
                            {{ $feedback->subject }}
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="feedback-message">
                            {!! nl2br(e($feedback->message)) !!}
                        </div>
                    </div>
                </div>

                <!-- Admin Notes -->
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-sticky-note me-2"></i>
                            Admin Notes
                        </h5>
                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="editNotes()">
                            <i class="fas fa-edit"></i>
                        </button>
                    </div>
                    <div class="card-body">
                        <div id="notesDisplay">
                            @if($feedback->admin_notes)
                                {!! nl2br(e($feedback->admin_notes)) !!}
                            @else
                                <em class="text-muted">No admin notes yet.</em>
                            @endif
                        </div>
                        <div id="notesEditor" style="display: none;">
                            <textarea class="form-control" id="adminNotes" rows="4" 
                                      placeholder="Add your notes here...">{{ $feedback->admin_notes }}</textarea>
                            <div class="mt-2">
                                <button type="button" class="btn btn-primary btn-sm" onclick="saveNotes()">
                                    Save Notes
                                </button>
                                <button type="button" class="btn btn-secondary btn-sm" onclick="cancelEditNotes()">
                                    Cancel
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Timeline -->
                @if($feedback->resolved_at || $feedback->admin)
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-history me-2"></i>
                            Timeline
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="timeline">
                            <div class="timeline-item">
                                <div class="timeline-marker bg-primary"></div>
                                <div class="timeline-content">
                                    <h6 class="mb-1">Feedback Submitted</h6>
                                    <p class="mb-1 text-muted">
                                        By {{ $feedback->name }} ({{ $feedback->email }})
                                    </p>
                                    <small class="text-muted">
                                        {{ $feedback->created_at->format('M j, Y \a\t g:i A') }}
                                    </small>
                                </div>
                            </div>

                            @if($feedback->admin)
                            <div class="timeline-item">
                                <div class="timeline-marker bg-info"></div>
                                <div class="timeline-content">
                                    <h6 class="mb-1">Status Updated</h6>
                                    <p class="mb-1 text-muted">
                                        Set to {{ $feedback->status_label }} by {{ $feedback->admin->name ?? 'Admin' }}
                                    </p>
                                    <small class="text-muted">
                                        {{ $feedback->updated_at->format('M j, Y \a\t g:i A') }}
                                    </small>
                                </div>
                            </div>
                            @endif

                            @if($feedback->resolved_at)
                            <div class="timeline-item">
                                <div class="timeline-marker bg-success"></div>
                                <div class="timeline-content">
                                    <h6 class="mb-1">Feedback Resolved</h6>
                                    <p class="mb-1 text-muted">
                                        Resolved by {{ $feedback->admin->name ?? 'Admin' }}
                                    </p>
                                    <small class="text-muted">
                                        {{ $feedback->resolved_at->format('M j, Y \a\t g:i A') }}
                                    </small>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
                @endif
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- User Information -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-user me-2"></i>
                            Contact Information
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Name:</label>
                            <p class="mb-1">{{ $feedback->name }}</p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Email:</label>
                            <p class="mb-1">
                                <a href="mailto:{{ $feedback->email }}">{{ $feedback->email }}</a>
                            </p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Category:</label>
                            <p class="mb-1">
                                <span class="badge {{ $feedback->category_badge_color }}">
                                    {{ $feedback->category_label }}
                                </span>
                            </p>
                        </div>
                        @if($feedback->rating)
                        <div class="mb-3">
                            <label class="form-label fw-bold">Rating:</label>
                            <p class="mb-1">
                                <span class="text-warning">{{ $feedback->rating_display }}</span>
                            </p>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Technical Information -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-info-circle me-2"></i>
                            Technical Details
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Feedback ID:</label>
                            <p class="mb-1">#{{ $feedback->id }}</p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Submitted:</label>
                            <p class="mb-1">{{ $feedback->created_at->format('M j, Y \a\t g:i A') }}</p>
                            <small class="text-muted">{{ $feedback->created_at->diffForHumans() }}</small>
                        </div>
                        @if($feedback->ip_address)
                        <div class="mb-3">
                            <label class="form-label fw-bold">IP Address:</label>
                            <p class="mb-1"><code>{{ $feedback->ip_address }}</code></p>
                        </div>
                        @endif
                        @if($feedback->user_agent)
                        <div class="mb-3">
                            <label class="form-label fw-bold">User Agent:</label>
                            <p class="mb-1">
                                <small class="text-muted">{{ Str::limit($feedback->user_agent, 100) }}</small>
                            </p>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-bolt me-2"></i>
                            Quick Actions
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            @if($feedback->status !== 'pending')
                            <button type="button" class="btn btn-warning btn-sm" 
                                    onclick="quickStatusUpdate('pending')">
                                Mark as Pending
                            </button>
                            @endif
                            
                            @if($feedback->status !== 'reviewed')
                            <button type="button" class="btn btn-info btn-sm" 
                                    onclick="quickStatusUpdate('reviewed')">
                                Mark as Reviewed
                            </button>
                            @endif
                            
                            @if($feedback->status !== 'resolved')
                            <button type="button" class="btn btn-success btn-sm" 
                                    onclick="quickStatusUpdate('resolved')">
                                Mark as Resolved
                            </button>
                            @endif
                            
                            @if($feedback->status !== 'archived')
                            <button type="button" class="btn btn-secondary btn-sm" 
                                    onclick="quickStatusUpdate('archived')">
                                Archive
                            </button>
                            @endif
                        </div>
                    </div>
                </div>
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
                    <div class="mb-3">
                        <label for="newStatus" class="form-label">Status</label>
                        <select class="form-select" id="newStatus" required>
                            @foreach(App\Models\Feedback::STATUSES as $key => $label)
                                <option value="{{ $key }}" {{ $feedback->status === $key ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="statusNotes" class="form-label">Status Update Notes (Optional)</label>
                        <textarea class="form-control" id="statusNotes" rows="3" 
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
.feedback-detail .card {
    border: none;
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
}

.feedback-detail .feedback-message {
    font-size: 1.1rem;
    line-height: 1.6;
    padding: 1rem;
    background-color: #f8f9fa;
    border-radius: 0.5rem;
    border-left: 4px solid #007bff;
}

.feedback-detail .timeline {
    position: relative;
    padding-left: 2rem;
}

.feedback-detail .timeline-item {
    position: relative;
    margin-bottom: 2rem;
}

.feedback-detail .timeline-item:before {
    content: '';
    position: absolute;
    left: -1.5rem;
    top: 0.5rem;
    bottom: -2rem;
    width: 2px;
    background-color: #dee2e6;
}

.feedback-detail .timeline-item:last-child:before {
    display: none;
}

.feedback-detail .timeline-marker {
    position: absolute;
    left: -2rem;
    top: 0.25rem;
    width: 1rem;
    height: 1rem;
    border-radius: 50%;
    border: 2px solid #fff;
    box-shadow: 0 0 0 2px currentColor;
}

.feedback-detail .timeline-content {
    background-color: #f8f9fa;
    padding: 1rem;
    border-radius: 0.5rem;
    border: 1px solid #dee2e6;
}

.feedback-detail .badge {
    font-size: 0.75em;
}

.feedback-detail .breadcrumb-item a {
    text-decoration: none;
}

.feedback-detail .breadcrumb-item a:hover {
    text-decoration: underline;
}
</style>
@endpush

@push('scripts')
<script>
// Update status modal
function updateStatus() {
    const modal = new bootstrap.Modal(document.getElementById('statusModal'));
    modal.show();
}

// Quick status update
async function quickStatusUpdate(status) {
    if (!confirm(`Are you sure you want to mark this feedback as ${status}?`)) {
        return;
    }
    
    await submitStatusUpdateRequest(status, '');
}

// Submit status update
async function submitStatusUpdate() {
    const status = document.getElementById('newStatus').value;
    const notes = document.getElementById('statusNotes').value;
    
    if (!status) {
        alert('Please select a status.');
        return;
    }
    
    await submitStatusUpdateRequest(status, notes);
    
    // Close modal
    bootstrap.Modal.getInstance(document.getElementById('statusModal')).hide();
}

// Status update request
async function submitStatusUpdateRequest(status, notes) {
    try {
        const response = await fetch(`/admin/feedback/{{ $feedback->id }}/status`, {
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
            showAlert('Status updated successfully!', 'success');
            // Reload page after a short delay to show updated data
            setTimeout(() => {
                window.location.reload();
            }, 1500);
        } else {
            showAlert(data.message || 'Error updating status', 'danger');
        }
    } catch (error) {
        showAlert('Network error occurred', 'danger');
    }
}

// Edit admin notes
function editNotes() {
    document.getElementById('notesDisplay').style.display = 'none';
    document.getElementById('notesEditor').style.display = 'block';
}

function cancelEditNotes() {
    document.getElementById('notesDisplay').style.display = 'block';
    document.getElementById('notesEditor').style.display = 'none';
}

// Save admin notes
async function saveNotes() {
    const notes = document.getElementById('adminNotes').value;
    
    try {
        const response = await fetch(`/admin/feedback/{{ $feedback->id }}/status`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                status: '{{ $feedback->status }}',
                admin_notes: notes
            })
        });
        
        const data = await response.json();
        
        if (response.ok) {
            // Update the notes display
            const notesDisplay = document.getElementById('notesDisplay');
            if (notes.trim()) {
                notesDisplay.innerHTML = notes.replace(/\n/g, '<br>');
            } else {
                notesDisplay.innerHTML = '<em class="text-muted">No admin notes yet.</em>';
            }
            
            cancelEditNotes();
            showAlert('Notes updated successfully!', 'success');
        } else {
            showAlert(data.message || 'Error updating notes', 'danger');
        }
    } catch (error) {
        showAlert('Network error occurred', 'danger');
    }
}

// Delete feedback
async function deleteFeedback() {
    if (!confirm('Are you sure you want to delete this feedback? This action cannot be undone.')) {
        return;
    }
    
    try {
        const response = await fetch(`/admin/feedback/{{ $feedback->id }}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        });
        
        const data = await response.json();
        
        if (response.ok) {
            showAlert('Feedback deleted successfully!', 'success');
            // Redirect to list after deletion
            setTimeout(() => {
                window.location.href = '{{ route("admin.feedback.index") }}';
            }, 1500);
        } else {
            showAlert(data.message || 'Error deleting feedback', 'danger');
        }
    } catch (error) {
        showAlert('Network error occurred', 'danger');
    }
}

// Show alert messages
function showAlert(message, type = 'info') {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
    alertDiv.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    document.querySelector('.container-fluid').insertBefore(alertDiv, document.querySelector('nav'));
    
    // Auto-dismiss after 5 seconds
    setTimeout(() => {
        if (alertDiv.parentNode) {
            alertDiv.remove();
        }
    }, 5000);
}
</script>
@endpush
@endsection