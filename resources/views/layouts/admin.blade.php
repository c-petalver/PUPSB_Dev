@extends('layouts.app')
@section('content')
<div class="main-content-wrapper">
<div class="container">
    <!-- Welcome Message -->
    <div class="welcome-section mb-4">
        <div class="glass-card p-4">
            <h2 class="welcome-title">
                Welcome to Open Statistical Bulletin Dashboard,
                <span class="admin-info">
                    @if(auth()->guard('admin')->check())
                        {{ auth()->guard('admin')->user()->roles()->first()->role_type ?? 'Admin' }}
                        {{ auth()->guard('admin')->user()->first_name }}
                    @else
                        Guest
                    @endif
                </span>
            </h2>
        </div>
    </div>

    <!-- Statistics Cards Row -->
    <div class="row">
        <!-- Total Enrollment Card -->
        <div class="col-md-6 mb-4">
            <div class="glass-card stat-card">
                <div class="card-content">
                    <i class="bx bx-user-plus stat-icon"></i>
                    <div class="stat-info">
                        <h3>Total Enrollment</h3>
                        <div class="stat-value" id="totalEnrollment">Loading...</div>
                        <small class="stat-period" id="enrollmentPeriod"></small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Graduates Card -->
        <div class="col-md-6 mb-4">
            <div class="glass-card stat-card">
                <div class="card-content">
                    <i class="bx bx-graduation stat-icon"></i>
                    <div class="stat-info">
                        <h3>Total Graduates</h3>
                        <div class="stat-value" id="totalGraduates">Loading...</div>
                        <small class="stat-period" id="graduatesPeriod"></small>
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
        
        [data-theme="dark"] .container {
            background: transparent !important;
        }
        
        .main-content-wrapper {
            width: 100%;
            min-height: 100vh;
            background: linear-gradient(135deg, #ffffff 0%, #ffeded 50%, #ffb3b3 100%);
        }
        
        /* Dark mode override for main wrapper */
        [data-theme="dark"] .main-content-wrapper {
            background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 50%, #404040 100%) !important;
        }
        
        .container {
            padding-top: 20px;
            padding-bottom: 40px;
            max-width: 100%;
            margin: 0 auto;
            background: transparent;
        }
        
        /* Mobile responsive fixes */
        @media (max-width: 900px) {
            .container {
                margin-left: 0 !important;
                margin-right: 0 !important;
                padding-left: 15px !important;
                padding-right: 15px !important;
                padding-bottom: 90px; /* Account for mobile bottom nav */
                width: 100% !important;
                max-width: none !important;
            }
            
            .welcome-section {
                margin-top: 10px;
                margin-left: 0 !important;
                margin-right: 0 !important;
            }
            
            .row {
                margin-left: 0 !important;
                margin-right: 0 !important;
            }
            
            .col-md-6 {
                padding-left: 7.5px !important;
                padding-right: 7.5px !important;
            }
            
            .welcome-title {
                font-size: 1.5rem;
            }
            
            .admin-info {
                font-size: 1rem;
            }
        }
        
        @media (max-width: 768px) {
            .container {
                padding-left: 10px;
                padding-right: 10px;
            }
            
            .welcome-title {
                font-size: 1.3rem;
            }
            
            .admin-info {
                font-size: 0.9rem;
            }
            
            .stat-card {
                padding: 20px;
            }
            
            .card-content {
                gap: 15px;
            }
            
            .stat-icon {
                font-size: 2.5rem;
                padding: 15px;
            }
            
            .stat-info h3 {
                font-size: 1.2rem;
                margin-bottom: 10px;
            }
            
            .stat-value {
                font-size: 2rem;
            }
        }
        
        @media (max-width: 480px) {
            .welcome-title {
                font-size: 1.1rem;
            }
            
            .admin-info {
                font-size: 0.8rem;
            }
            
            .stat-card {
                padding: 15px;
            }
            
            .card-content {
                flex-direction: column;
                text-align: center;
                gap: 10px;
            }
            
            .stat-icon {
                font-size: 2rem;
                padding: 10px;
                align-self: center;
            }
            
            .stat-info h3 {
                font-size: 1rem;
                margin-bottom: 8px;
            }
            
            .stat-value {
                font-size: 1.5rem;
            }
            
            .stat-period {
                font-size: 0.9rem;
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
        
        .welcome-section {
            margin-top: 20px;
        }
        .welcome-title {
            color: #1a1a1a;
            font-size: 2rem;
            font-weight: 600;
            margin: 0;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.1);
        }
        
        /* Dark mode override for welcome title */
        [data-theme="dark"] .welcome-title {
            color: #ffffff !important;
            text-shadow: 2px 2px 4px rgba(255, 255, 255, 0.1) !important;
        }
        
        .admin-info {
            color: #800000;
            font-weight: 600;
            display: block;
            margin-top: 5px;
            font-size: 1.2rem;
        }
        
        /* Dark mode override for admin info */
        [data-theme="dark"] .admin-info {
            color: #ffc107 !important; /* Keep accent color visible in dark mode */
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.5);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        /* Dark mode override for glass cards */
        [data-theme="dark"] .glass-card {
            background: rgba(45, 45, 45, 0.9) !important;
            border: 1px solid #404040 !important;
            color: #ffffff !important;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3) !important;
        }

        /* Enrollment Card Specific Styles */
        .glass-card.stat-card:nth-child(1) {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.9), rgba(0, 123, 255, 0.1));
            border-color: rgba(0, 123, 255, 0.3);
        }
        
        /* Dark mode override for enrollment card */
        [data-theme="dark"] .glass-card.stat-card:nth-child(1) {
            background: linear-gradient(135deg, rgba(45, 45, 45, 0.9), rgba(0, 123, 255, 0.2)) !important;
            border-color: rgba(0, 123, 255, 0.4) !important;
        }
        
        .glass-card.stat-card:nth-child(1) .stat-icon {
            color: #0056b3;
            background: rgba(0, 123, 255, 0.15);
        }
        
        /* Dark mode override for enrollment card icon */
        [data-theme="dark"] .glass-card.stat-card:nth-child(1) .stat-icon {
            color: #66b3ff !important;
            background: rgba(0, 123, 255, 0.25) !important;
        }
        
        .glass-card.stat-card:nth-child(1) .stat-value {
            color: #0056b3;
        }
        
        /* Dark mode override for enrollment card value */
        [data-theme="dark"] .glass-card.stat-card:nth-child(1) .stat-value {
            color: #66b3ff !important;
        }
        
        .glass-card.stat-card:nth-child(1):hover {
            box-shadow: 0 12px 40px rgba(0, 123, 255, 0.2);
        }

        /* Graduation Card Specific Styles */
        .glass-card.stat-card:nth-child(2) {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.9), rgba(255, 193, 7, 0.1));
            border-color: rgba(255, 193, 7, 0.3);
        }
        
        /* Dark mode override for graduation card */
        [data-theme="dark"] .glass-card.stat-card:nth-child(2) {
            background: linear-gradient(135deg, rgba(45, 45, 45, 0.9), rgba(255, 193, 7, 0.2)) !important;
            border-color: rgba(255, 193, 7, 0.4) !important;
        }
        
        .glass-card.stat-card:nth-child(2) .stat-icon {
            color: #d39e00;
            background: rgba(255, 193, 7, 0.15);
        }
        
        /* Dark mode override for graduation card icon */
        [data-theme="dark"] .glass-card.stat-card:nth-child(2) .stat-icon {
            color: #ffc107 !important;
            background: rgba(255, 193, 7, 0.25) !important;
        }
        
        .glass-card.stat-card:nth-child(2) .stat-value {
            color: #d39e00;
        }
        
        /* Dark mode override for graduation card value */
        [data-theme="dark"] .glass-card.stat-card:nth-child(2) .stat-value {
            color: #ffc107 !important;
        }
        
        .glass-card.stat-card:nth-child(2):hover {
            box-shadow: 0 12px 40px rgba(255, 193, 7, 0.2);
        }

        .glass-card:hover {
            transform: translateY(-5px);
        }
        .stat-card {
            padding: 30px;
            height: 100%;
        }
        .card-content {
            display: flex;
            align-items: center;
            gap: 25px;
            position: relative;
            z-index: 1;
        }
        .stat-icon {
            font-size: 3.5rem;
            padding: 20px;
            border-radius: 15px;
            transition: all 0.3s ease;
        }
        .glass-card:hover .stat-icon {
            transform: scale(1.1) rotate(5deg);
        }
        .stat-info {
            flex-grow: 1;
        }
        .stat-info h3 {
            color: #2c2c2c;
            font-size: 1.4rem;
            margin-bottom: 15px;
            font-weight: 600;
        }
        
        /* Dark mode override for stat info */
        [data-theme="dark"] .stat-info h3 {
            color: #ffffff !important;
        }
        
        [data-theme="dark"] .stat-value {
            color: #ffffff !important;
        }
        
        [data-theme="dark"] .stat-period {
            color: #adb5bd !important;
        }
        .stat-value {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 8px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.1);
        }
        .stat-period {
            color: #555;
            font-size: 1rem;
            opacity: 0.9;
            font-weight: 500;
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
        // Fetch total statistics from the database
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
            })
            .catch(error => {
                console.error("Dashboard statistics error:", error);
                document.getElementById('totalEnrollment').textContent = 'Error loading data';
                document.getElementById('totalGraduates').textContent = 'Error loading data';
            });

    });
    </script>
</div>
</div>
@endsection
