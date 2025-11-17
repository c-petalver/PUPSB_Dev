@extends('layouts.app')
@section('content')
<div class="main-content-wrapper">
<div class="container-fluid px-3">
    
    <!-- Top Bar with Profile Card -->
    <div class="row mb-4">
        <div class="col-lg-4">
            <!-- Admin Profile Card -->
            <div class="glass-card profile-card p-3">
                <div class="profile-content d-flex align-items-center">
                    <div class="profile-avatar me-3">
                        <i class="bx bx-user-circle"></i>
                    </div>
                    <div class="profile-info flex-grow-1">
                        <div class="admin-name fw-bold">
                            @if(auth()->guard('admin')->check())
                                {{ auth()->guard('admin')->user()->first_name }} {{ auth()->guard('admin')->user()->last_name }}
                            @else
                                Guest User
                            @endif
                        </div>
                        <div class="admin-role text-muted small">
                            @if(auth()->guard('admin')->check())
                                {{ auth()->guard('admin')->user()->roles()->first()->role_type ?? 'Admin' }}
                            @else
                                No Role Assigned
                            @endif
                        </div>
                        <div class="admin-status small">
                            <span class="badge bg-success me-1">
                                <i class="bx bx-check-circle"></i> Online
                            </span>
                            <span class="badge {{ auth()->guard('admin')->check() && auth()->guard('admin')->user()->hasTwoFactorEnabled() ? 'bg-success' : 'bg-warning' }}">
                                <i class="bx {{ auth()->guard('admin')->check() && auth()->guard('admin')->user()->hasTwoFactorEnabled() ? 'bx-shield-check' : 'bx-shield-x' }}"></i>
                                2FA {{ auth()->guard('admin')->check() && auth()->guard('admin')->user()->hasTwoFactorEnabled() ? 'On' : 'Off' }}
                            </span>
                        </div>
                        <div class="last-login text-muted small">
                            <i class="bx bx-time"></i> Last login: {{ session('login_time', now())->diffForHumans() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-8">
            <!-- Quick Actions Panel -->
            <div class="glass-card quick-actions p-3 h-100">
                <h6 class="mb-3"><i class="bx bx-lightning"></i> Quick Actions</h6>
                <div class="row g-2">
                    <div class="col-6 col-md-4">
                        <a href="{{ route('admin.upload.form') }}" class="btn btn-primary btn-sm w-100">
                            <i class="bx bx-upload"></i> Upload Data
                        </a>
                    </div>
                    <div class="col-6 col-md-4">
                        <a href="{{ route('statistics.maintenance') }}" class="btn btn-success btn-sm w-100">
                            <i class="bx bx-cog"></i> File Management
                        </a>
                    </div>
                    <div class="col-12 col-md-4">
                        <a href="{{ route('admin.feedback.index') }}" class="btn btn-info btn-sm w-100">
                            <i class="bx bx-message-dots"></i> Feedback
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards Row -->
    <div class="row mb-4">
        <!-- Total Enrollment Card -->
        <div class="col-lg-4 col-md-6 mb-3">
            <div class="glass-card kpi-card enrollment-card">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="kpi-icon">
                                <i class="bx bx-user-plus"></i>
                            </div>
                            <h6 class="card-title mt-2">Total Enrollment</h6>
                            <h3 class="kpi-value" id="totalEnrollment">Loading...</h3>
                            <small class="text-muted" id="enrollmentPeriod">Latest academic year</small>
                        </div>
                        <div class="kpi-trend">
                            <i class="bx bx-trending-up text-success"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Graduation Card -->
        <div class="col-lg-4 col-md-6 mb-3">
            <div class="glass-card kpi-card graduation-card">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="kpi-icon">
                                <i class="bx bx-graduation"></i>
                            </div>
                            <h6 class="card-title mt-2">Total Graduates</h6>
                            <h3 class="kpi-value" id="totalGraduates">Loading...</h3>
                            <small class="text-muted" id="graduatesPeriod">Latest academic year</small>
                        </div>
                        <div class="kpi-trend">
                            <i class="bx bx-trending-up text-success"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Gender Distribution Card -->
        <div class="col-lg-4 col-md-6 mb-3">
            <div class="glass-card kpi-card gender-card">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="kpi-icon">
                                <i class="bx bx-group"></i>
                            </div>
                            <h6 class="card-title mt-2">Gender Distribution</h6>
                            <div class="d-flex align-items-center">
                                <div class="me-3">
                                    <div class="small text-muted">Male</div>
                                    <span class="kpi-value-small" id="maleCount">-</span>
                                </div>
                                <div>
                                    <div class="small text-muted">Female</div>
                                    <span class="kpi-value-small" id="femaleCount">-</span>
                                </div>
                            </div>
                            <small class="text-muted" id="genderPeriod">Latest academic year</small>
                        </div>
                        <div class="kpi-trend">
                            <i class="bx bx-trending-up text-success"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Row -->
    <div class="row">
        <!-- Recent Activity Section -->
        <div class="col-lg-8 mb-4">
            <div class="glass-card activity-card">
                <div class="card-header">
                    <h5><i class="bx bx-history"></i> Recent Uploads</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0" id="uploadsTable">
                            <thead class="table-light">
                                <tr>
                                    <th>File Name</th>
                                    <th>Type</th>
                                    <th>Uploader</th>
                                    <th>Upload Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody id="uploadsTableBody">
                                <tr>
                                    <td colspan="5" class="text-center py-4">
                                        <div class="spinner-border spinner-border-sm text-primary" role="status">
                                            <span class="visually-hidden">Loading...</span>
                                        </div>
                                        <div class="mt-2">Loading recent uploads...</div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Alerts & Right Panel -->
        <div class="col-lg-4 mb-4">
            <!-- Latest Feedback Section -->
            <div class="glass-card alerts-card mb-4">
                <div class="card-header">
                    <h6><i class="bx bx-message-dots"></i> Latest Feedback</h6>
                </div>
                <div class="card-body p-0">
                    <div id="alertsList">
                        <!-- Alerts will be populated here -->
                        <div class="alert-item p-3 border-bottom" id="loadingAlerts">
                            <div class="d-flex align-items-center">
                                <div class="spinner-border spinner-border-sm text-primary me-3" role="status"></div>
                                <span class="text-muted">Loading alerts...</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


        </div>
    </div>

    <!-- Dashboard Styles -->
    <style>
        /* Force full width on mobile - highest priority */
        @media (max-width: 900px) {
            html, body {
                width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
                overflow-x: hidden !important;
            }
            
            /* Override ALL sidebar-related margins with higher specificity */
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
                transform: none !important;
            }
            
            /* Hide sidebar completely on mobile */
            .sidebar {
                display: none !important;
            }
        }
        
        body {
            background: linear-gradient(135deg, #ffffff 0%, #ffeded 50%, #ffb3b3 100%);
            min-height: 100vh;
        }
        
        /* Dark mode override for admin dashboard */
        [data-theme="dark"] body {
            background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 50%, #404040 100%) !important;
        }
        
        [data-theme="dark"] .main-content-wrapper {
            background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 50%, #404040 100%) !important;
        }
        
        /* Force dark mode background on content area */
        [data-theme="dark"] .content {
            background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 50%, #404040 100%) !important;
        }
        
        [data-theme="dark"] .container-fluid {
            background: transparent !important;
        }
        
        .main-content-wrapper {
            width: 100%;
            min-height: 100vh;
            background: linear-gradient(135deg, #ffffff 0%, #ffeded 50%, #ffb3b3 100%);
            padding: 20px 0;
        }
        
        /* Dark mode override for main wrapper */
        [data-theme="dark"] .main-content-wrapper {
            background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 50%, #404040 100%) !important;
        }

        /* Glass Card Base Styles */
        .glass-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-radius: 12px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: all 0.3s ease;
        }

        [data-theme="dark"] .glass-card {
            background: rgba(45, 45, 45, 0.9) !important;
            border: 1px solid rgba(255, 255, 255, 0.1) !important;
            color: #ffffff !important;
        }

        .glass-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
        }

        /* Profile Card Styles */
        .profile-card {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.95), rgba(99, 102, 241, 0.05));
            border-left: 4px solid #6366f1;
        }

        [data-theme="dark"] .profile-card {
            background: linear-gradient(135deg, rgba(45, 45, 45, 0.95), rgba(99, 102, 241, 0.1)) !important;
            border-left: 4px solid #818cf8 !important;
        }

        .profile-avatar i {
            font-size: 3rem;
            color: #6366f1;
            opacity: 0.8;
        }

        [data-theme="dark"] .profile-avatar i {
            color: #818cf8 !important;
        }

        .admin-name {
            font-size: 1.1rem;
            color: #1f2937;
        }

        [data-theme="dark"] .admin-name {
            color: #ffffff !important;
        }

        .admin-role {
            font-size: 0.9rem;
            color: #6b7280;
        }

        [data-theme="dark"] .admin-role {
            color: #d1d5db !important;
        }

        /* Quick Actions Styles */
        .quick-actions {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.95), rgba(16, 185, 129, 0.05));
            border-left: 4px solid #10b981;
        }

        [data-theme="dark"] .quick-actions {
            background: linear-gradient(135deg, rgba(45, 45, 45, 0.95), rgba(16, 185, 129, 0.1)) !important;
            border-left: 4px solid #34d399 !important;
        }

        .quick-actions h6 {
            color: #065f46;
            font-weight: 600;
        }

        [data-theme="dark"] .quick-actions h6 {
            color: #6ee7b7 !important;
        }

        /* KPI Card Styles */
        .kpi-card {
            position: relative;
            overflow: hidden;
        }

        .kpi-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #6366f1, #8b5cf6);
        }

        .enrollment-card::before { background: linear-gradient(90deg, #3b82f6, #1d4ed8); }
        .graduation-card::before { background: linear-gradient(90deg, #10b981, #059669); }
        .gender-card::before { background: linear-gradient(90deg, #f59e0b, #d97706); }

        .kpi-icon {
            width: 50px;
            height: 50px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }

        .enrollment-card .kpi-icon {
            background: rgba(59, 130, 246, 0.1);
            color: #3b82f6;
        }

        .graduation-card .kpi-icon {
            background: rgba(16, 185, 129, 0.1);
            color: #10b981;
        }

        .gender-card .kpi-icon {
            background: rgba(245, 158, 11, 0.1);
            color: #f59e0b;
        }

        [data-theme="dark"] .enrollment-card .kpi-icon {
            background: rgba(59, 130, 246, 0.2);
            color: #60a5fa;
        }

        [data-theme="dark"] .graduation-card .kpi-icon {
            background: rgba(16, 185, 129, 0.2);
            color: #34d399;
        }

        [data-theme="dark"] .gender-card .kpi-icon {
            background: rgba(245, 158, 11, 0.2);
            color: #fbbf24;
        }

        .kpi-value-small {
            font-size: 1.2rem;
            font-weight: 600;
            color: #1f2937;
        }

        [data-theme="dark"] .kpi-value-small {
            color: #ffffff !important;
        }

        .kpi-value {
            font-size: 1.8rem;
            font-weight: 700;
            margin: 8px 0 4px 0;
            color: #1f2937;
        }

        [data-theme="dark"] .kpi-value {
            color: #ffffff !important;
        }

        .kpi-trend {
            font-size: 1.2rem;
        }

        /* Activity Card Styles */
        .activity-card {
            background: rgba(255, 255, 255, 0.95);
        }

        [data-theme="dark"] .activity-card {
            background: rgba(45, 45, 45, 0.95) !important;
        }

        .activity-card .card-header {
            background: rgba(248, 250, 252, 0.8);
            border-bottom: 1px solid rgba(0, 0, 0, 0.1);
            padding: 1rem 1.25rem;
        }

        [data-theme="dark"] .activity-card .card-header {
            background: rgba(55, 65, 81, 0.8) !important;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1) !important;
            color: #ffffff !important;
        }

        .activity-controls {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        /* Alerts Card Styles */
        .alerts-card {
            background: rgba(255, 255, 255, 0.95);
        }

        [data-theme="dark"] .alerts-card {
            background: rgba(45, 45, 45, 0.95) !important;
        }

        .alerts-card .card-header {
            background: rgba(254, 242, 242, 0.8);
            border-bottom: 1px solid rgba(239, 68, 68, 0.2);
            color: #dc2626;
        }

        [data-theme="dark"] .alerts-card .card-header {
            background: rgba(87, 83, 78, 0.8) !important;
            border-bottom: 1px solid rgba(239, 68, 68, 0.3) !important;
            color: #f87171 !important;
        }

        .alert-item {
            transition: all 0.2s ease;
        }

        .alert-item:hover {
            background: rgba(0, 0, 0, 0.02);
        }

        [data-theme="dark"] .alert-item:hover {
            background: rgba(255, 255, 255, 0.05) !important;
        }

        .alert-critical {
            border-left: 4px solid #dc2626;
        }

        .alert-warning {
            border-left: 4px solid #f59e0b;
        }

        .alert-info {
            border-left: 4px solid #3b82f6;
        }

        /* Quality Card Styles */
        .quality-card {
            background: rgba(255, 255, 255, 0.95);
        }

        [data-theme="dark"] .quality-card {
            background: rgba(45, 45, 45, 0.95) !important;
        }

        .quality-card .card-header {
            background: rgba(236, 253, 245, 0.8);
            border-bottom: 1px solid rgba(16, 185, 129, 0.2);
            color: #059669;
        }

        [data-theme="dark"] .quality-card .card-header {
            background: rgba(6, 95, 70, 0.2) !important;
            border-bottom: 1px solid rgba(16, 185, 129, 0.3) !important;
            color: #34d399 !important;
        }

        .quality-metric {
            margin-bottom: 1rem;
        }

        /* Table Styles */
        .table {
            color: #374151;
        }

        [data-theme="dark"] .table {
            color: #d1d5db !important;
        }

        [data-theme="dark"] .table-light {
            background-color: rgba(75, 85, 99, 0.3) !important;
            border-color: rgba(156, 163, 175, 0.2) !important;
            color: #ffffff !important;
        }

        .status-badge-published {
            background-color: #10b981 !important;
        }

        .status-badge-pending {
            background-color: #f59e0b !important;
        }

        .status-badge-failed {
            background-color: #ef4444 !important;
        }

        .status-badge-draft {
            background-color: #6b7280 !important;
        }
        
        /* Mobile responsive fixes */
        @media (max-width: 900px) {
            .container-fluid {
                margin-left: 0 !important;
                margin-right: 0 !important;
                padding-left: 10px !important;
                padding-right: 10px !important;
                padding-bottom: 90px; /* Account for mobile bottom nav */
                width: 100% !important;
                max-width: none !important;
            }
            
            .profile-card, .quick-actions {
                margin-bottom: 15px !important;
            }
            
            .activity-controls {
                flex-direction: column;
                gap: 10px;
            }
            
            .activity-controls .btn-group {
                width: 100%;
            }
            
            .activity-controls .input-group {
                width: 100% !important;
            }
            
            .kpi-value {
                font-size: 1.5rem;
            }
            
            .profile-avatar i {
                font-size: 2rem;
            }
        }
        
        @media (max-width: 768px) {
            .container-fluid {
                padding-left: 8px;
                padding-right: 8px;
            }
            
            .profile-content {
                flex-direction: column;
                text-align: center;
            }
            
            .profile-avatar {
                margin-bottom: 10px !important;
            }
            
            .kpi-card .card-body {
                padding: 1rem !important;
            }
            
            .kpi-icon {
                width: 40px;
                height: 40px;
                font-size: 1.2rem;
            }
            
            .kpi-value {
                font-size: 1.3rem;
            }
            
            .activity-card .card-header {
                padding: 0.75rem 1rem;
            }
            
            .table {
                font-size: 0.85rem;
            }
        }
        
        @media (max-width: 480px) {
            .quick-actions .btn {
                font-size: 0.8rem;
                padding: 0.375rem 0.5rem;
            }
            
            .quick-actions h6 {
                font-size: 0.9rem;
            }
            
            .kpi-card .card-title {
                font-size: 0.8rem;
            }
            
            .kpi-value {
                font-size: 1.1rem;
            }
            
            .profile-info {
                text-align: center;
            }
            
            .admin-name {
                font-size: 1rem;
            }
        }
        
        /* Override body margin on mobile to prevent left spacing */
        @media (max-width: 900px) {
            body {
                margin-left: 0 !important;
                padding-bottom: 90px !important; /* Extra space for mobile nav */
            }
            
            /* Force content to take full width on mobile */
            .app {
                margin-left: 0 !important;
                width: 100% !important;
                padding-bottom: 90px !important;
            }
            
            .content {
                margin-left: 0 !important;
                width: 100% !important;
                position: relative !important;
                left: 0 !important;
                padding-bottom: 90px !important;
            }
            
            .main-content-wrapper {
                margin-left: 0 !important;
                width: 100% !important;
                position: relative;
                left: 0;
                padding-bottom: 90px !important;
            }
        }

        
        /* FINAL MOBILE OVERRIDE - Highest Priority */
        @media screen and (max-width: 900px) {
            body[style*="margin-left"],
            body {
                margin-left: 0px !important;
                width: 100vw !important;
            }
            
            .app[style*="margin-left"],
            .app {
                margin-left: 0px !important;
                width: 100% !important;
            }
            
            .content[style*="margin-left"],
            .content {
                margin-left: 0px !important;
                width: 100% !important;
            }
        }
    </style>

    <!-- Include Bootstrap CSS if not already included in your layout -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css">

    <!-- Include Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
    document.addEventListener('DOMContentLoaded', () => {
        // Load dashboard data
        loadStatistics();
        loadRecentUploads();
        loadLatestFeedback();
        
        // Set up event listeners
        setupEventListeners();
        
        // Auto-refresh data every 60 seconds
        setInterval(() => {
            loadStatistics();
            loadRecentUploads();
            loadLatestFeedback();
        }, 60000);
    });

    function loadStatistics() {
        // Use the original dashboard statistics API
        fetch("{{ url('/api/dashboard-statistics') }}")
            .then(response => response.json())
            .then(data => {
                // Update enrollment statistics
                document.getElementById('totalEnrollment').textContent = data.totalEnrollment.toLocaleString();
                document.getElementById('enrollmentPeriod').textContent = 
                    `Last updated: ${new Date(data.lastEnrollmentUpdate).toLocaleDateString()}`;

                // Update graduate statistics
                document.getElementById('totalGraduates').textContent = data.totalGraduates.toLocaleString();
                document.getElementById('graduatesPeriod').textContent = 
                    `Last updated: ${new Date(data.lastGraduateUpdate).toLocaleDateString()}`;

                // Update gender distribution
                document.getElementById('maleCount').textContent = data.totalMale ? data.totalMale.toLocaleString() : '0';
                document.getElementById('femaleCount').textContent = data.totalFemale ? data.totalFemale.toLocaleString() : '0';
                document.getElementById('genderPeriod').textContent = 
                    `Last updated: ${new Date(data.lastGenderUpdate || data.lastEnrollmentUpdate).toLocaleDateString()}`;
            })
            .catch(error => {
                console.error("Dashboard statistics error:", error);
                document.getElementById('totalEnrollment').textContent = 'Error loading data';
                document.getElementById('totalGraduates').textContent = 'Error loading data';
                document.getElementById('maleCount').textContent = 'Error';
                document.getElementById('femaleCount').textContent = 'Error';
            });
    }

    function loadRecentUploads() {
        fetch("{{ url('/api/recent-uploads') }}")
            .then(response => response.json())
            .then(data => {
                const tbody = document.getElementById('uploadsTableBody');
                
                if (!data || data.length === 0) {
                    tbody.innerHTML = `
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">
                                <i class="bx bx-folder-open" style="font-size: 2rem; opacity: 0.5;"></i>
                                <div class="mt-2">No recent uploads found</div>
                            </td>
                        </tr>
                    `;
                    return;
                }
                
                tbody.innerHTML = data.map(upload => `
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                <i class="bx bx-file-blank me-2 text-primary"></i>
                                <div>
                                    <div class="fw-medium">${upload.file_name || 'Unknown File'}</div>
                                    <small class="text-muted">${formatFileSize(upload.file_size_kb || 0)}</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-info">${upload.data_type || 'General'}</span>
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                <i class="bx bx-user-circle me-1"></i>
                                <span>${upload.uploader_name || 'System'}</span>
                            </div>
                        </td>
                        <td>
                            <div>${formatDate(upload.upload_date)}</div>
                            <small class="text-muted">${formatTime(upload.upload_date)}</small>
                        </td>
                        <td>
                            <span class="badge status-badge-${upload.status ? upload.status.toLowerCase() : 'unknown'}">${upload.status || 'Unknown'}</span>
                        </td>
                    </tr>
                `).join('');
            })
            .catch(error => {
                console.error("Recent uploads error:", error);
                document.getElementById('uploadsTableBody').innerHTML = `
                    <tr>
                        <td colspan="5" class="text-center py-4 text-danger">
                            <i class="bx bx-error" style="font-size: 2rem;"></i>
                            <div class="mt-2">Failed to load uploads</div>
                        </td>
                    </tr>
                `;
            });
    }

    function loadLatestFeedback() {
        fetch("{{ url('/api/latest-feedback') }}")
            .then(response => response.json())
            .then(data => {
                const alertsList = document.getElementById('alertsList');
                
                if (data.length === 0) {
                    alertsList.innerHTML = `
                        <div class="alert-item p-3 text-center">
                            <div class="text-info">
                                <i class="bx bx-message-dots" style="font-size: 2rem;"></i>
                                <div class="mt-2">No recent feedback</div>
                                <small class="text-muted">No feedback received recently</small>
                            </div>
                        </div>
                    `;
                    return;
                }
                
                alertsList.innerHTML = data.map(feedback => `
                    <div class="alert-item p-3 border-bottom">
                        <div class="d-flex align-items-start">
                            <div class="me-2">
                                <i class="bx bx-message text-primary"></i>
                            </div>
                            <div class="flex-grow-1">
                                <div class="fw-medium">${feedback.subject}</div>
                                <small class="text-muted">From: ${feedback.name}</small>
                                <div class="mt-1">
                                    <small class="text-muted">${formatRelativeTime(feedback.created_at)}</small>
                                    <a href="{{ route('admin.feedback.show', '') }}/${feedback.id}" class="btn btn-sm btn-outline-primary ms-2">
                                        View Details
                                    </a>
                                </div>
                            </div>
                            <div class="ms-2">
                                <span class="badge ${getFeedbackStatusBadge(feedback.status)}">${feedback.status}</span>
                            </div>
                        </div>
                    </div>
                `).join('');
            })
            .catch(error => {
                console.error("Feedback error:", error);
                document.getElementById('alertsList').innerHTML = `
                    <div class="alert-item p-3 text-center text-danger">
                        <i class="bx bx-error"></i>
                        <div>Failed to load feedback</div>
                    </div>
                `;
            });
    }

    function getFeedbackStatusBadge(status) {
        const badges = {
            'pending': 'bg-warning',
            'reviewed': 'bg-info', 
            'resolved': 'bg-success',
            'archived': 'bg-secondary'
        };
        return badges[status] || 'bg-primary';
    }

    function setupEventListeners() {
        // No event listeners needed for recent uploads section
    }



    // Upload display functions removed - now just displays recent uploads without actions

    // Utility functions
    function formatFileSize(kb) {
        if (kb < 1024) return `${kb} KB`;
        return `${(kb / 1024).toFixed(1)} MB`;
    }

    function formatDate(dateString) {
        return new Date(dateString).toLocaleDateString();
    }

    function formatTime(dateString) {
        return new Date(dateString).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
    }

    function formatRelativeTime(dateString) {
        const date = new Date(dateString);
        const now = new Date();
        const diffMs = now - date;
        const diffMins = Math.floor(diffMs / 60000);
        const diffHours = Math.floor(diffMs / 3600000);
        const diffDays = Math.floor(diffMs / 86400000);
        
        if (diffMins < 60) return `${diffMins}m ago`;
        if (diffHours < 24) return `${diffHours}h ago`;
        return `${diffDays}d ago`;
    }



    function showNotification(message, type = 'info') {
        const alertClass = type === 'error' ? 'danger' : type;
        const notification = document.createElement('div');
        notification.className = `alert alert-${alertClass} alert-dismissible fade show position-fixed`;
        notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
        notification.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        
        document.body.appendChild(notification);
        
        setTimeout(() => {
            if (notification.parentNode) {
                notification.remove();
            }
        }, 5000);
    }

    function showError(message) {
        showNotification(message, 'error');
    }
    </script>
</div>
</div>
@endsection
