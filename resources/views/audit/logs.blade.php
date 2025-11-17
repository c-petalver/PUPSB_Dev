@extends('layouts.app')

@section('content')
<!-- FontAwesome for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<style>
    /* Fix pagination styling */
    .pagination-wrapper .pagination {
        margin: 0;
        justify-content: center;
        display: flex;
        flex-wrap: wrap;
    }
    
    .pagination-wrapper .page-item {
        margin: 0 1px;
    }
    
    .pagination-wrapper .page-link {
        color: #6c757d;
        background-color: #fff;
        border: 1px solid #dee2e6;
        padding: 0.375rem 0.75rem;
        border-radius: 0.25rem;
        text-decoration: none;
        font-size: 0.875rem;
        min-width: 40px;
        height: 38px;
        text-align: center;
        display: flex;
        align-items: center;
        justify-content: center;
        line-height: 1;
    }
    
    /* Fix for previous/next arrows - make them smaller */
    .pagination-wrapper .page-link[rel="prev"],
    .pagination-wrapper .page-link[rel="next"] {
        padding: 0.375rem 0.5rem;
        min-width: 38px;
        font-size: 1rem;
    }
    
    /* Hide the default "Previous" and "Next" text */
    .pagination-wrapper .page-link[rel="prev"] span,
    .pagination-wrapper .page-link[rel="next"] span {
        font-size: 0;
    }
    
    .pagination-wrapper .page-link[rel="prev"]::after {
        content: "‹";
        font-size: 1.2rem;
        font-weight: bold;
    }
    
    .pagination-wrapper .page-link[rel="next"]::after {
        content: "›";
        font-size: 1.2rem;
        font-weight: bold;
    }
    
    .pagination-wrapper .page-link:hover {
        color: #495057;
        background-color: #e9ecef;
        border-color: #dee2e6;
    }
    
    .pagination-wrapper .page-item.active .page-link {
        background-color: #007bff;
        border-color: #007bff;
        color: #fff;
    }
    
    .pagination-wrapper .page-item.disabled .page-link {
        color: #6c757d;
        background-color: #fff;
        border-color: #dee2e6;
        cursor: not-allowed;
        opacity: 0.5;
    }
    
    /* Dropdown checkbox styling */
    .dropdown-checkbox-container {
        position: relative;
        margin-bottom: 1rem; /* Space below each dropdown container */
    }
    
    /* Table body transition for smooth loading */
    #auditTableBody {
        transition: opacity 0.3s ease;
    }
    
    /* Sortable header styling */
    .sortable-header {
        user-select: none;
        transition: all 0.3s ease;
        position: relative;
        cursor: pointer;
        background: #343a40 !important; /* Keep dark background */
        color: white !important;
        border-radius: 0;
        padding: 12px 16px;
        margin: 0;
        box-shadow: none;
        border: 1px solid #454d55;
    }
    
    .sortable-header:hover {
        background: #495057 !important; /* Slightly lighter on hover */
        transform: none;
        box-shadow: inset 0 0 10px rgba(255, 255, 255, 0.1);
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
    
    /* Active sort column styling - keep same black background */
    .sortable-header.active {
        background: #343a40 !important; /* Same as normal state */
        color: white !important;
        box-shadow: none; /* Remove any special effects */
        border: 1px solid #454d55; /* Same border as normal */
    }
    
    .sortable-header.active:hover {
        background: #495057 !important; /* Same hover effect as normal */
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
    
    /* Remove old icon styling */
    .sortable-header i {
        display: none;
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
    
    /* Clean positioning */
    .d-flex.justify-content-end {
        position: relative;
        z-index: 10;
    }
    
    .dropdown-checkbox-menu {
        position: absolute !important;
        z-index: 1050 !important; /* Standard Bootstrap dropdown z-index */
        background: #fff;
        border: 1px solid #dee2e6;
        border-radius: 0.375rem;
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
        max-height: 300px;
        overflow-y: auto;
        overflow-x: hidden;
        min-width: 250px;
        max-width: 400px;
        padding: 0.5rem 0;
        top: 100% !important;
        left: 0 !important;
        right: auto !important;
        margin-top: 2px;
        display: none !important; /* Hidden by default */
    }
    
    /* Simple show/hide logic - only show when explicitly shown */
    .dropdown-checkbox-menu.show {
        display: block !important;
    }
    
    /* Ensure ALL parent containers don't clip the dropdown */
    .card-body,
    .row,
    .col-md-3,
    .container-fluid,
    .card,
    .card-shadow-sm,
    body,
    html {
        overflow: visible !important;
    }
    
    /* Ensure the filter row allows dropdowns to overflow */
    .row.mb-3 {
        position: relative;
        z-index: 100;
        overflow: visible !important;
        margin-bottom: 1.5rem !important; /* Reduced spacing */
    }
    
    /* Add space between filter columns */
    .row.mb-3 .col-md-3,
    .row.mb-3 .col-md-2 {
        margin-bottom: 1rem; /* Reduced space between filter rows on mobile */
    }
    
    /* Make sure the table doesn't interfere with dropdowns */
    .table-responsive {
        position: relative;
        z-index: 1;
        overflow-x: auto;
        overflow-y: visible !important;
    }
    
    .dropdown-checkbox-menu .dropdown-item {
        padding: 0;
        margin: 0;
        border: none;
        background: none;
        cursor: pointer;
        display: block;
        width: 100%;
        min-height: 40px;
    }
    
    .dropdown-checkbox-menu .dropdown-item:hover {
        background-color: #f8f9fa;
    }
    
    .dropdown-checkbox-menu .form-check {
        margin-bottom: 0;
        width: 100%;
        display: flex;
        align-items: center;
        padding-left: 1.25rem;
        position: relative;
    }
    
    .dropdown-checkbox-menu .form-check-input {
        position: absolute;
        left: 0;
        top: 50%;
        transform: translateY(-50%);
        margin: 0;
        width: 16px;
        height: 16px;
        flex-shrink: 0;
    }
    
    .dropdown-checkbox-menu .form-check-label {
        cursor: pointer;
        font-size: 0.875rem;
        margin-bottom: 0;
        margin-left: 1.5rem;
        line-height: 1.4;
        word-wrap: break-word;
        overflow: hidden;
        text-overflow: ellipsis;
        width: 100%;
    }
    
    .dropdown-divider {
        height: 0;
        margin: 0.5rem 1rem;
        overflow: hidden;
        border-top: 1px solid #dee2e6;
    }
    
    .form-check-input:checked {
        background-color: #007bff;
        border-color: #007bff;
    }
    
    /* Ensure checkboxes are always visible */
    .dropdown-checkbox-menu input[type="checkbox"] {
        display: block !important;
        visibility: visible !important;
        opacity: 1 !important;
        position: absolute !important;
        left: 0.75rem !important;
        top: 50% !important;
        transform: translateY(-50%) !important;
        width: 16px !important;
        height: 16px !important;
        margin: 0 !important;
        z-index: 1 !important;
    }
    
    .dropdown-checkbox-menu label {
        display: block !important;
        padding: 0.75rem 1rem 0.75rem 2.5rem !important;
        margin: 0 !important;
        cursor: pointer !important;
        font-size: 0.875rem !important;
        line-height: 1.4 !important;
    }
    
    /* Additional fixes for dropdown visibility */
    .container-fluid {
        overflow: visible !important;
    }
    
    /* Make sure dropdowns are properly hidden/shown */
    .dropdown-checkbox-menu:not(.show) {
        display: none !important;
        visibility: hidden !important;
    }
    
    /* Specific dropdown controls */
    #userDropdown:not(.show),
    #actionDropdown:not(.show),
    #campusDropdown:not(.show) {
        display: none !important;
        visibility: hidden !important;
        opacity: 0 !important;
    }
    
    #userDropdown.show,
    #actionDropdown.show,
    #campusDropdown.show {
        display: block !important;
        visibility: visible !important;
        opacity: 1 !important;
    }
    
    /* Ensure dropdown appears above table content */
    .table-responsive {
        position: relative;
        z-index: 1;
        overflow-x: auto;
        overflow-y: visible !important;
    }
    
    /* Override table responsive for mobile - allow horizontal scroll */
    @media (max-width: 768px) {
        .table-responsive {
            overflow-x: auto !important;
            overflow-y: visible;
            -webkit-overflow-scrolling: touch;
            border: 1px solid #dee2e6;
            border-radius: 0.375rem;
        }
        
        .table {
            min-width: 800px; /* Force minimum width to enable scrolling */
        }
        
        .table th, .table td {
            white-space: nowrap;
            min-width: 80px;
        }
        
        .table .btn {
            font-size: 10px;
            padding: 2px 4px;
            margin: 1px;
        }
        
        /* Mobile sortable headers - larger touch targets */
        .sortable-header {
            padding: 0.75rem 0.5rem !important;
            min-height: 44px; /* Standard touch target size */
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            border-radius: 0;
            margin: 0;
            background: #343a40 !important;
            color: white !important;
        }
        
        .sortable-header:hover {
            background: #495057 !important;
            transform: none;
            box-shadow: none;
        }
        
        .sortable-header.active {
            background: #343a40 !important; /* Same black as normal */
            color: white !important;
            border: 1px solid #454d55; /* Same border as normal */
        }
        
        .sortable-header .header-content {
            flex-direction: column;
            gap: 4px;
        }
        
        .sortable-header .sort-arrows {
            gap: 0px;
        }
        
        .sortable-header .sort-arrow {
            border-width: 4px;
        }
        
        .sortable-header .sort-arrow.up {
            border-left: 4px solid transparent;
            border-right: 4px solid transparent;
            border-bottom: 5px solid #adb5bd;
        }
        
        .sortable-header .sort-arrow.down {
            border-left: 4px solid transparent;
            border-right: 4px solid transparent;
            border-top: 5px solid #adb5bd;
        }
        
        .sortable-header:hover .sort-arrow.up {
            border-bottom-color: white;
        }
        
        .sortable-header:hover .sort-arrow.down {
            border-top-color: white;
        }
        
        .sortable-header.active .sort-arrow.up {
            border-bottom-color: white;
        }
        
        .sortable-header.active .sort-arrow.down {
            border-top-color: white;
        }
        
        .sortable-header.active.sort-asc .sort-arrow.up {
            border-bottom-color: #28a745;
        }
        
        .sortable-header.active.sort-desc .sort-arrow.down {
            border-top-color: #dc3545;
        }
        
        .sortable-header i {
            font-size: 1em;
            margin-left: 0.5rem;
        }
        
        /* Remove hover effects on mobile (touch devices) */
        .sortable-header:hover {
            transform: none;
            box-shadow: none;
        }
        
        .sortable-header:hover i {
            transform: none;
        }
        
        /* Add active/pressed state for touch feedback */
        .sortable-header:active {
            background-color: rgba(0, 123, 255, 0.1) !important;
            transform: scale(0.98);
        }
    }
    
    /* Desktop: Hide mobile cards, show table */
    .mobile-logs {
        display: none;
    }
    
    /* Fix for dropdowns that might extend beyond viewport */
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
        .dropdown-checkbox-menu {
            position: absolute !important;
            left: 0 !important;
            right: auto !important;
            width: 100% !important;
            max-width: none !important;
            min-width: 100% !important;
            top: 100% !important;
            margin-top: 2px !important;
            display: none !important; /* Ensure they're hidden by default */
        }
        
        .dropdown-checkbox-menu.show {
            display: block !important; /* Only show when explicitly shown */
        }
        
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
        
        /* Hide table on mobile and show card layout instead */
        .table-responsive {
            display: none !important;
        }
        
        /* Mobile card layout */
        .mobile-logs {
            display: block !important;
        }
        
        .log-card {
            background: #fff;
            border: 1px solid #dee2e6;
            border-radius: 0.375rem;
            margin-bottom: 1rem;
            padding: 1rem;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        }
        
        .log-card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.75rem;
            padding-bottom: 0.5rem;
            border-bottom: 1px solid #dee2e6;
        }
        
        .log-card-user {
            font-weight: 600;
            font-size: 1rem;
            color: #2c3e50;
            margin: 0;
        }
        
        .log-card-action {
            background: #e8f4f8;
            color: #0c7cd5;
            padding: 0.25rem 0.5rem;
            border-radius: 0.25rem;
            font-size: 0.75rem;
            font-weight: 500;
        }
        
        .log-card-message {
            font-size: 0.9rem;
            color: #495057;
            margin-bottom: 0.75rem;
            line-height: 1.4;
            background: #f8f9fa;
            padding: 0.75rem;
            border-radius: 0.25rem;
            border-left: 3px solid #007bff;
        }
        
        .log-card-details {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.8rem;
            color: #6c757d;
        }
        
        .log-card-date {
            font-weight: 500;
        }
        
        .log-card-campus {
            background: #f1f3f4;
            padding: 0.25rem 0.5rem;
            border-radius: 0.25rem;
            font-weight: 500;
        }
        
        .pagination-wrapper .page-link {
            padding: 0.25rem 0.5rem;
            font-size: 0.75rem;
            min-width: 30px;
            height: 30px;
        }
        
        /* Make sort button more touch-friendly on mobile */
        #sortButton {
            padding: 0.75rem 1rem !important;
            font-size: 1.1rem !important;
            min-width: 70px !important;
        }
        
        #sortButton i {
            font-size: 1em !important;
        }
        
        /* Center the sort button on mobile */
        .d-flex.justify-content-end {
            justify-content: center !important;
        }
        
        .row.mb-3 {
            margin-bottom: 1rem !important;
        }
        
        .col-md-3, .col-md-2, .col-md-4 {
            width: 100%;
            margin-bottom: 0.5rem;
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
        
        .card-header h5 {
            font-size: 1rem;
        }
        
        .table {
            font-size: 10px;
        }
    }
