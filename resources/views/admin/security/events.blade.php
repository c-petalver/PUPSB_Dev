@extends('layouts.admin')

@section('title', 'Security Events')

@section('content')
<style>
    /* Mobile responsiveness fixes */
    @media (max-width: 900px) {
        /* Force full width on mobile */
        html, body {
            width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            overflow-x: hidden !important;
        }
        
        body, 
        body.sidebar-collapsed,
        .app, 
        .content, 
        .main-content,
        .main-content-wrapper {
            margin-left: 0 !important;
            width: 100% !important;
            position: relative !important;
            left: 0 !important;
        }
        
        .container-fluid {
            margin-left: 0 !important;
            margin-right: 0 !important;
            padding-left: 15px !important;
            padding-right: 15px !important;
            padding-bottom: 120px !important; /* Extra space for mobile bottom nav */
            width: 100% !important;
            max-width: none !important;
        }
        
        .sidebar {
            display: none !important;
        }
    }
    
    @media (max-width: 768px) {
        .container-fluid {
            padding: 10px !important;
        }
        
        .card {
            margin-bottom: 15px;
        }
        
        .btn {
            font-size: 12px;
            padding: 5px 10px;
        }
        
        .table {
            font-size: 11px;
        }
        
        .table-responsive {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }
        
        .modal-dialog {
            margin: 10px;
            max-width: calc(100% - 20px);
        }
        
        .row .col-md-3, .row .col-md-6 {
            width: 100%;
            margin-bottom: 10px;
        }
    }
    
    @media (max-width: 480px) {
        .container-fluid {
            padding: 5px !important;
        }
        
        .btn {
            font-size: 10px;
            padding: 3px 6px;
        }
        
        .modal-dialog {
            margin: 5px;
            max-width: calc(100% - 10px);
        }
        
        .card-header h5 {
            font-size: 1rem;
        }
    }
