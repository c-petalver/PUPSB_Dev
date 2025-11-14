@extends('layouts.admin')

@section('title', 'Security Dashboard')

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
            padding-bottom: 90px !important;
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
        
        .col-xl-3, .col-sm-6 {
            width: 100%;
            margin-bottom: 15px;
        }
        
        .card {
            margin-bottom: 15px;
        }
        
        .btn {
            font-size: 12px;
            padding: 5px 10px;
        }
        
        .card-header h6 {
            font-size: 1rem;
        }
        
        .card-body {
            padding: 15px;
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
        
        .card-body {
            padding: 10px;
        }
    }
</style>

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header pb-0">
                    <h6>Security Dashboard</h6>
                    <p class="text-sm mb-0">Overview of your account security status</p>
                </div>
                <div class="card-body px-0 pt-0 pb-2">
                    
                    <!-- Security Metrics Cards -->
                    <div class="row px-4 mb-4">
                        <div class="col-xl-3 col-sm-6">
                            <div class="card">
                                <div class="card-body p-3">
                                    <div class="row">
                                        <div class="col-8">
                                            <div class="numbers">
                                                <p class="text-sm mb-0 text-capitalize font-weight-bold">Total Devices</p>
                                                <h5 class="font-weight-bolder mb-0">
                                                    {{ $dashboardData['device_summary']['total_devices'] }}
                                                </h5>
                                            </div>
                                        </div>
                                        <div class="col-4 text-end">
                                            <div class="icon icon-shape bg-gradient-primary shadow text-center border-radius-md">
                                                <i class="ni ni-mobile-button text-lg opacity-10" aria-hidden="true"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-xl-3 col-sm-6">
                            <div class="card">
                                <div class="card-body p-3">
                                    <div class="row">
                                        <div class="col-8">
                                            <div class="numbers">
                                                <p class="text-sm mb-0 text-capitalize font-weight-bold">Trusted Devices</p>
                                                <h5 class="font-weight-bolder mb-0">
                                                    {{ $dashboardData['device_summary']['trusted_devices'] }}
                                                </h5>
                                            </div>
                                        </div>
                                        <div class="col-4 text-end">
                                            <div class="icon icon-shape bg-gradient-success shadow text-center border-radius-md">
                                                <i class="ni ni-check-bold text-lg opacity-10" aria-hidden="true"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-xl-3 col-sm-6">
                            <div class="card">
                                <div class="card-body p-3">
                                    <div class="row">
                                        <div class="col-8">
                                            <div class="numbers">
                                                <p class="text-sm mb-0 text-capitalize font-weight-bold">High Risk Devices</p>
                                                <h5 class="font-weight-bolder mb-0">
                                                    {{ $dashboardData['device_summary']['high_risk_devices'] }}
                                                </h5>
                                            </div>
                                        </div>
                                        <div class="col-4 text-end">
                                            <div class="icon icon-shape bg-gradient-warning shadow text-center border-radius-md">
                                                <i class="ni ni-alert-circle text-lg opacity-10" aria-hidden="true"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-xl-3 col-sm-6">
                            <div class="card">
                                <div class="card-body p-3">
                                    <div class="row">
                                        <div class="col-8">
                                            <div class="numbers">
                                                <p class="text-sm mb-0 text-capitalize font-weight-bold">Avg Trust Score</p>
                                                <h5 class="font-weight-bolder mb-0">
                                                    {{ number_format($dashboardData['device_summary']['avg_trust_score'], 1) }}%
                                                </h5>
                                            </div>
                                        </div>
                                        <div class="col-4 text-end">
                                            <div class="icon icon-shape bg-gradient-info shadow text-center border-radius-md">
                                                <i class="ni ni-chart-bar-32 text-lg opacity-10" aria-hidden="true"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Security Events Summary -->
                    <div class="row px-4 mb-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header pb-0">
                                    <h6>Recent Security Events</h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        @foreach($dashboardData['security_events']['by_severity'] as $severity => $count)
                                        <div class="col-md-2">
                                            <div class="text-center">
                                                <p class="text-sm mb-0">{{ $severity }}</p>
                                                <h5 class="mb-0 
                                                    @if($severity === 'CRITICAL') text-danger
                                                    @elseif($severity === 'HIGH') text-warning
                                                    @elseif($severity === 'MEDIUM') text-info
                                                    @else text-success @endif
                                                ">{{ $count }}</h5>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="row px-4 mb-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header pb-0">
                                    <h6>Quick Actions</h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-3">
                                            <a href="{{ route('admin.security.trusted-devices') }}" class="btn btn-outline-primary w-100 mb-2">
                                                <i class="ni ni-mobile-button me-2"></i>Manage Devices
                                            </a>
                                        </div>
                                        <div class="col-md-3">
                                            <a href="{{ route('admin.security.backup-methods') }}" class="btn btn-outline-success w-100 mb-2">
                                                <i class="ni ni-key-25 me-2"></i>Backup Methods
                                            </a>
                                        </div>
                                        <div class="col-md-3">
                                            <a href="{{ route('admin.security.events') }}" class="btn btn-outline-info w-100 mb-2">
                                                <i class="ni ni-notification-70 me-2"></i>Security Events
                                            </a>
                                        </div>
                                        <div class="col-md-3">
                                            <button type="button" class="btn btn-outline-warning w-100 mb-2" onclick="testSecurityAlert()">
                                                <i class="ni ni-send me-2"></i>Test Alert
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Backup Authentication Methods -->
                    @if($dashboardData['backup_methods']->isNotEmpty())
                    <div class="row px-4 mb-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header pb-0">
                                    <h6>Backup Authentication Methods</h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        @foreach($dashboardData['backup_methods'] as $method)
                                        <div class="col-md-6 mb-3">
                                            <div class="border rounded p-3">
                                                <h6 class="mb-1">{{ $method['summary'] }}</h6>
                                                <p class="text-sm mb-1">
                                                    Status: 
                                                    <span class="badge badge-sm {{ $method['is_available'] ? 'bg-gradient-success' : 'bg-gradient-warning' }}">
                                                        {{ $method['is_available'] ? 'Available' : 'Unavailable' }}
                                                    </span>
                                                </p>
                                                @if($method['last_used'])
                                                    <p class="text-xs text-muted mb-0">
                                                        Last used: {{ $method['last_used']->diffForHumans() }}
                                                    </p>
                                                @endif
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
</div>

<script>
function testSecurityAlert() {
    if (confirm('This will send a test security alert to your email. Continue?')) {
        fetch('{{ route("admin.security.test-alert") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Test alert sent successfully!');
            } else {
                alert('Failed to send test alert: ' + data.message);
            }
        })
        .catch(error => {
            alert('Error: ' + error.message);
        });
    }
}
</script>
@endsection