</style>

<div class="container-fluid px-4 py-4">
    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Audit Logs</h5>
                <div class="d-flex gap-2">
                    <button class="btn btn-success btn-sm" onclick="downloadExcel()">
                        <i class="fas fa-download"></i> Download Excel (.xlsx)
                    </button>
                    <button class="btn btn-danger btn-sm" onclick="generatePDF()">
                        <i class="fas fa-file-pdf"></i> Generate PDF
                    </button>
                </div>
            </div>
        </div>
        <div class="card-body">
            <!-- Filters -->
            <div class="row mb-3">
                <form id="filterForm" method="GET" class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label">Filter by User:</label>
                        <div class="dropdown-checkbox-container">
                            <button type="button" class="btn btn-outline-secondary dropdown-toggle w-100 text-start" onclick="toggleDropdown('userDropdown')" id="userDropdownButton">
                                <span id="userDropdownText">All Users</span>
                            </button>
                            <div class="dropdown-checkbox-menu" id="userDropdown" style="display: none;">
                                <div class="form-check dropdown-item">
                                    <input class="form-check-input" type="checkbox" id="user_all" value="" {{ !request('user') || (is_array(request('user')) && in_array('', request('user'))) ? 'checked' : '' }} onchange="toggleAllUsers(this)">
                                    <label class="form-check-label" for="user_all">All Users</label>
                                </div>
                                <div class="dropdown-divider"></div>
                                @foreach($allUsers as $userName)
                                <div class="form-check dropdown-item">
                                    <input class="form-check-input user-checkbox" type="checkbox" name="user[]" value="{{ $userName }}" id="user_{{ $loop->index }}" {{ is_array(request('user')) && in_array($userName, request('user')) ? 'checked' : '' }} onchange="handleUserCheckbox()">
                                    <label class="form-check-label" for="user_{{ $loop->index }}">{{ $userName }}</label>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Filter by Action:</label>
                        <div class="dropdown-checkbox-container">
                            <button type="button" class="btn btn-outline-secondary dropdown-toggle w-100 text-start" onclick="toggleDropdown('actionDropdown')" id="actionDropdownButton">
                                <span id="actionDropdownText">All Actions</span>
                            </button>
                            <div class="dropdown-checkbox-menu" id="actionDropdown" style="display: none;">
                                <div class="form-check dropdown-item">
                                    <input class="form-check-input" type="checkbox" id="action_all" value="" {{ !request('action') || (is_array(request('action')) && in_array('', request('action'))) ? 'checked' : '' }} onchange="toggleAllActions(this)">
                                    <label class="form-check-label" for="action_all">All Actions</label>
                                </div>
                                <div class="dropdown-divider"></div>
                                @foreach($allActions as $action)
                                <div class="form-check dropdown-item">
                                    <input class="form-check-input action-checkbox" type="checkbox" name="action[]" value="{{ $action }}" id="action_{{ $loop->index }}" {{ is_array(request('action')) && in_array($action, request('action')) ? 'checked' : '' }} onchange="handleActionCheckbox()">
                                    <label class="form-check-label" for="action_{{ $loop->index }}">{{ $action }}</label>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Filter by Campus:</label>
                        <div class="dropdown-checkbox-container">
                            <button type="button" class="btn btn-outline-secondary dropdown-toggle w-100 text-start" onclick="toggleDropdown('campusDropdown')" id="campusDropdownButton">
                                <span id="campusDropdownText">All Campuses</span>
                            </button>
                            <div class="dropdown-checkbox-menu" id="campusDropdown" style="display: none;">
                                <div class="form-check dropdown-item">
                                    <input class="form-check-input" type="checkbox" id="campus_all" value="" {{ !request('campus') || (is_array(request('campus')) && in_array('', request('campus'))) ? 'checked' : '' }} onchange="toggleAllCampuses(this)">
                                    <label class="form-check-label" for="campus_all">All Campuses</label>
                                </div>
                                <div class="dropdown-divider"></div>
                                @foreach($allCampuses as $campusName)
                                <div class="form-check dropdown-item">
                                    <input class="form-check-input campus-checkbox" type="checkbox" name="campus[]" value="{{ $campusName }}" id="campus_{{ $loop->index }}" {{ is_array(request('campus')) && in_array($campusName, request('campus')) ? 'checked' : '' }} onchange="handleCampusCheckbox()">
                                    <label class="form-check-label" for="campus_{{ $loop->index }}">{{ $campusName }}</label>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12 mt-3">
                            <label for="filterDateRange" class="form-label">Filter by Date Range:</label>
                            <select id="filterDateRange" name="date_range" class="form-select mb-2">
                                <option value="all" {{ request('date_range', 'all') == 'all' ? 'selected' : '' }}>All Dates</option>
                                <option value="today" {{ request('date_range') == 'today' ? 'selected' : '' }}>Today</option>
                                <option value="7days" {{ request('date_range') == '7days' ? 'selected' : '' }}>Past 7 Days</option>
                                <option value="month" {{ request('date_range') == 'month' ? 'selected' : '' }}>Past Month</option>
                                <option value="custom" {{ request('date_range') == 'custom' ? 'selected' : '' }}>Custom</option>
                            </select>
                            <div id="customDateInputs" @if(request('date_range') == 'custom') style="display: block;" @else style="display: none;" @endif>
                                <input type="date" id="filterDateFrom" name="date_from" class="form-control mb-1" value="{{ request('date_from') }}" placeholder="From">
                                <input type="date" id="filterDateTo" name="date_to" class="form-control" value="{{ request('date_to') }}" placeholder="To">
                            </div>
                    </div>
                </form>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover text-center align-middle" id="auditTable" style="min-width: 800px;">
                    <thead class="table-dark">
                        <tr>
                            <th class="sortable-header {{ request('sort_column') == 'user' ? 'active' : '' }} {{ request('sort_column') == 'user' && request('sort_direction', 'desc') == 'asc' ? 'sort-asc' : (request('sort_column') == 'user' ? 'sort-desc' : '') }}" onclick="sortColumn('user')" style="cursor: pointer;">
                                <span class="header-content">
                                    User
                                    <span class="sort-arrows">
                                        <span class="sort-arrow up"></span>
                                        <span class="sort-arrow down"></span>
                                    </span>
                                </span>
                            </th>
                            <th class="sortable-header {{ request('sort_column') == 'action' ? 'active' : '' }} {{ request('sort_column') == 'action' && request('sort_direction', 'desc') == 'asc' ? 'sort-asc' : (request('sort_column') == 'action' ? 'sort-desc' : '') }}" onclick="sortColumn('action')" style="cursor: pointer;">
                                <span class="header-content">
                                    Action
                                    <span class="sort-arrows">
                                        <span class="sort-arrow up"></span>
                                        <span class="sort-arrow down"></span>
                                    </span>
                                </span>
                            </th>
                            <th>Message</th>
                            <th class="sortable-header {{ request('sort_column') == 'created_at' || !request('sort_column') ? 'active' : '' }} {{ (request('sort_column') == 'created_at' || !request('sort_column')) && request('sort_direction', 'desc') == 'asc' ? 'sort-asc' : ((request('sort_column') == 'created_at' || !request('sort_column')) ? 'sort-desc' : '') }}" onclick="sortColumn('created_at')" style="cursor: pointer;">
                                <span class="header-content">
                                    Date Created
                                    <span class="sort-arrows">
                                        <span class="sort-arrow up"></span>
                                        <span class="sort-arrow down"></span>
                                    </span>
                                </span>
                            </th>
                            <th class="sortable-header {{ request('sort_column') == 'campus_name' ? 'active' : '' }} {{ request('sort_column') == 'campus_name' && request('sort_direction', 'desc') == 'asc' ? 'sort-asc' : (request('sort_column') == 'campus_name' ? 'sort-desc' : '') }}" onclick="sortColumn('campus_name')" style="cursor: pointer;">
                                <span class="header-content">
                                    Campus
                                    <span class="sort-arrows">
                                        <span class="sort-arrow up"></span>
                                        <span class="sort-arrow down"></span>
                                    </span>
                                </span>
                            </th>
                        </tr>
                    </thead>
                    <tbody id="auditTableBody">
                        @forelse($logs as $log)
                        <tr>
                            <td>
                                @php
                                    $isDeletedAdmin = is_null($log->changed_by) && !empty($log->user_name);
                                @endphp
                                <strong>
                                    @if($log->admin)
                                        {{ trim($log->admin->first_name . ' ' . $log->admin->last_name) }}
                                    @elseif($isDeletedAdmin)
                                        Deleted Admin ({{ $log->user_name }})
                                    @elseif(!empty($log->user_name))
                                        {{ $log->user_name }}
                                    @else
                                        Unknown User
                                    @endif
                                </strong>
                                @if($log->admin)
                                    <br><small class="text-muted">{{ $log->admin->email }}</small>
                                @endif
                            </td>
                            <td>
                                @php
                                    $color = 'primary';
                                    if (in_array($log->operation_type, ['UPDATE'])) {
                                        $color = 'warning';
                                    } elseif (in_array($log->operation_type, ['DELETE'])) {
                                        $color = 'danger';
                                    } elseif (in_array($log->operation_type, ['LOGIN'])) {
                                        $color = 'success';
                                    } elseif (in_array($log->operation_type, ['LOGOUT'])) {
                                        $color = 'secondary';
                                    } elseif (in_array($log->operation_type, ['VIEW'])) {
                                        $color = 'info';
                                    }
                                @endphp
                                <span class="badge bg-{{ $color }}">
                                    {{ $log->operation_type }}
                                </span>
                            </td>
                            <td class="text-start">
                                <strong>
                                    @php
                                        $displayUser = $log->admin ? trim($log->admin->first_name . ' ' . $log->admin->last_name)
                                            : ($isDeletedAdmin ? 'Deleted Admin (' . $log->user_name . ')' : (!empty($log->user_name) ? $log->user_name : 'Unknown User'));
                                    @endphp
                                    @if($log->action_description)
                                        {{ $log->action_description }}
                                    @elseif($log->operation_type === 'LOGIN' || $log->operation_type === 'User_login')
                                        {{ $displayUser }} logged in
                                    @elseif($log->operation_type === 'LOGOUT' || $log->operation_type === 'User_logout')
                                        {{ $displayUser }} logged out
                                    @elseif($log->operation_type === 'VIEW')
                                        Viewed document: {{ $log->action_description ? str_replace('Viewed document: ', '', $log->action_description) : 'Unknown Document' }}
                                    @elseif(in_array($log->operation_type, ['CREATE', 'INSERT']))
                                        @if(str_contains(strtolower($log->table_name), 'gender'))
                                            {{ $displayUser }} created gender: {{ $this->extractEntityName($log->new_values) ?? 'Unknown' }}
                                        @else
                                            {{ $displayUser }} created {{ str_replace('_', ' ', $log->table_name) }}
                                        @endif
                                    @elseif($log->operation_type === 'DELETE')
                                        @if(str_contains(strtolower($log->table_name), 'gender'))
                                            {{ $displayUser }} deleted gender: {{ $this->extractEntityName($log->old_values) ?? 'Unknown' }}
                                        @else
                                            {{ $displayUser }} deleted {{ str_replace('_', ' ', $log->table_name) }}
                                        @endif
                                    @else
                                        {{ $log->operation_type }} operation on {{ str_replace('_', ' ', $log->table_name) }}
                                    @endif
                                </strong>
                                @if($log->ip_address)
                                    <br><small class="text-muted">IP: {{ $log->ip_address }}</small>
                                @endif
                            </td>
                            <td>
                                <small>
                                    {!! $log->formatted_date_detailed !!}
                                </small>
                            </td>
                            <td>
                                @if($log->campus_name)
                                    <span class="badge bg-secondary">{{ $log->campus_name }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">No audit logs found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <!-- Mobile Card Layout (hidden on desktop) -->
            <div class="mobile-logs d-none">
                @forelse($logs as $log)
                    <div class="log-card">
                        <div class="log-card-header">
                            <h6 class="log-card-user">
                                @php
                                    $isDeletedAdmin = is_null($log->changed_by) && !empty($log->user_name);
                                @endphp
                                @if($log->admin)
                                    {{ trim($log->admin->first_name . ' ' . $log->admin->last_name) }}
                                @elseif($isDeletedAdmin)
                                    Deleted Admin ({{ $log->user_name }})
                                @elseif(!empty($log->user_name))
                                    {{ $log->user_name }}
                                @else
                                    Unknown User
                                @endif
                            </h6>
                            <span class="log-card-action">
                                @php
                                    $color = 'primary';
                                    if (in_array($log->operation_type, ['UPDATE'])) {
                                        $color = 'warning';
                                    } elseif (in_array($log->operation_type, ['DELETE'])) {
                                        $color = 'danger';
                                    } elseif (in_array($log->operation_type, ['LOGIN'])) {
                                        $color = 'success';
                                    } elseif (in_array($log->operation_type, ['LOGOUT'])) {
                                        $color = 'secondary';
                                    } elseif (in_array($log->operation_type, ['VIEW'])) {
                                        $color = 'info';
                                    }
                                @endphp
                                {{ $log->operation_type }}
                            </span>
                        </div>
                        
                        <div class="log-card-message">
                            @php
                                $displayUser = $log->admin ? trim($log->admin->first_name . ' ' . $log->admin->last_name)
                                    : ($isDeletedAdmin ? 'Deleted Admin (' . $log->user_name . ')' : (!empty($log->user_name) ? $log->user_name : 'Unknown User'));
                            @endphp
                            @if($log->action_description)
                                {{ $log->action_description }}
                            @elseif($log->operation_type === 'LOGIN' || $log->operation_type === 'User_login')
                                {{ $displayUser }} logged in
                            @elseif($log->operation_type === 'LOGOUT' || $log->operation_type === 'User_logout')
                                {{ $displayUser }} logged out
                            @else
                                {{ $displayUser }} performed {{ strtolower($log->operation_type) }} operation
                            @endif
                        </div>
                        
                        <div class="log-card-details">
                            <span class="log-card-date">
                                {!! $log->formatted_date !!}
                            </span>
                            <span class="log-card-campus">
                                @if($log->campus)
                                    {{ $log->campus->campus_name }}
                                @else
                                    <span class="text-muted">
                                        <i class="fas fa-map-marker-alt"></i> 
                                        No Campus Assigned
                                    </span>
                                @endif
                            </span>
                        </div>
                    </div>
                @empty
                    <div class="log-card">
                        <div class="text-center text-muted">
                            <i class="fas fa-inbox fa-3x mb-3"></i>
                            <p>No audit logs found matching the selected criteria.</p>
                        </div>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-3" id="paginationContainer">
                <div class="pagination-wrapper">
                    {{ $logs->appends(request()->query())->links('pagination.custom') }}
                </div>
            </div>
        </div>
    </div>
</div>

<script>

document.addEventListener('DOMContentLoaded', function() {
    // Handle checkbox changes with delay for better UX
    let filterTimeout;
    
    function applyFiltersWithDelay() {
        clearTimeout(filterTimeout);
        filterTimeout = setTimeout(function() {
            applyFilters();
        }, 500); // 500ms delay to allow multiple selections
    }

    // Add event listeners to all filter checkboxes
    document.querySelectorAll('.user-checkbox, .action-checkbox, .campus-checkbox').forEach(checkbox => {
        checkbox.addEventListener('change', applyFiltersWithDelay);
    });

    // Close dropdowns when clicking outside
    document.addEventListener('click', function(event) {
        if (!event.target.closest('.dropdown-checkbox-container')) {
            document.querySelectorAll('.dropdown-checkbox-menu').forEach(menu => {
                menu.classList.remove('show');
            });
        }
    });

    // Close dropdowns on window resize
    window.addEventListener('resize', function() {
        document.querySelectorAll('.dropdown-checkbox-menu').forEach(menu => {
            menu.classList.remove('show');
        });
    });

    // Close dropdowns on scroll
    window.addEventListener('scroll', function() {
        document.querySelectorAll('.dropdown-checkbox-menu').forEach(menu => {
            menu.classList.remove('show');
        });
    });

    // Initialize dropdown text on page load
    updateDropdownText('user', 'userDropdownText', 'All Users');
    updateDropdownText('action', 'actionDropdownText', 'All Actions');
    updateDropdownText('campus', 'campusDropdownText', 'All Campuses');
});

// AJAX function to apply filters without page reload
function applyFilters() {
    // Show loading indicator
    showLoadingIndicator();
    
    // Get current filter values from checkboxes
    const filters = {
        user: Array.from(document.querySelectorAll('.user-checkbox:checked')).map(cb => cb.value),
        action: Array.from(document.querySelectorAll('.action-checkbox:checked')).map(cb => cb.value),
        campus: Array.from(document.querySelectorAll('.campus-checkbox:checked')).map(cb => cb.value),
        date_range: document.getElementById('filterDateRange').value,
        date_from: document.getElementById('filterDateFrom').value,
        date_to: document.getElementById('filterDateTo').value,
        sort: new URLSearchParams(window.location.search).get('sort') || 'desc'
    };

    // Create URL params
    const params = new URLSearchParams();
    
    // Handle array parameters
    if (filters.user.length > 0) {
        filters.user.forEach(user => params.append('user[]', user));
    }
    if (filters.action.length > 0) {
        filters.action.forEach(action => params.append('action[]', action));
    }
    if (filters.campus.length > 0) {
        filters.campus.forEach(campus => params.append('campus[]', campus));
    }
    
    // Handle single value parameters
    if (filters.date_range) params.append('date_range', filters.date_range);
    if (filters.date_from) params.append('date_from', filters.date_from);
    if (filters.date_to) params.append('date_to', filters.date_to);
    if (filters.sort) params.append('sort', filters.sort);

    // Make AJAX request
    fetch('/audit-logs?' + params.toString(), {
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
            document.getElementById('auditTableBody').innerHTML = data.html;
            
            // Update pagination if available
            if (data.pagination !== undefined && document.getElementById('paginationContainer')) {
                document.getElementById('paginationContainer').innerHTML = '<div class="pagination-wrapper">' + data.pagination + '</div>';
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
        console.error('Error:', error);
        hideLoadingIndicator();
        // Fallback to form submission on error
        document.getElementById('filterForm').submit();
    });
}

function showLoadingIndicator() {
    const tableBody = document.getElementById('auditTableBody');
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
            <div class="mt-2 text-muted small">Sorting data...</div>
        `;
        
        // Position relative to table container
        const tableContainer = tableBody.closest('.table-responsive');
        if (tableContainer) {
            tableContainer.style.position = 'relative';
            tableContainer.appendChild(spinner);
        }
    }
}

function hideLoadingIndicator() {
    const tableBody = document.getElementById('auditTableBody');
    const spinner = document.getElementById('loadingSpinner');
    
    tableBody.style.opacity = '1';
    tableBody.style.pointerEvents = 'auto';
    
    if (spinner) {
        spinner.remove();
    }
}

// Toggle dropdown visibility
function toggleDropdown(dropdownId) {
    const dropdown = document.getElementById(dropdownId);
    if (!dropdown) return;
    
    const isCurrentlyVisible = dropdown.classList.contains('show');
    
    // Close ALL dropdowns first
    document.querySelectorAll('.dropdown-checkbox-menu').forEach(menu => {
        menu.classList.remove('show');
    });
    
    // Show the clicked dropdown if it wasn't already visible
    if (!isCurrentlyVisible) {
        dropdown.classList.add('show');
    }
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
    
    // Get current filter values from checkboxes
    const filters = {
        user: Array.from(document.querySelectorAll('.user-checkbox:checked')).map(cb => cb.value),
        action: Array.from(document.querySelectorAll('.action-checkbox:checked')).map(cb => cb.value),
        campus: Array.from(document.querySelectorAll('.campus-checkbox:checked')).map(cb => cb.value),
        date_range: document.getElementById('filterDateRange').value,
        date_from: document.getElementById('filterDateFrom').value,
        date_to: document.getElementById('filterDateTo').value,
        sort_column: column,
        sort_direction: newDirection
    };

    // Create URL params
    const params = new URLSearchParams();
    
    // Handle array parameters
    if (filters.user.length > 0) {
        filters.user.forEach(user => params.append('user[]', user));
    }
    if (filters.action.length > 0) {
        filters.action.forEach(action => params.append('action[]', action));
    }
    if (filters.campus.length > 0) {
        filters.campus.forEach(campus => params.append('campus[]', campus));
    }
    
    // Handle single value parameters
    if (filters.date_range) params.append('date_range', filters.date_range);
    if (filters.date_from) params.append('date_from', filters.date_from);
    if (filters.date_to) params.append('date_to', filters.date_to);
    params.append('sort_column', column);
    params.append('sort_direction', newDirection);

    // Apply the new sort via AJAX with improved error handling
    showLoadingIndicator();
    
    // Use the named route for better reliability
    const baseUrl = window.location.origin + '/audit-logs';
    console.log('Making AJAX request to:', baseUrl + '?' + params.toString());
    
    fetch(baseUrl + '?' + params.toString(), {
        method: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        },
        credentials: 'same-origin' // Include cookies for authentication
    })
    .then(response => {
        console.log('Response status:', response.status);
        console.log('Response headers:', response.headers);
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        console.log('Response data:', data);
        
        if (data.success && data.html !== undefined) {
            // Update the table content with smooth transition
            const tableBody = document.getElementById('auditTableBody');
            tableBody.style.opacity = '0.7';
            
            setTimeout(() => {
                tableBody.innerHTML = data.html;
                tableBody.style.opacity = '1';
            }, 150);
            
            // Update pagination if available
            if (data.pagination !== undefined && document.getElementById('paginationContainer')) {
                document.getElementById('paginationContainer').innerHTML = '<div class="pagination-wrapper">' + data.pagination + '</div>';
            }
            
            // Update URL without reload
            const newUrl = window.location.pathname + '?' + params.toString();
            window.history.replaceState({}, '', newUrl);
            
            hideLoadingIndicator();
        } else {
            throw new Error('Invalid response data structure: ' + JSON.stringify(data));
        }
    })
    .catch(error => {
        console.error('Sort AJAX Error:', error);
        hideLoadingIndicator();
        
        // More user-friendly error handling - don't reload page
        const tableBody = document.getElementById('auditTableBody');
        tableBody.innerHTML = '<tr><td colspan="5" class="text-center text-warning"><i class="fas fa-exclamation-triangle"></i> Error loading data: ' + error.message + '<br><button class="btn btn-primary btn-sm mt-2" onclick="location.reload()">Reload Page</button></td></tr>';
        
        // Reset headers on error
        updateTableHeaders(currentColumn, currentDirection);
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

// Update dropdown button text based on selections
function updateDropdownText(type, textElementId, defaultText) {
    const checkboxes = document.querySelectorAll(`.${type}-checkbox:checked`);
    const textElement = document.getElementById(textElementId);
    
    if (checkboxes.length === 0) {
        textElement.textContent = defaultText;
    } else if (checkboxes.length === 1) {
        textElement.textContent = checkboxes[0].value;
    } else {
        textElement.textContent = `${checkboxes.length} selected`;
    }
}

// Handle "All Users" checkbox
function toggleAllUsers(allCheckbox) {
    const userCheckboxes = document.querySelectorAll('.user-checkbox');
    if (allCheckbox.checked) {
        userCheckboxes.forEach(cb => cb.checked = false);
    }
    updateDropdownText('user', 'userDropdownText', 'All Users');
    setTimeout(() => applyFilters(), 300);
}

function handleUserCheckbox() {
    const allCheckbox = document.getElementById('user_all');
    const userCheckboxes = document.querySelectorAll('.user-checkbox');
    const checkedUsers = Array.from(userCheckboxes).filter(cb => cb.checked);
    
    if (checkedUsers.length > 0) {
        allCheckbox.checked = false;
    } else if (checkedUsers.length === 0) {
        allCheckbox.checked = true;
    }
    
    updateDropdownText('user', 'userDropdownText', 'All Users');
}

// Handle "All Actions" checkbox
function toggleAllActions(allCheckbox) {
    const actionCheckboxes = document.querySelectorAll('.action-checkbox');
    if (allCheckbox.checked) {
        actionCheckboxes.forEach(cb => cb.checked = false);
    }
    updateDropdownText('action', 'actionDropdownText', 'All Actions');
    setTimeout(() => applyFilters(), 300);
}

function handleActionCheckbox() {
    const allCheckbox = document.getElementById('action_all');
    const actionCheckboxes = document.querySelectorAll('.action-checkbox');
    const checkedActions = Array.from(actionCheckboxes).filter(cb => cb.checked);
    
    if (checkedActions.length > 0) {
        allCheckbox.checked = false;
    } else if (checkedActions.length === 0) {
        allCheckbox.checked = true;
    }
    
    updateDropdownText('action', 'actionDropdownText', 'All Actions');
}

// Handle "All Campuses" checkbox
function toggleAllCampuses(allCheckbox) {
    const campusCheckboxes = document.querySelectorAll('.campus-checkbox');
    if (allCheckbox.checked) {
        campusCheckboxes.forEach(cb => cb.checked = false);
    }
    updateDropdownText('campus', 'campusDropdownText', 'All Campuses');
    setTimeout(() => applyFilters(), 300);
}

function handleCampusCheckbox() {
    const allCheckbox = document.getElementById('campus_all');
    const campusCheckboxes = document.querySelectorAll('.campus-checkbox');
    const checkedCampuses = Array.from(campusCheckboxes).filter(cb => cb.checked);
    
    if (checkedCampuses.length > 0) {
        allCheckbox.checked = false;
    } else if (checkedCampuses.length === 0) {
        allCheckbox.checked = true;
    }
    
    updateDropdownText('campus', 'campusDropdownText', 'All Campuses');
}

    document.getElementById('filterDateRange').addEventListener('change', function() {
        var customInputs = document.getElementById('customDateInputs');
        var dateFrom = document.getElementById('filterDateFrom');
        var dateTo = document.getElementById('filterDateTo');
        if (this.value === 'custom') {
            customInputs.style.display = 'block';
            // Only submit if both dates are picked
            if (dateFrom.value && dateTo.value) {
                document.getElementById('filterForm').submit();
            }
        } else {
            customInputs.style.display = 'none';
            dateFrom.value = '';
            dateTo.value = '';
            document.getElementById('filterForm').submit();
        }
    });

    // Submit form when both custom dates are selected
    document.getElementById('filterDateFrom').addEventListener('change', function() {
        var dateRange = document.getElementById('filterDateRange').value;
        var dateTo = document.getElementById('filterDateTo').value;
        if (dateRange === 'custom' && this.value && dateTo) {
            document.getElementById('filterForm').submit();
        }
    });
    document.getElementById('filterDateTo').addEventListener('change', function() {
        var dateRange = document.getElementById('filterDateRange').value;
    document.getElementById('filterDateRange').addEventListener('change', function() {
        var customInputs = document.getElementById('customDateInputs');
        var dateFrom = document.getElementById('filterDateFrom');
        var dateTo = document.getElementById('filterDateTo');
        if (this.value === 'custom') {
            customInputs.style.display = 'block';
            // Only apply filters if both dates are picked
            if (dateFrom.value && dateTo.value) {
                applyFilters();
            }
        } else {
            customInputs.style.display = 'none';
            dateFrom.value = '';
            dateTo.value = '';
            applyFilters();
        }
    });

    // Submit form when both custom dates are selected
    document.getElementById('filterDateFrom').addEventListener('change', function() {
        var dateRange = document.getElementById('filterDateRange').value;
        var dateTo = document.getElementById('filterDateTo').value;
        if (dateRange === 'custom' && this.value && dateTo) {
            applyFilters();
        }
    });
    document.getElementById('filterDateTo').addEventListener('change', function() {
        var dateRange = document.getElementById('filterDateRange').value;
        var dateFrom = document.getElementById('filterDateFrom').value;
        if (dateRange === 'custom' && this.value && dateFrom) {
            applyFilters();
        }
    });
});

function downloadExcel() {
    // Get current filter values from checkboxes
    const filters = {
        user: Array.from(document.querySelectorAll('.user-checkbox:checked')).map(cb => cb.value),
        action: Array.from(document.querySelectorAll('.action-checkbox:checked')).map(cb => cb.value),
        campus: Array.from(document.querySelectorAll('.campus-checkbox:checked')).map(cb => cb.value),
        date_range: document.getElementById('filterDateRange').value,
        date_from: document.getElementById('filterDateFrom').value,
        date_to: document.getElementById('filterDateTo').value,
        sort: new URLSearchParams(window.location.search).get('sort') || 'desc'
    };

    // Create URL with current filters
    const params = new URLSearchParams();
    
    // Handle array parameters
    if (filters.user.length > 0) {
        filters.user.forEach(user => params.append('user[]', user));
    }
    if (filters.action.length > 0) {
        filters.action.forEach(action => params.append('action[]', action));
    }
    if (filters.campus.length > 0) {
        filters.campus.forEach(campus => params.append('campus[]', campus));
    }
    
    // Handle single value parameters
    if (filters.date_range) params.append('date_range', filters.date_range);
    if (filters.date_from) params.append('date_from', filters.date_from);
    if (filters.date_to) params.append('date_to', filters.date_to);
    if (filters.sort) params.append('sort', filters.sort);

    fetch('/audit/download/excel?' + params.toString(), {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json',
        },
    }).then(response => response.blob())
    .then(blob => {
        const url = window.URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.style.display = 'none';
        a.href = url;
        a.download = 'audit_logs_' + new Date().toISOString().split('T')[0] + '.xlsx';
        document.body.appendChild(a);
        a.click();
        window.URL.revokeObjectURL(url);
    });
}

function generatePDF() {
    // Get current filter values from checkboxes
    const filters = {
        user: Array.from(document.querySelectorAll('.user-checkbox:checked')).map(cb => cb.value),
        action: Array.from(document.querySelectorAll('.action-checkbox:checked')).map(cb => cb.value),
        campus: Array.from(document.querySelectorAll('.campus-checkbox:checked')).map(cb => cb.value),
        date_range: document.getElementById('filterDateRange').value,
        date_from: document.getElementById('filterDateFrom').value,
        date_to: document.getElementById('filterDateTo').value,
        sort: new URLSearchParams(window.location.search).get('sort') || 'desc'
    };

    // Create URL with current filters
    const params = new URLSearchParams();
    
    // Handle array parameters
    if (filters.user.length > 0) {
        filters.user.forEach(user => params.append('user[]', user));
    }
    if (filters.action.length > 0) {
        filters.action.forEach(action => params.append('action[]', action));
    }
    if (filters.campus.length > 0) {
        filters.campus.forEach(campus => params.append('campus[]', campus));
    }
    
    // Handle single value parameters
    if (filters.date_range) params.append('date_range', filters.date_range);
    if (filters.date_from) params.append('date_from', filters.date_from);
    if (filters.date_to) params.append('date_to', filters.date_to);
    if (filters.sort) params.append('sort', filters.sort);

    fetch('/audit/download/pdf?' + params.toString(), {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json',
        },
    }).then(response => response.blob())
    .then(blob => {
        const url = window.URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.style.display = 'none';
        a.href = url;
        a.download = 'audit_logs_' + new Date().toISOString().split('T')[0] + '.pdf';
        document.body.appendChild(a);
        a.click();
        window.URL.revokeObjectURL(url);
    });
}
</script>
@endsection

@php
function extractEntityName($jsonValues) {
    if (!$jsonValues) return null;
    $data = json_decode($jsonValues, true);
    if (!is_array($data)) return null;
    
    // Try to find a name-like field
    foreach (['name', 'Name', 'title', 'Title', 'filename', 'Filename'] as $field) {
        if (isset($data[$field])) return $data[$field];
    }
    
    return null;
}
@endphp