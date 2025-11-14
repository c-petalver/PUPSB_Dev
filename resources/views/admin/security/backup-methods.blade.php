@extends('layouts.app')

@section('title', 'Backup Authentication Methods')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <h4 class="page-title">Backup Authentication Methods</h4>
                <!-- <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.security.dashboard') }}">Security</a></li>
                    <li class="breadcrumb-item active">Backup Methods</li>
                </ol> -->
            </div>
        </div>
    </div>

    <!-- Backup Codes Section -->
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Backup Codes</h5>
                </div>
                <div class="card-body">
                    @if(isset($backup_codes) && count($backup_codes) > 0)
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle"></i>
                            <strong>Important:</strong> Store these codes securely. Each code can only be used once.
                        </div>
                        
                        <div class="backup-codes">
                            @foreach($backup_codes as $code)
                                <div class="code-item mb-2 p-2 bg-light rounded">
                                    <code>{{ $code }}</code>
                                    @if(isset($used_codes) && in_array($code, $used_codes))
                                        <span class="badge badge-danger ml-2">Used</span>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                        
                        <div class="mt-3">
                            <button type="button" class="btn btn-warning" onclick="regenerateBackupCodes()">
                                <i class="fas fa-sync"></i> Regenerate Codes
                            </button>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-key fa-3x text-muted mb-3"></i>
                            <p class="text-muted">No backup codes generated yet.</p>
                            <button type="button" class="btn btn-primary" onclick="generateBackupCodes()">
                                <i class="fas fa-plus"></i> Generate Backup Codes
                            </button>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Security Questions</h5>
                </div>
                <div class="card-body">
                    <div class="text-center py-4">
                        <i class="fas fa-question-circle fa-3x text-muted mb-3"></i>
                        <p class="text-muted">Security questions will be available in a future update.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Hardware Keys Section -->
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Hardware Keys</h5>
                </div>
                <div class="card-body">
                    <div class="text-center py-4">
                        <i class="fas fa-usb fa-3x text-muted mb-3"></i>
                        <p class="text-muted">Hardware key support will be available in a future update.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Trusted Contacts</h5>
                </div>
                <div class="card-body">
                    <div class="text-center py-4">
                        <i class="fas fa-users fa-3x text-muted mb-3"></i>
                        <p class="text-muted">Trusted contact recovery will be available in a future update.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Usage Statistics -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Backup Method Usage</h5>
                </div>
                <div class="card-body">
                    @if(isset($usage_stats) && count($usage_stats) > 0)
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Method Type</th>
                                        <th>Last Used</th>
                                        <th>Usage Count</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($usage_stats as $stat)
                                    <tr>
                                        <td>
                                            <span class="badge badge-info">{{ ucfirst(str_replace('_', ' ', $stat->method_type)) }}</span>
                                        </td>
                                        <td>{{ $stat->last_used_at ? $stat->last_used_at->diffForHumans() : 'Never' }}</td>
                                        <td>{{ $stat->usage_count }}</td>
                                        <td>
                                            <span class="badge badge-{{ $stat->is_active ? 'success' : 'secondary' }}">
                                                {{ $stat->is_active ? 'Active' : 'Inactive' }}
                                            </span>
                                        </td>
                                        <td>
                                            @if($stat->is_active)
                                                <button type="button" class="btn btn-sm btn-outline-danger" onclick="deactivateMethod(this)" data-method-id="{{ $stat->id }}">
                                                    <i class="fas fa-times"></i> Deactivate
                                                </button>
                                            @else
                                                <button type="button" class="btn btn-sm btn-outline-success" onclick="activateMethod(this)" data-method-id="{{ $stat->id }}">
                                                    <i class="fas fa-check"></i> Activate
                                                </button>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-chart-bar fa-3x text-muted mb-3"></i>
                            <p class="text-muted">No backup methods have been used yet.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function generateBackupCodes() {
    if (confirm('Generate new backup codes? This will replace any existing codes.')) {
        fetch('/admin/security/backup-methods/generate-codes', {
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
                alert('Failed to generate backup codes: ' + (data.message || 'Unknown error'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error generating backup codes');
        });
    }
}

function regenerateBackupCodes() {
    if (confirm('Regenerate backup codes? This will invalidate all existing codes.')) {
        generateBackupCodes();
    }
}

function deactivateMethod(button) {
    const methodId = button.getAttribute('data-method-id');
    if (confirm('Deactivate this backup method?')) {
        alert('This feature will be implemented in a future update.');
        // fetch(`/admin/security/backup-methods/${methodId}/deactivate`, {
        //     method: 'POST',
        //     headers: {
        //         'Content-Type': 'application/json',
        //         'X-CSRF-TOKEN': '{{ csrf_token() }}'
        //     }
        // })
        // .then(response => response.json())
        // .then(data => {
        //     if (data.success) {
        //         location.reload();
        //     } else {
        //         alert('Failed to deactivate method: ' + (data.message || 'Unknown error'));
        //     }
        // })
        // .catch(error => {
        //     console.error('Error:', error);
        //     alert('Error deactivating method');
        // });
    }
}

function activateMethod(button) {
    const methodId = button.getAttribute('data-method-id');
    alert('This feature will be implemented in a future update.');
    // fetch(`/admin/security/backup-methods/${methodId}/activate`, {
    //     method: 'POST',
    //     headers: {
    //         'Content-Type': 'application/json',
    //         'X-CSRF-TOKEN': '{{ csrf_token() }}'
    //     }
    // })
    // .then(response => response.json())
    // .then(data => {
    //     if (data.success) {
    //         location.reload();
    //     } else {
    //         alert('Failed to activate method: ' + (data.message || 'Unknown error'));
    //     }
    // })
    // .catch(error => {
    //     console.error('Error:', error);
    //     alert('Error activating method');
    // });
}
</script>

<style>
.backup-codes .code-item {
    font-family: 'Courier New', monospace;
    font-size: 14px;
    border: 1px solid #dee2e6;
}

.backup-codes code {
    background: none;
    color: #495057;
    font-size: 14px;
}
</style>
@endsection
