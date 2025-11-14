@extends('layouts.admin')

@section('title', 'Trusted Devices')

@section('content')
<style>
    /* Dark mode table header fix */
    [data-theme="dark"] .table thead th {
        background-color: #404040 !important;
        color: #ffffff !important;
        border-color: #555555 !important;
    }
    
    [data-theme="dark"] .table-hover tbody tr:hover {
        background-color: rgba(255, 255, 255, 0.1) !important;
        color: #ffffff !important;
    }
    
    [data-theme="dark"] .card-header {
        background-color: #2d2d2d !important;
        color: #ffffff !important;
        border-bottom: 1px solid #404040 !important;
    }
    
    [data-theme="dark"] .card-header h4 {
        color: #ffffff !important;
    }
    
    [data-theme="dark"] .alert-info {
        background-color: #1f4e79 !important;
        border-color: #2980b9 !important;
        color: #ffffff !important;
    }
    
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
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        <i class="fas fa-shield-alt text-primary me-2"></i>
                        Trusted Devices
                    </h4>
                    <div>
                        <button class="btn btn-outline-primary btn-sm" onclick="checkCurrentDevice()">
                            <i class="fas fa-desktop me-1"></i>
                            Check Current Device
                        </button>
                        <button class="btn btn-outline-secondary btn-sm" onclick="refreshDevices()">
                            <i class="fas fa-sync-alt me-1"></i>
                            Refresh
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <h6><i class="fas fa-info-circle me-2"></i>About Trusted Devices</h6>
                        <p class="mb-0">Trusted devices are automatically remembered for 30 days. You can manage them here to revoke access or rename them for easier identification.</p>
                    </div>

                    @if($trustedDevices->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Device</th>
                                        <th>Platform</th>
                                        <th>Browser</th>
                                        <th>Last Used</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($trustedDevices as $device)
                                        <tr id="device-{{ $device->id }}">
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <i class="fas fa-{{ $device->platform === 'Windows' ? 'windows' : ($device->platform === 'macOS' ? 'apple' : ($device->platform === 'Linux' ? 'linux' : ($device->platform === 'Android' ? 'android' : ($device->platform === 'iOS' ? 'apple' : 'desktop')))) }} text-muted me-2"></i>
                                                    <div>
                                                        <div class="fw-bold device-name" data-device-id="{{ $device->id }}">
                                                            {{ $device->device_name ?: $device->device_info }}
                                                        </div>
                                                        <small class="text-muted">{{ $device->location }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge bg-light text-dark">{{ $device->platform ?: 'Unknown' }}</span>
                                            </td>
                                            <td>
                                                <span class="badge bg-light text-dark">{{ $device->browser ?: 'Unknown' }}</span>
                                            </td>
                                            <td>
                                                @if($device->last_used_at)
                                                    <span data-bs-toggle="tooltip" title="{{ $device->last_used_at->format('F j, Y \a\t g:i:s A T') }}">
                                                        {{ $device->last_used_at->diffForHumans() }}
                                                    </span>
                                                @else
                                                    <span class="text-muted">Never</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($device->isTrusted())
                                                    <span class="badge bg-success">
                                                        <i class="fas fa-check me-1"></i>Trusted
                                                    </span>
                                                @else
                                                    <span class="badge bg-warning">
                                                        <i class="fas fa-clock me-1"></i>Pending
                                                    </span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="btn-group btn-group-sm" role="group">
                                                    <button class="btn btn-outline-primary rename-device-btn" 
                                                            data-device-id="{{ $device->id }}" 
                                                            data-device-name="{{ $device->device_name ?: $device->device_info }}"
                                                            data-bs-toggle="tooltip" title="Rename Device">
                                                        <i class="fas fa-edit"></i>
                                                    </button>
                                                    <button class="btn btn-outline-danger revoke-device-btn" 
                                                            data-device-id="{{ $device->id }}"
                                                            data-bs-toggle="tooltip" title="Revoke Trust">
                                                        <i class="fas fa-ban"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-mobile-alt fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No Trusted Devices</h5>
                            <p class="text-muted">You haven't trusted any devices yet. When you log in from a new device, you'll receive an email to verify it.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Rename Device Modal -->
<div class="modal fade" id="renameDeviceModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Rename Device</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="renameDeviceForm">
                    <div class="mb-3">
                        <label for="deviceName" class="form-label">Device Name</label>
                        <input type="text" class="form-control" id="deviceName" placeholder="Enter a friendly name for this device" maxlength="255">
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="submitRename()">Save Changes</button>
            </div>
        </div>
    </div>
</div>

<!-- Current Device Info Modal -->
<div class="modal fade" id="currentDeviceModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Current Device Information</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="currentDeviceInfo">
                    <div class="text-center">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-2">Checking device information...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let currentRenameDeviceId = null;

// Initialize tooltips and event listeners
document.addEventListener('DOMContentLoaded', function() {
    // Check if Bootstrap is loaded
    if (typeof bootstrap !== 'undefined') {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    }
    
    // Add event listeners for rename and revoke buttons
    document.addEventListener('click', function(e) {
        if (e.target.closest('.rename-device-btn')) {
            const btn = e.target.closest('.rename-device-btn');
            const deviceId = btn.dataset.deviceId;
            const deviceName = btn.dataset.deviceName;
            renameDevice(deviceId, deviceName);
        }
        
        if (e.target.closest('.revoke-device-btn')) {
            const btn = e.target.closest('.revoke-device-btn');
            const deviceId = btn.dataset.deviceId;
            revokeDevice(deviceId);
        }
    });
});

function checkCurrentDevice() {
    // Check if Bootstrap is loaded
    if (typeof bootstrap === 'undefined') {
        alert('Bootstrap is not loaded. Please refresh the page.');
        return;
    }
    
    const modal = new bootstrap.Modal(document.getElementById('currentDeviceModal'));
    modal.show();
    
    fetch('{{ route("device.check-current") }}', {
        method: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            const info = data.deviceInfo;
            const isTrusted = data.isTrusted;
            
            document.getElementById('currentDeviceInfo').innerHTML = `
                <div class="card">
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-sm-6">
                                <label class="form-label fw-bold">Browser:</label>
                                <div>${info.browser}</div>
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label fw-bold">Platform:</label>
                                <div>${info.platform}</div>
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label fw-bold">IP Address:</label>
                                <div>${info.ip}</div>
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label fw-bold">Device ID:</label>
                                <div><small class="text-muted">${info.fingerprint}</small></div>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold">Status:</label>
                                <div>
                                    ${isTrusted 
                                        ? '<span class="badge bg-success"><i class="fas fa-check me-1"></i>Trusted Device</span>'
                                        : '<span class="badge bg-warning"><i class="fas fa-exclamation-triangle me-1"></i>Not Trusted</span>'
                                    }
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        } else {
            document.getElementById('currentDeviceInfo').innerHTML = `
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Error checking device information: ${data.message || 'Unknown error'}
                </div>
            `;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        document.getElementById('currentDeviceInfo').innerHTML = `
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-triangle me-2"></i>
                Failed to check device information. Please try again.
            </div>
        `;
    });
}

function refreshDevices() {
    location.reload();
}

function renameDevice(deviceId, currentName) {
    currentRenameDeviceId = deviceId;
    document.getElementById('deviceName').value = currentName;
    
    if (typeof bootstrap !== 'undefined') {
        const modal = new bootstrap.Modal(document.getElementById('renameDeviceModal'));
        modal.show();
    } else {
        // Fallback for if Bootstrap is not loaded
        document.getElementById('renameDeviceModal').style.display = 'block';
    }
}

function submitRename() {
    const newName = document.getElementById('deviceName').value.trim();
    
    if (!newName) {
        alert('Please enter a device name.');
        return;
    }
    
    fetch(`{{ url('admin/device') }}/${currentRenameDeviceId}/manage`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json',
        },
        body: JSON.stringify({
            action: 'rename',
            name: newName
        })
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            // Update the device name in the table
            const deviceNameElement = document.querySelector(`[data-device-id="${currentRenameDeviceId}"]`);
            if (deviceNameElement) {
                deviceNameElement.textContent = newName;
            }
            
            // Close modal
            if (typeof bootstrap !== 'undefined') {
                bootstrap.Modal.getInstance(document.getElementById('renameDeviceModal')).hide();
            } else {
                document.getElementById('renameDeviceModal').style.display = 'none';
            }
            
            // Show success message
            showAlert('success', data.message);
        } else {
            alert('Error: ' + (data.message || 'Unknown error'));
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Failed to rename device. Please try again.');
    });
}

function revokeDevice(deviceId) {
    if (!confirm('Are you sure you want to revoke trust for this device? You will need to verify it again if you log in from this device.')) {
        return;
    }
    
    fetch(`/admin/security/trusted-devices/${deviceId}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json',
        }
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            // Remove the device row from the table
            const deviceRow = document.getElementById(`device-${deviceId}`);
            if (deviceRow) {
                deviceRow.remove();
            }
            
            // Show success message
            showAlert('success', data.message);
            
            // Check if no devices left
            if (document.querySelectorAll('tbody tr').length === 0) {
                location.reload();
            }
        } else {
            showAlert('danger', 'Error: ' + (data.message || 'Unknown error'));
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showAlert('danger', 'Failed to revoke device. Please try again.');
    });
}

function showAlert(type, message) {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
    alertDiv.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    `;
    
    const cardBody = document.querySelector('.card-body');
    if (cardBody) {
        cardBody.insertBefore(alertDiv, cardBody.firstChild);
    }
    
    // Auto-dismiss after 5 seconds
    setTimeout(() => {
        if (alertDiv.parentNode) {
            alertDiv.remove();
        }
    }, 5000);
}
</script>
@endpush