</style>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <h4 class="page-title">Security Events</h4>
                <!-- <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.security.dashboard') }}">Security</a></li>
                    <li class="breadcrumb-item active">Events</li>
                </ol> -->
            </div>
        </div>
    </div>

    <!-- Enhanced Filters with Auto-filtering -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-light">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-filter text-primary"></i> Filter Events
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row" id="filterForm">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label">Event Type</label>
                                <select name="event_type" class="form-control auto-filter" onchange="autoFilter()">
                                    <option value="">All Types</option>
                                    <option value="login_attempt" {{ request('event_type') == 'login_attempt' ? 'selected' : '' }}>Login Attempt</option>
                                    <option value="failed_login" {{ request('event_type') == 'failed_login' ? 'selected' : '' }}>Failed Login</option>
                                    <option value="suspicious_activity" {{ request('event_type') == 'suspicious_activity' ? 'selected' : '' }}>Suspicious Activity</option>
                                    <option value="trust_score_changed" {{ request('event_type') == 'trust_score_changed' ? 'selected' : '' }}>Trust Score Changed</option>
                                    <option value="device_added" {{ request('event_type') == 'device_added' ? 'selected' : '' }}>Device Added</option>
                                    <option value="security_violation" {{ request('event_type') == 'security_violation' ? 'selected' : '' }}>Security Violation</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label">Severity</label>
                                <select name="severity" class="form-control auto-filter" onchange="autoFilter()">
                                    <option value="">All Severities</option>
                                    <option value="INFO" {{ request('severity') == 'INFO' ? 'selected' : '' }}>Info</option>
                                    <option value="LOW" {{ request('severity') == 'LOW' ? 'selected' : '' }}>Low</option>
                                    <option value="MEDIUM" {{ request('severity') == 'MEDIUM' ? 'selected' : '' }}>Medium</option>
                                    <option value="HIGH" {{ request('severity') == 'HIGH' ? 'selected' : '' }}>High</option>
                                    <option value="CRITICAL" {{ request('severity') == 'CRITICAL' ? 'selected' : '' }}>Critical</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label">From Date</label>
                                <input type="date" name="date_from" class="form-control auto-filter" value="{{ request('date_from') }}" onchange="autoFilter()">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label">To Date</label>
                                <input type="date" name="date_to" class="form-control auto-filter" value="{{ request('date_to') }}" onchange="autoFilter()">
                            </div>
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-12">
                            <button type="button" class="btn btn-outline-secondary btn-sm" onclick="clearFilters()">
                                <i class="fas fa-times"></i> Clear Filters
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Enhanced Events Table -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center bg-light">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-shield-alt text-primary"></i> Security Events
                        @if(isset($events) && $events->count() > 0)
                            <span class="badge badge-secondary ml-2">{{ $events->total() }}</span>
                        @endif
                    </h5>
                    <div class="btn-group">
                        <button type="button" class="btn btn-outline-primary btn-sm" onclick="refreshEvents()" title="Refresh Events">
                            <i class="fas fa-sync-alt"></i> Refresh
                        </button>
                        <button type="button" class="btn btn-outline-danger btn-sm" onclick="clearOldEvents()" title="Clear Old Events">
                            <i class="fas fa-trash-alt"></i> Clear Old
                        </button>
                        <button type="button" class="btn btn-outline-success btn-sm" onclick="exportEvents()" title="Export Events">
                            <i class="fas fa-download"></i> Export
                        </button>
                    </div>
                </div>
                <div class="card-body p-0">
                    @if(isset($events) && count($events) > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Timestamp</th>
                                        <th>Event Type</th>
                                        <th>Severity</th>
                                        <th>Admin</th>
                                        <th>IP Address</th>
                                        <th>Details</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($events as $event)
                                    <tr class="{{ $event->severity == 'CRITICAL' || $event->severity == 'HIGH' ? 'table-danger' : ($event->severity == 'MEDIUM' ? 'table-warning' : '') }}">
                                        <td>
                                            <div class="text-nowrap">
                                                <small class="d-block font-weight-bold">{{ $event->created_at->format('M d, Y') }}</small>
                                                <small class="text-muted">{{ $event->created_at->format('H:i:s') }}</small>
                                                <br><small class="text-info">{{ $event->created_at->diffForHumans() }}</small>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-primary px-2 py-1">
                                                {{ ucfirst(str_replace('_', ' ', $event->event_type)) }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ getSeverityColor($event->severity) }} px-2 py-1">
                                                <i class="{{ getSeverityIcon($event->severity) }}"></i>
                                                {{ $event->severity }}
                                            </span>
                                        </td>
                                        <td>
                                            @if(isset($event->admin))
                                                <div class="text-nowrap">
                                                    <strong>{{ $event->admin->first_name }} {{ $event->admin->last_name }}</strong>
                                                    <br><small class="text-muted">ID: {{ $event->admin_id }}</small>
                                                </div>
                                            @else
                                                <span class="text-muted">Admin ID: {{ $event->admin_id }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            <code class="bg-light px-2 py-1 rounded text-dark">{{ $event->source_ip ?? 'N/A' }}</code>
                                        </td>
                                        <td>
                                            @if($event->event_data)
                                                @php $data = $event->event_data; @endphp
                                                <div class="small">
                                                    @if(isset($data['risk_score']))
                                                        <span class="badge bg-warning text-dark">Risk: {{ $data['risk_score'] }}</span><br>
                                                    @endif
                                                    @if(isset($data['trust_score']))
                                                        <span class="badge bg-info">Trust: {{ $data['trust_score'] }}</span><br>
                                                    @endif
                                                    @if(isset($data['change']))
                                                        <span class="badge bg-secondary">{{ $data['change'] }}</span><br>
                                                    @endif
                                                    @if(isset($data['device_name']))
                                                        <span class="text-dark">Device: {{ $data['device_name'] }}</span><br>
                                                    @endif
                                                </div>
                                            @endif
                                            @if($event->notes)
                                                <small class="text-dark d-block mt-1">{{ Str::limit($event->notes, 50) }}</small>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <button type="button" class="btn btn-outline-info" onclick="viewEventDetails(this)" data-event-id="{{ $event->id }}" title="View Details">
                                                    <i class="fas fa-eye"></i> View
                                                </button>
                                                @if(!$event->investigated)
                                                    <button type="button" class="btn btn-outline-warning" onclick="markInvestigated(this)" data-event-id="{{ $event->id }}" title="Mark as Investigated">
                                                        <i class="fas fa-search"></i> Investigate
                                                    </button>
                                                @else
                                                    <button type="button" class="btn btn-sm btn-success" disabled title="Already Investigated">
                                                        <i class="fas fa-check"></i> Investigated
                                                    </button>
                                                @endif
                                                @if(!$event->resolved)
                                                    <button type="button" class="btn btn-outline-success" onclick="markResolved(this)" data-event-id="{{ $event->id }}" title="Mark as Resolved">
                                                        <i class="fas fa-check-circle"></i> Resolve
                                                    </button>
                                                @else
                                                    <button type="button" class="btn btn-sm btn-outline-success" disabled title="Already Resolved">
                                                        <i class="fas fa-check-double"></i> Resolved
                                                    </button>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Enhanced Pagination -->
                        <div class="card-footer bg-light">
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="text-muted">
                                    Showing {{ $events->firstItem() }} to {{ $events->lastItem() }} of {{ $events->total() }} events
                                </div>
                                <div>
                                    {{ $events->links() }}
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-shield-alt fa-4x text-muted mb-3"></i>
                            <h5 class="text-muted">No Security Events Found</h5>
                            <p class="text-muted">No security events match your current filters.</p>
                            @if(request()->hasAny(['event_type', 'severity', 'date_from', 'date_to']))
                                <button type="button" class="btn btn-outline-primary" onclick="clearFilters()">
                                    <i class="fas fa-times"></i> Clear Filters
                                </button>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Enhanced Event Details Modal -->
<div class="modal fade" id="eventDetailsModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content shadow">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="fas fa-shield-alt"></i> Event Details
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body" id="eventDetailsContent">
                <div class="text-center py-3">
                    <i class="fas fa-spinner fa-spin fa-2x text-primary"></i>
                    <p class="mt-2">Loading event details...</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    <i class="fas fa-times"></i> Close
                </button>
            </div>
        </div>
    </div>
</div>

<script>
// Auto-filtering functionality
function autoFilter() {
    const form = document.getElementById('filterForm');
    const formData = new FormData();
    
    // Collect all filter values
    const selects = form.querySelectorAll('.auto-filter');
    selects.forEach(select => {
        if (select.value) {
            formData.append(select.name, select.value);
        }
    });
    
    // Build URL with parameters
    const params = new URLSearchParams(formData);
    const url = '{{ route("admin.security.events") }}' + (params.toString() ? '?' + params.toString() : '');
    
    // Navigate to filtered URL
    window.location.href = url;
}

function clearFilters() {
    window.location.href = '{{ route("admin.security.events") }}';
}

function refreshEvents() {
    location.reload();
}

function exportEvents() {
    // Collect current filter parameters
    const params = new URLSearchParams(window.location.search);
    params.append('export', 'csv');
    
    // Create download link
    const url = '{{ route("admin.security.events") }}?' + params.toString();
    window.open(url, '_blank');
}

function clearOldEvents() {
    if (confirm('Clear events older than 30 days? This action cannot be undone.')) {
        showToast('This feature will be implemented in a future update.', 'info');
    }
}

function viewEventDetails(button) {
    const eventId = button.getAttribute('data-event-id');
    showToast('Event details view will be implemented in a future update.', 'info');
}

function markInvestigated(button) {
    const eventId = button.getAttribute('data-event-id');
    
    if (!confirm('Mark this event as investigated?')) {
        return;
    }
    
    // Show loading state
    button.disabled = true;
    const originalHtml = button.innerHTML;
    button.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
    
    fetch(`/admin/security/events/${eventId}/investigate`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast('Event marked as investigated successfully!', 'success');
            setTimeout(() => location.reload(), 1000);
        } else {
            showToast('Failed to mark as investigated: ' + (data.message || 'Unknown error'), 'error');
            button.disabled = false;
            button.innerHTML = originalHtml;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('Error marking as investigated', 'error');
        button.disabled = false;
        button.innerHTML = originalHtml;
    });
}

function markResolved(button) {
    const eventId = button.getAttribute('data-event-id');
    
    if (!confirm('Mark this event as resolved/false positive?')) {
        return;
    }
    
    // Show loading state
    button.disabled = true;
    const originalHtml = button.innerHTML;
    button.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
    
    fetch(`/admin/security/events/${eventId}/false-positive`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast('Event marked as resolved successfully!', 'success');
            setTimeout(() => location.reload(), 1000);
        } else {
            showToast('Failed to mark as resolved: ' + (data.message || 'Unknown error'), 'error');
            button.disabled = false;
            button.innerHTML = originalHtml;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('Error marking as resolved', 'error');
        button.disabled = false;
        button.innerHTML = originalHtml;
    });
}

// Toast notification function
function showToast(message, type = 'info') {
    // Create toast container if it doesn't exist
    let toastContainer = document.getElementById('toast-container');
    if (!toastContainer) {
        toastContainer = document.createElement('div');
        toastContainer.id = 'toast-container';
        toastContainer.style.position = 'fixed';
        toastContainer.style.top = '20px';
        toastContainer.style.right = '20px';
        toastContainer.style.zIndex = '9999';
        document.body.appendChild(toastContainer);
    }
    
    // Create toast element
    const toast = document.createElement('div');
    toast.className = `alert alert-${type === 'error' ? 'danger' : type} alert-dismissible fade show`;
    toast.style.minWidth = '300px';
    toast.innerHTML = `
        ${message}
        <button type="button" class="close" data-dismiss="alert">
            <span>&times;</span>
        </button>
    `;
    
    toastContainer.appendChild(toast);
    
    // Auto-remove after 5 seconds
    setTimeout(() => {
        if (toast.parentNode) {
            toast.parentNode.removeChild(toast);
        }
    }, 5000);
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    // Add loading states to filter elements
    const filterElements = document.querySelectorAll('.auto-filter');
    filterElements.forEach(element => {
        element.addEventListener('change', function() {
            this.style.opacity = '0.7';
            setTimeout(() => {
                this.style.opacity = '1';
            }, 100);
        });
    });
});
</script>

@php
function getSeverityColor($severity) {
    switch($severity) {
        case 'CRITICAL': return 'danger';
        case 'HIGH': return 'danger';  
        case 'MEDIUM': return 'warning';
        case 'LOW': return 'info';
        case 'INFO': return 'secondary';
        default: return 'secondary';
    }
}

function getSeverityIcon($severity) {
    switch($severity) {
        case 'CRITICAL': return 'fas fa-exclamation-triangle';
        case 'HIGH': return 'fas fa-exclamation-circle';
        case 'MEDIUM': return 'fas fa-exclamation';
        case 'LOW': return 'fas fa-info-circle';
        case 'INFO': return 'fas fa-info';
        default: return 'fas fa-question';
    }
}
@endphp

<script>
function viewEventDetails(button) {
    const eventId = button.getAttribute('data-event-id');
    alert('Event details view will be implemented in a future update.');
    // fetch(`/admin/security/events/${eventId}`)
    //     .then(response => response.json())
    //     .then(data => {
    //         if (data.success) {
    //             document.getElementById('eventDetailsContent').innerHTML = `
    //                 <div class="row">
    //                     <div class="col-md-6">
    //                         <strong>Event ID:</strong> ${data.event.id}<br>
    //                         <strong>Type:</strong> ${data.event.event_type}<br>
    //                         <strong>Severity:</strong> <span class="badge badge-${getSeverityColorJS(data.event.severity)}">${data.event.severity}</span><br>
    //                         <strong>Timestamp:</strong> ${data.event.created_at}<br>
    //                         <strong>IP Address:</strong> <code>${data.event.source_ip || 'N/A'}</code><br>
    //                         <strong>Detection Method:</strong> ${data.event.detection_method || 'N/A'}<br>
    //                     </div>
    //                     <div class="col-md-6">
    //                         <strong>Admin ID:</strong> ${data.event.admin_id}<br>
    //                         <strong>Device Fingerprint:</strong> <code>${data.event.device_fingerprint || 'N/A'}</code><br>
    //                         <strong>Investigated:</strong> ${data.event.investigated ? 'Yes' : 'No'}<br>
    //                         <strong>Resolved:</strong> ${data.event.resolved ? 'Yes' : 'No'}<br>
    //                         <strong>False Positive:</strong> ${data.event.false_positive ? 'Yes' : 'No'}<br>
    //                     </div>
    //                 </div>
    //                 <hr>
    //                 <div class="row">
    //                     <div class="col-12">
    //                         <strong>User Agent:</strong><br>
    //                         <small><code>${data.event.user_agent || 'N/A'}</code></small>
    //                     </div>
    //                 </div>
    //                 <hr>
    //                 <div class="row">
    //                     <div class="col-12">
    //                         <strong>Event Data:</strong><br>
    //                         <pre class="bg-light p-3">${JSON.stringify(data.event.event_data, null, 2)}</pre>
    //                     </div>
    //                 </div>
    //                 ${data.event.notes ? `
    //                 <hr>
    //                 <div class="row">
    //                     <div class="col-12">
    //                         <strong>Notes:</strong><br>
    //                         <p>${data.event.notes}</p>
    //                     </div>
    //                 </div>
    //                 ` : ''}
    //             `;
    //             $('#eventDetailsModal').modal('show');
    //         } else {
    //             alert('Failed to load event details');
    //         }
    //     })
    //     .catch(error => {
    //         console.error('Error:', error);
    //         alert('Error loading event details');
    //     });
}

function markInvestigated(button) {
    const eventId = button.getAttribute('data-event-id');
    fetch(`/admin/security/events/${eventId}/investigate`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert('Failed to mark as investigated: ' + (data.message || 'Unknown error'));
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error marking as investigated');
    });
}

function markResolved(button) {
    const eventId = button.getAttribute('data-event-id');
    fetch(`/admin/security/events/${eventId}/false-positive`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert('Failed to mark as resolved: ' + (data.message || 'Unknown error'));
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error marking as resolved');
    });
}

function getSeverityColorJS(severity) {
    switch(severity) {
        case 'CRITICAL': return 'danger';
        case 'HIGH': return 'danger';
        case 'MEDIUM': return 'warning';
        case 'LOW': return 'info';
        case 'INFO': return 'secondary';
        default: return 'secondary';
    }
}
</script>

@endsection
