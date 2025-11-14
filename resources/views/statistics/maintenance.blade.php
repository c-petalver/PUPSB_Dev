{{-- resources/views/statistics/maintenance.blade.php --}}
@extends('layouts.app')

@section('content')
<!-- Session-based Notification Modal (like upload-statistics) -->
@if(session('success') || session('error') || $errors->any())
    <div class="modal fade" id="notificationModal" tabindex="-1" aria-labelledby="notificationModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header {{ session('success') ? 'bg-success' : 'bg-danger' }} text-white">
                    <h5 class="modal-title" id="notificationModalLabel">
                        @if(session('success')) Success @else Error @endif
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    @if(session('success'))
                        {{ session('success') }}
                    @elseif(session('error'))
                        {{ session('error') }}
                    @endif
                    @if($errors->any())
                        @foreach($errors->all() as $error)
                            <div class="mb-3">
                                {!! nl2br(e($error)) !!}
                            </div>
                        @endforeach
                    @endif
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
@endif

<style>
    /* Modal styling */
    /* Uniform sortable header styling (copied from logs.blade.php) */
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
        border-bottom-color: #28a745;
        transform: scale(1.2);
    }
    .sortable-header.active.sort-desc .sort-arrow.down {
        opacity: 1;
        border-top-color: #dc3545;
        transform: scale(1.2);
    }
    .sortable-header .header-content {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        font-weight: 600;
        letter-spacing: 0.5px;
    }
    .table-dark th {
        border: none;
        vertical-align: middle;
        font-size: 14px;
        font-weight: 500;
        min-width: 140px;
        max-width: 220px;
        text-align: center;
    }
    .table-dark th:not(.sortable-header) {
        background: #343a40;
        color: white;
        padding: 12px 16px;
        text-align: center;
        font-weight: 600;
        letter-spacing: 0.5px;
    }
    #previewModal, #viewModal {
        z-index: 100005 !important;
        padding-right: 0 !important;
    }
    .modal-backdrop {
        z-index: 100004 !important;
    }
    /* Notification modal has highest z-index */
    #notificationModal {
        z-index: 500000 !important;
    }
    #notificationModal .modal-backdrop {
        z-index: 499999 !important;
    }
    
    /* Update modal error styling */
    .form-control.is-invalid, .form-select.is-invalid {
        border-color: #dc3545;
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 12 12' width='12' height='12' fill='none' stroke='%23dc3545'%3e%3ccircle cx='6' cy='6' r='4.5'/%3e%3cpath d='m5.8 4.6 1.4 1.4m0-1.4-1.4 1.4'/%3e%3c/svg%3e");
        background-repeat: no-repeat;
        background-position: right calc(0.375em + 0.1875rem) center;
        background-size: calc(0.75em + 0.375rem) calc(0.75em + 0.375rem);
    }
    
    .invalid-feedback {
        display: block;
        color: #dc3545;
        font-size: 0.875rem;
        margin-top: 0.25rem;
    }
    
    #updateModalErrors {
        border-left: 4px solid #dc3545;
        background-color: #f8d7da;
        color: #721c24;
    }
    
    #updateModalErrors h6 {
        margin-bottom: 0.5rem;
        font-weight: 600;
    }
    
    #previewModal .modal-dialog, #viewModal .modal-dialog {
        z-index: 10000 !important;
        margin: 0.5rem auto;
        max-width: 95%;
        height: calc(100vh - 1rem);
        display: flex;
        flex-direction: column;
    }
    .modal-content {
        height: 100%;
        display: flex;
        flex-direction: column;
    }
    .modal-body {
        flex: 1;
        overflow-y: auto;
        padding: 1rem;
    }
    .modal-header {
        padding: 1rem;
        position: sticky;
        top: 0;
        background: white;
        z-index: 1;
    }
    .modal-footer {
        position: sticky;
        bottom: 0;
        background: white;
        z-index: 1;
    }
    .card {
        margin-bottom: 2rem;
    }
    /* Responsive adjustments */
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
        .filter-form {
            flex-direction: column;
            gap: 1rem;
        }
        .filter-form .col-md-4 {
            width: 100%;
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
        .mobile-maintenance {
            display: block !important;
        }
        
        .maintenance-card {
            background: #fff;
            border: 1px solid #dee2e6;
            border-radius: 0.375rem;
            margin-bottom: 1rem;
            padding: 1rem;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        }
        
        .maintenance-card-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 0.75rem;
            padding-bottom: 0.5rem;
            border-bottom: 1px solid #dee2e6;
            flex-wrap: wrap;
        }
        
        .maintenance-card-filename {
            font-weight: 600;
            font-size: 1rem;
            color: #2c3e50;
            margin: 0;
            flex: 1;
            word-break: break-word;
            margin-right: 0.5rem;
        }
        
        .maintenance-card-status {
            background: #e3f2fd;
            color: #1976d2;
            padding: 0.25rem 0.5rem;
            border-radius: 0.25rem;
            font-size: 0.75rem;
            font-weight: 500;
            white-space: nowrap;
        }
        
        .maintenance-card-body {
            margin-bottom: 1rem;
        }
        
        .maintenance-card-field {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.5rem;
            padding: 0.25rem 0;
        }
        
        .maintenance-card-label {
            font-weight: 500;
            color: #6c757d;
            font-size: 0.875rem;
            flex: 0 0 35%;
        }
        
        .maintenance-card-value {
            color: #212529;
            font-size: 0.875rem;
            text-align: right;
            flex: 1;
        }
        
        .maintenance-card-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            justify-content: center;
            margin-top: 1rem;
            padding-top: 0.75rem;
            border-top: 1px solid #dee2e6;
        }
        
        .maintenance-card-actions .btn {
            font-size: 0.75rem;
            padding: 0.375rem 0.75rem;
            flex: 1;
            min-width: 70px;
        }
        
        .maintenance-card-actions form {
            flex: 1;
            min-width: 70px;
        }
        
        .maintenance-card-actions form .btn {
            width: 100%;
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
<div class="container-fluid px-4 py-4">
    <!-- Instructions Card -->
    <div class="card mb-4 border-info shadow-sm">
        <div class="card-body bg-light">
            <h5 class="card-title text-info"><i class="fas fa-info-circle"></i> Maintenance Page Instructions</h5>
            <ul class="mb-0">
                <li>This page allows you to manage and maintain system data, including uploads, validations, and diagnostics.</li>
                <li>Use the filters to narrow down uploads by school year or campus.</li>
                <li>Click on <strong>View</strong> to see details, <strong>Validate</strong> to check data accuracy, or <strong>Delete</strong> to remove an entry.</li>
                <li>For advanced diagnostics, use the buttons provided in each row or modal.</li>
                <li><strong>⚠️ Duplicate Prevention:</strong> The system now checks for duplicate School Year + Campus + Semester combinations during upload to prevent data conflicts.</li>
                <li>If you need help, contact your system administrator or refer to the documentation.</li>
            </ul>
        </div>
    </div>
    <div class="card shadow-sm">
        <div class="card-header text-white text-center" style="background-color: maroon;">
            <h5 class="mb-0">File Management</h5>
        </div>
        <div class="card-body">
            <!-- Server-side Filter Form -->
            <form id="filterForm" method="GET" class="row mb-3">
                <div class="col-md-4">
                    <label for="filterSchoolYear" class="form-label">Filter by School Year:</label>
                    <select id="filterSchoolYear" name="school_year" class="form-select">
                        <option value="">All School Years</option>
                        @foreach($schoolYears as $year)
                            <option value="{{ $year->school_year_id }}" {{ request('school_year') == $year->school_year_id ? 'selected' : '' }}>{{ $year->school_year }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="filterCampus" class="form-label">Filter by Campus:</label>
                    <select id="filterCampus" name="campus" class="form-select">
                        <option value="">All Campuses</option>
                        @foreach($campuses as $campus)
                            <option value="{{ $campus->campus_id }}" {{ request('campus') == $campus->campus_id ? 'selected' : '' }}>{{ $campus->campus_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <button type="button" class="btn btn-info" onclick="analyzeSystemDuplicates()">
                        <i class="fas fa-search"></i> Analyze System Duplicates
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Table Card - separate from filters for edge-to-edge table -->
    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-bordered table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th class="sortable-header {{ (isset($column) && $column == 'file_name') ? 'active' : '' }} {{ (isset($direction) && $direction == 'asc' && isset($column) && $column == 'file_name') ? 'sort-asc' : ((isset($direction) && $direction == 'desc' && isset($column) && $column == 'file_name') ? 'sort-desc' : '') }}" style="position:relative; cursor:pointer;">
                            @php
                                $nextDirection = (isset($direction) && $direction == 'asc') ? 'desc' : 'asc';
                                $sortUrl = request()->fullUrlWithQuery(['sort_column' => 'file_name', 'sort_direction' => $nextDirection]);
                            @endphp
                            <a href="{{ $sortUrl }}" style="color:inherit; text-decoration:none; display:block;">
                                <span class="header-content">
                                    File Name
                                    <span class="sort-icon-container">
                                        <span class="sort-arrows">
                                            <span class="sort-arrow up"></span>
                                            <span class="sort-arrow down"></span>
                                        </span>
                                    </span>
                                </span>
                            </a>
                        </th>
                        <th class="sortable-header {{ (isset($column) && $column == 'school_year') ? 'active' : '' }} {{ (isset($direction) && $direction == 'asc' && isset($column) && $column == 'school_year') ? 'sort-asc' : ((isset($direction) && $direction == 'desc' && isset($column) && $column == 'school_year') ? 'sort-desc' : '') }}" style="position:relative; cursor:pointer;">
                            @php
                                $nextDirection = (isset($direction) && $direction == 'asc') ? 'desc' : 'asc';
                                $sortUrl = request()->fullUrlWithQuery(['sort_column' => 'school_year', 'sort_direction' => $nextDirection]);
                            @endphp
                            <a href="{{ $sortUrl }}" style="color:inherit; text-decoration:none; display:block;">
                                <span class="header-content">
                                    School Year
                                    <span class="sort-icon-container">
                                        <span class="sort-arrows">
                                            <span class="sort-arrow up"></span>
                                            <span class="sort-arrow down"></span>
                                        </span>
                                    </span>
                                </span>
                            </a>
                        </th>
                        <th class="sortable-header {{ (isset($column) && $column == 'campus') ? 'active' : '' }} {{ (isset($direction) && $direction == 'asc' && isset($column) && $column == 'campus') ? 'sort-asc' : ((isset($direction) && $direction == 'desc' && isset($column) && $column == 'campus') ? 'sort-desc' : '') }}" style="position:relative; cursor:pointer;">
                            @php
                                $nextDirection = (isset($direction) && $direction == 'asc') ? 'desc' : 'asc';
                                $sortUrl = request()->fullUrlWithQuery(['sort_column' => 'campus', 'sort_direction' => $nextDirection]);
                            @endphp
                            <a href="{{ $sortUrl }}" style="color:inherit; text-decoration:none; display:block;">
                                <span class="header-content">
                                    Campus
                                    <span class="sort-icon-container">
                                        <span class="sort-arrows">
                                            <span class="sort-arrow up"></span>
                                            <span class="sort-arrow down"></span>
                                        </span>
                                    </span>
                                </span>
                            </a>
                        </th>
                        <th class="sortable-header {{ (isset($column) && $column == 'uploader') ? 'active' : '' }} {{ (isset($direction) && $direction == 'asc' && isset($column) && $column == 'uploader') ? 'sort-asc' : ((isset($direction) && $direction == 'desc' && isset($column) && $column == 'uploader') ? 'sort-desc' : '') }}" style="position:relative; cursor:pointer;">
                            @php
                                $nextDirection = (isset($direction) && $direction == 'asc') ? 'desc' : 'asc';
                                $sortUrl = request()->fullUrlWithQuery(['sort_column' => 'uploader', 'sort_direction' => $nextDirection]);
                            @endphp
                            <a href="{{ $sortUrl }}" style="color:inherit; text-decoration:none; display:block;">
                                <span class="header-content">
                                    Uploader
                                    <span class="sort-icon-container">
                                        <span class="sort-arrows">
                                            <span class="sort-arrow up"></span>
                                            <span class="sort-arrow down"></span>
                                        </span>
                                    </span>
                                </span>
                            </a>
                        </th>
                        <th class="sortable-header {{ (isset($column) && $column == 'upload_date') ? 'active' : '' }} {{ (isset($direction) && $direction == 'asc' && isset($column) && $column == 'upload_date') ? 'sort-asc' : ((isset($direction) && $direction == 'desc' && isset($column) && $column == 'upload_date') ? 'sort-desc' : '') }}" style="position:relative; cursor:pointer;">
                            @php
                                $nextDirection = (isset($direction) && $direction == 'asc') ? 'desc' : 'asc';
                                $sortUrl = request()->fullUrlWithQuery(['sort_column' => 'upload_date', 'sort_direction' => $nextDirection]);
                            @endphp
                            <a href="{{ $sortUrl }}" style="color:inherit; text-decoration:none; display:block;">
                                <span class="header-content">
                                    Upload Date
                                    <span class="sort-icon-container">
                                        <span class="sort-arrows">
                                            <span class="sort-arrow up"></span>
                                            <span class="sort-arrow down"></span>
                                        </span>
                                    </span>
                                </span>
                            </a>
                        </th>
                        <th style="text-align: center;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                        @forelse($files as $file)
                            <tr data-school-year-id="{{ $file->school_year_id ?? '' }}" data-campus-id="{{ $file->campus_id ?? '' }}">
                                <td>{{ $file->file_name }}</td>
                                <td>{{ $file->school_year ?? 'N/A' }}</td>
                                <td>{{ $file->campus_name ?? 'N/A' }}</td>
                                <td>{{ $file->uploader_name ?? 'N/A' }}</td>
                                <td>{{ $file->upload_date }}</td>
                                <td class="d-flex justify-content-center flex-wrap gap-2">
                                    <!-- View Button: triggers AJAX modal -->
                                    <button type="button"
                                            class="btn-view btn btn-sm"
                                            style="background-color: #20c997; color: white; border: none; font-weight: 500;"
                                            data-url="{{ route('statistics.show', $file->upload_id) }}">
                                        View
                                    </button>

                                    <!-- Update Data Button: triggers update modal -->
                                    <button type="button"
                                            class="btn-update btn btn-sm"
                                            style="background-color: #fd7e14; color: white; border: none; font-weight: 500;"
                                            data-upload-id="{{ $file->upload_id ?? '' }}"
                                            data-campus-id="{{ $file->campus_id ?? '' }}"
                                            data-school-year-id="{{ $file->school_year_id ?? '' }}"
                                            data-semester-id="{{ $file->semester_id ?? '' }}"
                                            data-data-type="{{ $file->data_type ?? '' }}"
                                            data-year-level-id="{{ $file->year_level_id ?? '' }}"
                                            data-file-name="{{ $file->file_name ?? 'Unknown File' }}">
                                        Update
                                    </button>

                                    <!-- Show/Hide Button: always present, disabled if no ImportedFileId -->
                                    <form action="{{ !empty($file->ImportedFileId) ? route('enrollmentdata.toggleShow', $file->ImportedFileId) : '#' }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm {{ $file->isShow ? 'btn-warning' : 'btn-success' }}" {{ empty($file->ImportedFileId) ? 'disabled' : '' }}>
                                            {{ $file->isShow ? 'Hide' : 'Show' }}
                                        </button>
                                    </form>

                                    <!-- Delete Button: opens confirmation modal -->
                                    <form action="{{ route('statistics.destroy', $file->upload_id) }}" method="POST" class="d-inline">
                                        @csrf 
                                        @method('DELETE')
                                        <button type="button"
                                                class="btn-delete btn btn-sm"
                                                style="background-color: #dc3545; color: white; border: none; font-weight: 500;">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <div>
                                        <strong>No files found.</strong>
                                        <div class="text-muted mt-2">No files match the selected filters.</div>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <!-- Mobile Card Layout (hidden on desktop) -->
            <div class="mobile-maintenance d-none">
                @forelse($files as $file)
                    <div class="maintenance-card">
                        <div class="maintenance-card-header">
                            <h6 class="maintenance-card-filename">{{ $file->file_name }}</h6>
                            <span class="maintenance-card-status">
                                @if($file->isShow) Active @else Hidden @endif
                            </span>
                        </div>
                        
                        <div class="maintenance-card-body">
                            <div class="maintenance-card-field">
                                <span class="maintenance-card-label">School Year:</span>
                                <span class="maintenance-card-value">{{ $file->school_year ?? 'N/A' }}</span>
                            </div>
                            <div class="maintenance-card-field">
                                <span class="maintenance-card-label">Campus:</span>
                                <span class="maintenance-card-value">{{ $file->campus_name ?? 'N/A' }}</span>
                            </div>
                            <div class="maintenance-card-field">
                                <span class="maintenance-card-label">Uploader:</span>
                                <span class="maintenance-card-value">{{ $file->uploader_name ?? 'N/A' }}</span>
                            </div>
                            <div class="maintenance-card-field">
                                <span class="maintenance-card-label">Upload Date:</span>
                                <span class="maintenance-card-value">{{ $file->upload_date }}</span>
                            </div>
                        </div>
                        
                        <div class="maintenance-card-actions">
                            <!-- View Button -->
                            <button type="button"
                                    class="btn-view btn btn-sm"
                                    style="background-color: #20c997; color: white; border: none; font-weight: 500;"
                                    data-url="{{ route('statistics.show', $file->upload_id) }}">
                                View
                            </button>

                            <!-- Update Button -->
                            <button type="button"
                                    class="btn-update btn btn-sm"
                                    style="background-color: #fd7e14; color: white; border: none; font-weight: 500;"
                                    data-upload-id="{{ $file->upload_id ?? '' }}"
                                    data-campus-id="{{ $file->campus_id ?? '' }}"
                                    data-school-year-id="{{ $file->school_year_id ?? '' }}"
                                    data-semester-id="{{ $file->semester_id ?? '' }}"
                                    data-data-type="{{ $file->data_type ?? '' }}"
                                    data-year-level-id="{{ $file->year_level_id ?? '' }}"
                                    data-file-name="{{ $file->file_name ?? 'Unknown File' }}">
                                Update
                            </button>

                            <!-- Show/Hide Button -->
                            <form action="{{ !empty($file->ImportedFileId) ? route('enrollmentdata.toggleShow', $file->ImportedFileId) : '#' }}" method="POST" style="display: inline;">
                                @csrf
                                <button type="submit" class="btn btn-sm {{ $file->isShow ? 'btn-warning' : 'btn-success' }}" {{ empty($file->ImportedFileId) ? 'disabled' : '' }}>
                                    {{ $file->isShow ? 'Hide' : 'Show' }}
                                </button>
                            </form>

                            <!-- Delete Button -->
                            <form action="{{ route('statistics.destroy', $file->upload_id) }}" method="POST" style="display: inline;">
                                @csrf 
                                @method('DELETE')
                                <button type="button"
                                        class="btn-delete btn btn-sm"
                                        style="background-color: #dc3545; color: white; border: none; font-weight: 500;">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="maintenance-card">
                        <div class="text-center py-4">
                            <strong>No files found.</strong>
                            <div class="text-muted mt-2">No files match the selected filters.</div>
                        </div>
                    </div>
                @endforelse
            </div>
            
            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-3">
                <div class="pagination-wrapper">
                    {{ $files->appends(request()->except('page'))->links('pagination.custom') }}
                </div>
            </div>
        </div>
    </div>
</div>

<!-- View Modal (AJAX content) -->
<div class="modal fade" id="viewModal" tabindex="-1" aria-labelledby="viewModalLabel" aria-hidden="true" style="z-index: 200000 !important;">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <!-- AJAX content will be injected here -->
    </div>
  </div>
</div>

<!-- Validation Modal -->
<div class="modal fade" id="validationModal" tabindex="-1" aria-labelledby="validationModalLabel" aria-hidden="true" style="z-index: 100012 !important;">
    <div class="modal-dialog modal-xl" style="z-index: 100013 !important;">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="validationModalLabel">Data Validation Report</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="validationContent">
                <div class="text-center">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading validation data...</span>
                    </div>
                    <p class="mt-2">Validating data accuracy...</p>
                </div>
            </div>
            <div class="modal-footer">
                <div class="btn-group" role="group" aria-label="Diagnostic Tools">
                    <button type="button" class="btn btn-info btn-sm" onclick="debugProgramMatching()" id="debugBtn">
                        <i class="fas fa-search"></i> Debug Matching
                    </button>
                    <button type="button" class="btn btn-warning btn-sm" onclick="analyzeFileProcessing()" id="analyzeBtn">
                        <i class="fas fa-microscope"></i> Deep Analysis
                    </button>
                    <button type="button" class="btn btn-success btn-sm" onclick="isolateData()" id="isolateBtn">
                        <i class="fas fa-filter"></i> Isolate Data
                    </button>
                    <button type="button" class="btn btn-danger btn-sm" onclick="fixContamination()" id="fixBtn">
                        <i class="fas fa-tools"></i> Fix Data
                    </button>
                </div>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Update Modal -->
<div class="modal fade" id="updateModal" tabindex="-1" aria-labelledby="updateModalLabel" aria-hidden="true" style="z-index: 400000 !important;">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="updateModalLabel">Update File Data</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      
      <!-- Error display section within the modal -->
      <div id="updateModalErrors" class="alert alert-danger mx-3 mt-3" style="display: none;">
        <h6><i class="fas fa-exclamation-triangle"></i> Validation Errors:</h6>
        <ul id="updateErrorList" class="mb-0"></ul>
      </div>
      
      <div class="modal-body">
        <form id="updateForm" method="POST" enctype="multipart/form-data">
          @csrf
          @method('PUT')
          <input type="hidden" name="upload_id" id="update_upload_id" value="{{ old('upload_id') }}">
          <input type="hidden" name="file_name" id="update_file_name" value="{{ old('file_name') }}">
          
          <div class="row">
            <div class="col-md-6 mb-3">
              <label for="update_excel_file" class="form-label">Select New Excel File</label>
              <div class="mb-2">
                <small class="text-muted">Current file: <span id="currentFileName" class="fw-bold">Unknown</span></small>
              </div>
              <div class="mb-3">
                <input type="file" name="excel_file" id="update_excel_file" class="form-control" required accept=".xlsx,.xls,.csv" />
              </div>
              <small class="text-muted">Accepted formats: .xlsx, .xls, .csv (Max: 10MB)</small>
            </div>

            <div class="col-md-6 mb-3">
              <label for="update_data_type" class="form-label">Data Type</label>
              <select name="data_type" id="update_data_type" class="form-select" required disabled>
                <option value="">Select Data Type</option>
                <option value="enrollment">Enrollment</option>
                <option value="graduation">Graduation</option>
                <option value="gender">Gender Distribution</option>
              </select>
            </div>

            <div class="col-md-6 mb-3">
              <label for="update_campus_id" class="form-label">Campus</label>
              <select name="campus_id" id="update_campus_id" class="form-select" required disabled>
                <option value="">Select Campus</option>
                @foreach(\App\Models\Campus::all() as $campus)
                  <option value="{{ $campus->campus_id }}">{{ $campus->campus_name }}</option>
                @endforeach
              </select>
            </div>

            <div class="col-md-6 mb-3">
              <label for="update_year_level_id" class="form-label">Year Level</label>
              <select name="year_level_id" id="update_year_level_id" class="form-select" required disabled>
                <option value="">Select Year Level</option>
                @foreach(\App\Models\YearLevel::all() as $yearLevel)
                  <option value="{{ $yearLevel->year_level_id }}">{{ $yearLevel->year_level }}</option>
                @endforeach
              </select>
            </div>

            <div class="col-md-6 mb-3">
              <label for="update_school_year_id" class="form-label">School Year</label>
              <select name="school_year_id" id="update_school_year_id" class="form-select" required disabled>
                <option value="">Select School Year</option>
                @foreach(\App\Models\SchoolYear::all() as $sy)
                  <option value="{{ $sy->school_year_id }}">{{ $sy->school_year }}</option>
                @endforeach
              </select>
            </div>

            <div class="col-md-6 mb-3">
              <label for="update_semester_id" class="form-label">Semester</label>
              <select name="semester_id" id="update_semester_id" class="form-select" required disabled>
                <option value="">Select Semester</option>
                @foreach(\App\Models\Semester::all() as $semester)
                  <option value="{{ $semester->semester_id }}">{{ $semester->semester_type }}</option>
                @endforeach
              </select>
            </div>
          </div>

          <div class="row">
            <div class="col-12">
              <div class="alert alert-info">
                <i class="fas fa-info-circle"></i>
                <strong>Note:</strong> Only the file will be updated. All other parameters (Campus, School Year, etc.) will remain the same.
              </div>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" form="updateForm" class="btn btn-primary" id="updateSubmitBtn">Update</button>
      </div>
    </div>
  </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true" style="z-index: 300000 !important;">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
         <h5 class="modal-title">Confirm Delete</h5>
         <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
         Are you sure you want to delete this file and all its related data?
         <br><small class="text-muted">This will delete:
         <ul class="text-muted mt-2">
           <li>The uploaded file record</li>
           <li>The associated imported file record</li>
           <li>All enrollment records from this file</li>
         </ul>
         This action cannot be undone.</small>
      </div>
      <div class="modal-footer">
         <button type="button" id="confirmDelete" class="btn btn-danger">Delete</button>
         <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
      </div>
    </div>
  </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    // Show session-based notification modal (simplified)
    const notificationModal = document.getElementById('notificationModal');
    if (notificationModal) {
        const modal = new bootstrap.Modal(notificationModal);
        setTimeout(() => {
            modal.show();
        }, 200); // slight delay to ensure DOM is ready
        // No auto-hide - let admin close it manually to read errors
    }
    const cleanupStuckBackdrops = () => {
        // Only remove backdrops that don't have a corresponding visible modal
        const backdrops = document.querySelectorAll('.modal-backdrop');
        const visibleModals = document.querySelectorAll('.modal.show');
        
        if (visibleModals.length === 0) {
            // No visible modals, safe to remove all backdrops
            backdrops.forEach(backdrop => backdrop.remove());
            document.body.classList.remove('modal-open');
            document.body.style.overflow = '';
            document.body.style.paddingRight = '';
        } else if (backdrops.length > visibleModals.length) {
            // More backdrops than visible modals, remove excess
            const excessBackdrops = Array.from(backdrops).slice(visibleModals.length);
            excessBackdrops.forEach(backdrop => backdrop.remove());
        }
    };
    
    // Only run cleanup on page load
    cleanupStuckBackdrops();

    // Run cleanup when View modal is hidden to fix stuck backdrops
    const viewModal = document.getElementById('viewModal');
    if (viewModal) {
        viewModal.addEventListener('hidden.bs.modal', cleanupStuckBackdrops);
    }
    
    // Data Accuracy Diagnostic Function
    window.runLatestUploadDiagnosis = function() {
        // Get the latest upload ID from the table
        const firstRow = document.querySelector('table tbody tr');
        if (!firstRow) {
            alert('No upload files found to analyze.');
            return;
        }
        
        // Extract upload ID from the first row (most recent upload)
        const uploadId = firstRow.querySelector('td:first-child').textContent.trim();
        
        // Open the detailed diagnosis in a new tab
        window.open(`/schema-diagnosis/${uploadId}`, '_blank');
    };
    
    // Submit filter form on dropdown change (like logs.blade.php)
    document.getElementById('filterSchoolYear').addEventListener('change', function() {
        document.getElementById('filterForm').submit();
    });
    document.getElementById('filterCampus').addEventListener('change', function() {
        document.getElementById('filterForm').submit();
    });

    // Show simple notifications without modals
    @if(session('success'))
        setTimeout(() => {
            // Create a simple toast notification instead of modal
            const toast = document.createElement('div');
            toast.className = 'alert alert-success alert-dismissible position-fixed';
            toast.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
            toast.innerHTML = `
                <strong>Success!</strong> {{ session('success') }}
                <button type="button" class="btn-close" onclick="this.parentElement.remove()"></button>
            `;
            document.body.appendChild(toast);
            
            // Auto-remove after 5 seconds
            setTimeout(() => {
                if (toast.parentElement) {
                    toast.remove();
                }
            }, 5000);
        }, 100);
    @elseif(session('error'))
        setTimeout(() => {
            const toast = document.createElement('div');
            toast.className = 'alert alert-danger alert-dismissible position-fixed';
            toast.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
            toast.innerHTML = `
                <strong>Error!</strong> {{ session('error') }}
                <button type="button" class="btn-close" onclick="this.parentElement.remove()"></button>
            `;
            document.body.appendChild(toast);
            
            setTimeout(() => {
                if (toast.parentElement) {
                    toast.remove();
                }
            }, 5000);
        }, 100);
    @endif

    // AJAX View button
    document.querySelectorAll('.btn-view').forEach(button => {
        button.addEventListener('click', e => {
            e.preventDefault();
            const viewModal = document.getElementById('viewModal');
            // Show loading spinner instantly
            viewModal.querySelector('.modal-content').innerHTML = `
                <div class="modal-header">
                    <h5 class="modal-title">Loading...</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-2">Fetching file details...</p>
                </div>
            `;
            const modalInstance = new bootstrap.Modal(viewModal, {
                backdrop: true,
                keyboard: true
            });
            modalInstance.show();
            // Fetch AJAX content
            fetch(button.dataset.url, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin'
            })
            .then(res => res.text())
            .then(html => {
                viewModal.querySelector('.modal-content').innerHTML = html;
            })
            .catch(error => {
                viewModal.querySelector('.modal-content').innerHTML = `
                    <div class="modal-header">
                        <h5 class="modal-title">Error</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="alert alert-danger">Failed to load file details. Please try again.</div>
                    </div>
                `;
                console.error(error);
            });
        });
    });

    // Validation button
    document.querySelectorAll('.btn-validate').forEach(button => {
        button.addEventListener('click', e => {
            e.preventDefault();
            
            const validationModal = document.getElementById('validationModal');
            const validationContent = document.getElementById('validationContent');
            
            // Show loading state
            validationContent.innerHTML = `
                <div class="text-center">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading validation data...</span>
                    </div>
                    <p class="mt-2">Validating data accuracy...</p>
                </div>
            `;
            
            // Ensure modal appears above sidebar
            validationModal.style.zIndex = '100016';
            
            const modalInstance = new bootstrap.Modal(validationModal, {
                backdrop: true,
                keyboard: true
            });
            modalInstance.show();

            // Fix backdrop z-index after modal is shown
            setTimeout(() => {
                const backdrop = document.querySelector('.modal-backdrop');
                if (backdrop) {
                    backdrop.style.zIndex = '100014';
                }
                validationModal.style.zIndex = '100016';
            }, 100);

            fetch(button.dataset.url, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin'
            })
            .then(res => res.json())
            .then(data => {
                let html = '<div class="row">';
                
                // File info
                html += '<div class="col-12 mb-3">';
                html += '<h6 class="text-primary">📄 File Information</h6>';
                html += `<p><strong>File:</strong> ${data.file_info.file_name}<br>`;
                html += `<strong>Template:</strong> ${data.file_info.template_name}</p>`;
                html += '</div>';
                
                // Stored data summary
                html += '<div class="col-md-6 mb-3">';
                html += '<h6 class="text-primary">💾 Stored Data Summary</h6>';
                html += `<p><strong>Records found:</strong> ${data.stored_data.length}</p>`;
                
                if (data.stored_data.length > 0) {
                    html += '<div class="table-responsive" style="max-height: 400px; overflow-y: auto;">';
                    html += '<table class="table table-sm table-bordered">';
                    
                    // Headers
                    const firstRecord = data.stored_data[0];
                    html += '<thead class="table-dark"><tr>';
                    Object.keys(firstRecord).forEach(key => {
                        html += `<th>${key.replace(/_/g, ' ').toUpperCase()}</th>`;
                    });
                    html += '</tr></thead><tbody>';
                    
                    // Data rows (limit to first 10 for display)
                    data.stored_data.slice(0, 10).forEach(record => {
                        html += '<tr>';
                        Object.values(record).forEach(value => {
                            html += `<td>${value || 'N/A'}</td>`;
                        });
                        html += '</tr>';
                    });
                    
                    if (data.stored_data.length > 10) {
                        html += `<tr><td colspan="${Object.keys(firstRecord).length}" class="text-center text-muted">... and ${data.stored_data.length - 10} more records</td></tr>`;
                    }
                    
                    html += '</tbody></table></div>';
                } else {
                    html += '<div class="alert alert-warning">No data records found for this file.</div>';
                }
                html += '</div>';
                
                // Discrepancies
                html += '<div class="col-md-6 mb-3">';
                html += '<h6 class="text-primary">⚠️ Potential Issues</h6>';
                
                if (data.discrepancies && data.discrepancies.length > 0) {
                    html += '<div class="alert alert-warning">';
                    html += `<strong>${data.discrepancies.length} issue(s) found:</strong><ul class="mb-0">`;
                    data.discrepancies.forEach(issue => {
                        html += `<li><strong>Row ${issue.row} (${issue.program}):</strong> ${issue.issues.join(', ')}</li>`;
                    });
                    html += '</ul></div>';
                } else {
                    html += '<div class="alert alert-success">No obvious data issues detected.</div>';
                }
                html += '</div>';
                
                html += '</div>';
                
                validationContent.innerHTML = html;
            })
            .catch(error => {
                console.error('Validation error:', error);
                validationContent.innerHTML = `
                    <div class="alert alert-danger">
                        <strong>Validation Error:</strong> Unable to validate data. Please try again.
                        <br><small>${error.message || 'Unknown error occurred'}</small>
                    </div>
                `;
            });
        });
    });

    // Update button functionality (modified for form submission like upload-statistics)
    document.querySelectorAll('.btn-update').forEach(button => {
        button.addEventListener('click', e => {
            e.preventDefault();
            
            // Get data from button attributes
            const uploadId = button.dataset.uploadId || '';
            const campusId = button.dataset.campusId || '';
            const schoolYearId = button.dataset.schoolYearId || '';
            const semesterId = button.dataset.semesterId || '';
            const dataType = button.dataset.dataType || '';
            const yearLevelId = button.dataset.yearLevelId || '';
            const fileName = button.dataset.fileName || 'Unknown File';
            
            // Set the form action to point to the update route
            const updateForm = document.getElementById('updateForm');
            updateForm.action = `/statistics/${uploadId}`;
            
            // Set the hidden upload_id field for error recovery
            document.getElementById('update_upload_id').value = uploadId;
            
            // Set the hidden file_name field for error recovery
            document.getElementById('update_file_name').value = fileName;
            
            // Display current file name
            const currentFileNameElement = document.getElementById('currentFileName');
            if (currentFileNameElement) {
                currentFileNameElement.textContent = fileName;
            }
            
            // Clear any previous errors
            const errorContainer = document.getElementById('updateModalErrors');
            if (errorContainer) {
                errorContainer.style.display = 'none';
            }
            
            // Clear the file input and add change listener for file name display
            const fileInputElement = document.getElementById('update_excel_file');
            fileInputElement.value = '';
            
            // Add or update file change listener to show selected file name
            fileInputElement.removeEventListener('change', handleFileChange);
            fileInputElement.addEventListener('change', handleFileChange);
            
            // Populate form with existing data (for display only since they're disabled)
            document.getElementById('update_data_type').value = dataType;
            document.getElementById('update_campus_id').value = campusId;
            document.getElementById('update_school_year_id').value = schoolYearId;
            document.getElementById('update_semester_id').value = semesterId;
            document.getElementById('update_year_level_id').value = yearLevelId;
            // The overlay already shows the current file name from above
            
            // Show the update modal
            const updateModal = new bootstrap.Modal(document.getElementById('updateModal'), {
                backdrop: true,
                keyboard: true
            });
            updateModal.show();
        });
    });

    // File change handler for update modal
    function handleFileChange(event) {
        // This is handled automatically by the native file input
        // The browser will show the selected file name instead of "No file chosen"
    }

    // Enhanced form validation for update modal
    const updateForm = document.getElementById('updateForm');
    if (updateForm) {
        updateForm.addEventListener('submit', function(e) {
            // Clear any previous error styling
            const formControls = updateForm.querySelectorAll('.form-control, .form-select');
            formControls.forEach(control => {
                control.classList.remove('is-invalid');
                const feedback = control.parentNode.querySelector('.invalid-feedback');
                if (feedback) feedback.remove();
            });
            
            let hasErrors = false;
            
            // Validate file input
            const fileInput = document.getElementById('update_excel_file');
            if (!fileInput.files.length) {
                showFieldError(fileInput, 'Please select an Excel file to upload.');
                hasErrors = true;
            } else {
                const file = fileInput.files[0];
                const allowedTypes = ['.xlsx', '.xls', '.csv'];
                const fileExtension = '.' + file.name.split('.').pop().toLowerCase();
                
                if (!allowedTypes.includes(fileExtension)) {
                    showFieldError(fileInput, 'Invalid file type. Please select .xlsx, .xls, or .csv file.');
                    hasErrors = true;
                }
                
                if (file.size > 10 * 1024 * 1024) { // 10MB
                    showFieldError(fileInput, 'File size must be less than 10MB.');
                    hasErrors = true;
                }
            }
            
            if (hasErrors) {
                e.preventDefault();
                
                // Show error container
                const errorContainer = document.getElementById('updateModalErrors');
                const errorList = document.getElementById('updateErrorList');
                if (errorContainer && errorList) {
                    errorList.innerHTML = '<li>Please fix the validation errors above.</li>';
                    errorContainer.style.display = 'block';
                    errorContainer.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                }
            }
        });
    }
    
    // Helper function to show field-specific errors
    function showFieldError(field, message) {
        field.classList.add('is-invalid');
        
        // Remove existing feedback
        const existingFeedback = field.parentNode.querySelector('.invalid-feedback');
        if (existingFeedback) existingFeedback.remove();
        
        // Add new feedback
        const feedback = document.createElement('div');
        feedback.className = 'invalid-feedback';
        feedback.textContent = message;
        field.parentNode.appendChild(feedback);
    }

    // Delete confirmation
    let deleteForm = null;
    let deleteModalInstance = null;

    // Initialize delete modal properly
    const deleteModalElement = document.getElementById('deleteModal');
    if (deleteModalElement) {
        deleteModalInstance = new bootstrap.Modal(deleteModalElement, {
            backdrop: 'static',
            keyboard: true
        });
    }

    // Handle delete button clicks in the table
    document.querySelector('table').addEventListener('click', function(e) {
        if (e.target && e.target.classList.contains('btn-delete')) {
            e.preventDefault();
            e.stopPropagation();
            
            deleteForm = e.target.closest('form');
            
            if (deleteModalInstance) {
                deleteModalInstance.show();
            }
        }
    });

    // Handle confirmation button click
    document.getElementById('confirmDelete').addEventListener('click', (e) => {
        e.preventDefault();
        
        console.log('Confirm delete clicked');
        console.log('deleteForm:', deleteForm);
        console.log('deleteModalInstance:', deleteModalInstance);
        
        if (deleteForm && deleteModalInstance) {
            console.log('About to hide modal and submit form');
            console.log('Form action:', deleteForm.action);
            console.log('Form method:', deleteForm.method);
            
            // Hide the modal first
            deleteModalInstance.hide();
            
            // Wait for modal to fully hide, then submit
            setTimeout(() => {
                console.log('Submitting form now');
                deleteForm.submit();
                deleteForm = null;
            }, 300);
        } else {
            console.log('Either deleteForm or deleteModalInstance is null');
        }
    });
    
    // Global variables to store current upload ID for diagnostic functions
    let currentUploadId = null;
    
    // Store upload ID when validation modal opens
    document.addEventListener('click', function(e) {
        if (e.target.closest('[data-url*="validate/file"]')) {
            const button = e.target.closest('[data-url*="validate/file"]');
            const url = button.dataset.url;
            const match = url.match(/validate\/file\/(\d+)/);
            if (match) {
                currentUploadId = match[1];
            }
        }
    });
    
    // Debug program matching function
    window.debugProgramMatching = function() {
        if (!currentUploadId) {
            alert('No upload ID available for debugging');
            return;
        }
        
        const debugBtn = document.getElementById('debugBtn');
        const originalText = debugBtn.innerHTML;
        debugBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Debugging...';
        debugBtn.disabled = true;
        
        fetch(`/admin/validate/debug/${currentUploadId}`, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            credentials: 'same-origin'
        })
        .then(res => res.json())
        .then(data => {
            let html = '<div class="debug-analysis">';
            html += '<h5 class="text-primary"><i class="fas fa-search"></i> Program Matching Debug Analysis</h5>';
            
            // Excel data summary
            if (data.excel_data && data.excel_data.file_found) {
                html += '<div class="alert alert-success mb-3">';
                html += `<strong>✅ Excel File Found:</strong> ${data.excel_data.file_path}<br>`;
                html += `<strong>Total Excel Rows:</strong> ${data.excel_data.total_rows}, <strong>Parsed Rows:</strong> ${data.excel_data.parsed_rows}`;
                html += '</div>';
                
                // Data comparison table
                if (data.data_comparison && data.data_comparison.length > 0) {
                    html += '<h6 class="text-warning"><i class="fas fa-balance-scale"></i> Excel vs Stored Data Comparison</h6>';
                    html += '<div class="table-responsive" style="max-height: 400px; overflow-y: auto;">';
                    html += '<table class="table table-sm table-striped table-bordered">';
                    html += '<thead class="table-dark">';
                    html += '<tr><th>Excel Program</th><th>Excel Count</th><th>Excel %</th><th>Stored Program</th><th>Stored Count</th><th>Stored %</th><th>Count Diff</th><th>% Diff</th></tr>';
                    html += '</thead><tbody>';
                    
                    data.data_comparison.forEach(comparison => {
                        const countDiffClass = comparison.count_difference !== 'N/A' && comparison.count_difference !== 'EXTRA RECORD' && Math.abs(comparison.count_difference) > 0 ? 'text-danger fw-bold' : '';
                        const percentDiffClass = comparison.percentage_difference !== 'N/A' && comparison.percentage_difference !== 'EXTRA RECORD' && Math.abs(comparison.percentage_difference) > 0.1 ? 'text-danger fw-bold' : '';
                        
                        html += '<tr>';
                        html += `<td>${comparison.excel_program}</td>`;
                        html += `<td>${comparison.excel_count}</td>`;
                        html += `<td>${comparison.excel_percentage}%</td>`;
                        html += `<td>${comparison.stored_program}</td>`;
                        html += `<td>${comparison.stored_count}</td>`;
                        html += `<td>${comparison.stored_percentage}%</td>`;
                        html += `<td class="${countDiffClass}">${comparison.count_difference}</td>`;
                        html += `<td class="${percentDiffClass}">${comparison.percentage_difference}</td>`;
                        html += '</tr>';
                    });
                    
                    html += '</tbody></table></div>';
                }
                
                // Program matching analysis
                if (data.program_matching_analysis && data.program_matching_analysis.length > 0) {
                    html += '<h6 class="text-info mt-4"><i class="fas fa-search-plus"></i> Program Name Matching Analysis</h6>';
                    html += '<div class="accordion" id="matchingAccordion">';
                    
                    data.program_matching_analysis.forEach((analysis, index) => {
                        const hasIssue = !analysis.has_exact_match || analysis.potential_matches.length === 0;
                        const cardClass = hasIssue ? 'border-danger' : 'border-success';
                        const headerClass = hasIssue ? 'bg-danger text-white' : 'bg-success text-white';
                        
                        html += `<div class="accordion-item ${cardClass}">`;
                        html += `<h2 class="accordion-header" id="heading${index}">`;
                        html += `<button class="accordion-button collapsed ${headerClass}" type="button" data-bs-toggle="collapse" data-bs-target="#collapse${index}">`;
                        html += `Row ${analysis.excel_row}: ${analysis.excel_program} `;
                        html += analysis.has_exact_match ? '✅' : '❌';
                        html += '</button></h2>';
                        html += `<div id="collapse${index}" class="accordion-collapse collapse" data-bs-parent="#matchingAccordion">`;
                        html += '<div class="accordion-body">';
                        
                        if (analysis.potential_matches.length > 0) {
                            html += '<strong>Potential Matches:</strong><ul>';
                            analysis.potential_matches.forEach(match => {
                                html += `<li>${match.db_program} (${match.similarity_percent}% similarity)</li>`;
                            });
                            html += '</ul>';
                        } else {
                            html += '<div class="alert alert-danger">No matching programs found in database!</div>';
                        }
                        
                        html += '</div></div></div>';
                    });
                    
                    html += '</div>';
                }
            } else {
                html += '<div class="alert alert-danger">❌ Original Excel file not found in storage</div>';
            }
            
            html += '</div>';
            
            document.getElementById('validationContent').innerHTML = html;
        })
        .catch(err => {
            console.error('Debug error:', err);
            document.getElementById('validationContent').innerHTML = '<div class="alert alert-danger">Debug analysis failed</div>';
        })
        .finally(() => {
            debugBtn.innerHTML = originalText;
            debugBtn.disabled = false;
        });
    };
    
    // Deep analysis function
    window.analyzeFileProcessing = function() {
        if (!currentUploadId) {
            alert('No upload ID available for analysis');
            return;
        }
        
        const analyzeBtn = document.getElementById('analyzeBtn');
        const originalText = analyzeBtn.innerHTML;
        analyzeBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Analyzing...';
        analyzeBtn.disabled = true;
        
        fetch(`/admin/validate/analyze/${currentUploadId}`, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            credentials: 'same-origin'
        })
        .then(res => res.json())
        .then(data => {
            let html = '<div class="analysis-report">';
            html += '<h5 class="text-primary"><i class="fas fa-microscope"></i> Deep File Processing Analysis</h5>';
            
            // Upload file info
            if (data.upload_file_record) {
                html += '<div class="card mb-3">';
                html += '<div class="card-header bg-primary text-white"><strong>Upload File Record</strong></div>';
                html += '<div class="card-body">';
                html += `<p><strong>ID:</strong> ${data.upload_file_record.Id}<br>`;
                html += `<strong>Filename:</strong> ${data.upload_file_record.Filename}<br>`;
                html += `<strong>Upload Date:</strong> ${data.upload_file_record.UploadDate}<br>`;
                html += `<strong>Status:</strong> ${data.upload_file_record.Status}</p>`;
                html += '</div></div>';
            }
            
            // Imported file info
            if (data.imported_file_record) {
                html += '<div class="card mb-3">';
                html += '<div class="card-header bg-info text-white"><strong>Imported File Record</strong></div>';
                html += '<div class="card-body">';
                html += `<p><strong>ID:</strong> ${data.imported_file_record.Id}<br>`;
                html += `<strong>Template ID:</strong> ${data.imported_file_record.TemplateId}</p>`;
                html += '</div></div>';
            }
            
            // Enrollment records
            if (data.enrollment_records && data.enrollment_records.length > 0) {
                html += '<div class="card mb-3">';
                html += '<div class="card-header bg-success text-white"><strong>Enrollment Records (${data.enrollment_records.length} found)</strong></div>';
                html += '<div class="card-body">';
                html += '<div class="table-responsive" style="max-height: 300px; overflow-y: auto;">';
                html += '<table class="table table-sm table-striped">';
                html += '<thead><tr><th>Program</th><th>Count</th><th>Percentage</th><th>Program ID</th></tr></thead><tbody>';
                
                data.enrollment_records.forEach(record => {
                    html += '<tr>';
                    html += `<td>${record.program_name || 'Unknown'}</td>`;
                    html += `<td>${record.EnrollmentCount}</td>`;
                    html += `<td>${record.EnrollmentPercentage}%</td>`;
                    html += `<td>${record.ProgramId}</td>`;
                    html += '</tr>';
                });
                
                html += '</tbody></table></div></div></div>';
            }
            
            // Similar imports
            if (data.similar_imports && data.similar_imports.length > 0) {
                html += '<div class="card mb-3">';
                html += '<div class="card-header bg-warning text-dark"><strong>Similar Import Files Found</strong></div>';
                html += '<div class="card-body">';
                html += '<p>Other imports with overlapping program data:</p><ul>';
                data.similar_imports.forEach(similar => {
                    html += `<li>Import ID ${similar.ImportedFileId}: ${similar.matching_programs} matching programs</li>`;
                });
                html += '</ul></div></div>';
            }
            
            // Issues
            if (data.potential_issues && data.potential_issues.length > 0) {
                html += '<div class="card mb-3">';
                html += '<div class="card-header bg-danger text-white"><strong>Potential Issues Detected</strong></div>';
                html += '<div class="card-body"><ul>';
                data.potential_issues.forEach(issue => {
                    html += `<li class="text-danger">${issue}</li>`;
                });
                html += '</ul></div></div>';
            }
            
            html += '</div>';
            
            document.getElementById('validationContent').innerHTML = html;
        })
        .catch(err => {
            console.error('Analysis error:', err);
            document.getElementById('validationContent').innerHTML = '<div class="alert alert-danger">Deep analysis failed</div>';
        })
        .finally(() => {
            analyzeBtn.innerHTML = originalText;
            analyzeBtn.disabled = false;
        });
    };
    
    // Data isolation function
    window.isolateData = function() {
        if (!currentUploadId) {
            alert('No upload ID available for data isolation');
            return;
        }
        
        const isolateBtn = document.getElementById('isolateBtn');
        const originalText = isolateBtn.innerHTML;
        isolateBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Isolating...';
        isolateBtn.disabled = true;
        
        fetch(`/admin/validate/isolate/${currentUploadId}`, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            credentials: 'same-origin'
        })
        .then(res => res.json())
        .then(data => {
            let html = '<div class="isolation-report">';
            html += '<h5 class="text-primary"><i class="fas fa-filter"></i> Data Isolation Analysis</h5>';
            
            // File info
            if (data.file_info) {
                html += '<div class="alert alert-info">';
                html += `<strong>Analyzing File:</strong> ${data.file_info.Filename}<br>`;
                html += `<strong>Imported File ID:</strong> ${data.file_info.imported_file_id}`;
                html += '</div>';
            }
            
            // Contamination summary
            if (data.contamination_summary) {
                const summary = data.contamination_summary;
                const isClean = summary.contaminated_records === 0;
                const alertClass = isClean ? 'alert-success' : 'alert-danger';
                
                html += `<div class="alert ${alertClass} mb-3">`;
                html += '<h6><i class="fas fa-chart-pie"></i> Contamination Summary</h6>';
                html += `<strong>Clean Records for This Import:</strong> ${summary.clean_records}<br>`;
                html += `<strong>Contaminated/Orphaned Records:</strong> ${summary.contaminated_records}<br>`;
                html += `<strong>Recommendation:</strong> ${summary.recommendation}`;
                html += '</div>';
            }
            
            // Clean isolated data
            if (data.isolated_data && data.isolated_data.length > 0) {
                html += '<div class="card mb-3">';
                html += `<div class="card-header bg-success text-white"><strong>✅ Clean Data for This Import (${data.isolated_count} records)</strong></div>`;
                html += '<div class="card-body">';
                html += `<p><strong>Total Enrollment:</strong> ${data.total_enrollment} students</p>`;
                html += '<div class="table-responsive" style="max-height: 300px; overflow-y: auto;">';
                html += '<table class="table table-sm table-striped table-bordered">';
                html += '<thead class="table-success"><tr><th>Program</th><th>Enrollment Count</th><th>Percentage</th><th>Import ID</th></tr></thead><tbody>';
                
                data.isolated_data.forEach(record => {
                    html += '<tr>';
                    html += `<td>${record.program_name}</td>`;
                    html += `<td class="fw-bold">${record.EnrollmentCount}</td>`;
                    html += `<td>${record.EnrollmentPercentage}%</td>`;
                    html += `<td><span class="badge bg-success">${record.ImportedFileId}</span></td>`;
                    html += '</tr>';
                });
                
                html += '</tbody></table></div></div></div>';
            }
            
            // Orphaned/contaminated data
            if (data.orphaned_records && data.orphaned_records.length > 0) {
                html += '<div class="card mb-3">';
                html += `<div class="card-header bg-danger text-white"><strong>⚠️ Contaminated Data from Other Imports (${data.orphaned_count} records)</strong></div>`;
                html += '<div class="card-body">';
                html += '<p class="text-danger">These records belong to the same programs but from different imports - this explains data inaccuracies!</p>';
                html += '<div class="table-responsive" style="max-height: 300px; overflow-y: auto;">';
                html += '<table class="table table-sm table-striped table-bordered">';
                html += '<thead class="table-danger"><tr><th>Program</th><th>Enrollment Count</th><th>Percentage</th><th>Import ID</th></tr></thead><tbody>';
                
                data.orphaned_records.forEach(record => {
                    html += '<tr>';
                    html += `<td>${record.program_name}</td>`;
                    html += `<td class="fw-bold text-danger">${record.EnrollmentCount}</td>`;
                    html += `<td>${record.EnrollmentPercentage}%</td>`;
                    html += `<td><span class="badge bg-danger">${record.ImportedFileId}</span></td>`;
                    html += '</tr>';
                });
                
                html += '</tbody></table></div>';
                
                if (data.orphaned_count > 0) {
                    html += '<div class="alert alert-warning mt-3">';
                    html += '<h6><i class="fas fa-exclamation-triangle"></i> Data Contamination Detected!</h6>';
                    html += '<p>Your file\'s data is being mixed with data from other imports. This is why the numbers don\'t match your Excel file.</p>';
                    html += '<p><strong>Solution:</strong> The system needs to be configured to properly isolate data by import file ID.</p>';
                    html += '</div>';
                }
                
                html += '</div></div>';
            }
            
            html += '</div>';
            
            document.getElementById('validationContent').innerHTML = html;
        })
        .catch(err => {
            console.error('Isolation error:', err);
            document.getElementById('validationContent').innerHTML = '<div class="alert alert-danger">Data isolation failed</div>';
        })
        .finally(() => {
            isolateBtn.innerHTML = originalText;
            isolateBtn.disabled = false;
        });
    };
    
    // Fix data contamination function
    window.fixContamination = function() {
        if (!currentUploadId) {
            alert('No upload ID available for data fix');
            return;
        }
        
        if (!confirm('This will remove duplicate/orphaned records from other imports that are contaminating your data. This action cannot be undone. Continue?')) {
            return;
        }
        
        const fixBtn = document.getElementById('fixBtn');
        const originalText = fixBtn.innerHTML;
        fixBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Fixing...';
        fixBtn.disabled = true;
        
        fetch(`/admin/validate/fix/${currentUploadId}`, {
            method: 'POST',
            headers: { 
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            credentials: 'same-origin'
        })
        .then(res => res.json())
        .then(data => {
            let html = '<div class="fix-report">';
            html += '<h5 class="text-primary"><i class="fas fa-tools"></i> Data Contamination Fix Results</h5>';
            
            if (data.success) {
                // File info
                if (data.file_info) {
                    html += '<div class="alert alert-info">';
                    html += `<strong>Fixed File:</strong> ${data.file_info.Filename}<br>`;
                    html += `<strong>Import ID:</strong> ${data.file_info.imported_file_id}`;
                    html += '</div>';
                }
                
                // Actions taken
                if (data.actions_taken && data.actions_taken.length > 0) {
                    html += '<div class="card mb-3">';
                    html += '<div class="card-header bg-success text-white"><strong>✅ Actions Completed</strong></div>';
                    html += '<div class="card-body"><ul>';
                    data.actions_taken.forEach(action => {
                        html += `<li class="text-success">${action}</li>`;
                    });
                    html += '</ul></div></div>';
                }
                
                // Before/After comparison
                if (data.before_counts && data.after_counts) {
                    html += '<div class="card mb-3">';
                    html += '<div class="card-header bg-info text-white"><strong>📊 Before vs After</strong></div>';
                    html += '<div class="card-body">';
                    html += '<div class="row">';
                    
                    html += '<div class="col-md-6">';
                    html += '<h6 class="text-danger">Before Fix:</h6>';
                    html += `<ul>`;
                    html += `<li>Total Enrollment Records: ${data.before_counts.total_enrollment_records}</li>`;
                    html += `<li>Records for This Import: ${data.before_counts.records_for_this_import}</li>`;
                    html += `<li>Duplicate Program Records: ${data.before_counts.duplicate_program_records}</li>`;
                    html += `</ul>`;
                    html += '</div>';
                    
                    html += '<div class="col-md-6">';
                    html += '<h6 class="text-success">After Fix:</h6>';
                    html += `<ul>`;
                    html += `<li>Total Enrollment Records: ${data.after_counts.total_enrollment_records}</li>`;
                    html += `<li>Records for This Import: ${data.after_counts.records_for_this_import}</li>`;
                    html += `<li>Duplicate Program Records: ${data.after_counts.duplicate_program_records}</li>`;
                    html += `</ul>`;
                    html += '</div>';
                    
                    html += '</div></div></div>';
                }
                
                // Summary
                if (data.summary) {
                    const improved = data.summary.data_integrity_improved;
                    const alertClass = improved ? 'alert-success' : 'alert-info';
                    const icon = improved ? '🎉' : 'ℹ️';
                    
                    html += `<div class="alert ${alertClass}">`;
                    html += `<h6>${icon} Fix Summary</h6>`;
                    html += `<strong>Records Removed:</strong> ${data.summary.total_records_removed}<br>`;
                    html += `<strong>Duplicate Programs Fixed:</strong> ${data.summary.duplicate_programs_fixed}<br>`;
                    html += `<strong>Data Integrity:</strong> ${improved ? 'IMPROVED ✅' : 'Already Clean ✅'}`;
                    html += '</div>';
                    
                    if (improved) {
                        html += '<div class="alert alert-warning">';
                        html += '<h6><i class="fas fa-refresh"></i> Next Steps</h6>';
                        html += '<p>Data contamination has been fixed! You should now see the correct numbers that match your Excel file.</p>';
                        html += '<p><strong>Recommendation:</strong> Refresh the dashboard/statistics pages to see the corrected data.</p>';
                        html += '</div>';
                    }
                }
                
            } else {
                html += '<div class="alert alert-danger">';
                html += '<h6>❌ Fix Failed</h6>';
                html += `<p>Error: ${data.error}</p>`;
                html += '</div>';
            }
            
            html += '</div>';
            
            document.getElementById('validationContent').innerHTML = html;
        })
        .catch(err => {
            console.error('Fix error:', err);
            document.getElementById('validationContent').innerHTML = '<div class="alert alert-danger">Data fix failed</div>';
        })
        .finally(() => {
            fixBtn.innerHTML = originalText;
            fixBtn.disabled = false;
        });
    };
    
    // System-wide duplicate analysis function
    window.analyzeSystemDuplicates = function() {
        const modal = new bootstrap.Modal(document.getElementById('validationModal'));
        const content = document.getElementById('validationContent');
        
        // Show modal with loading state
        content.innerHTML = `
            <div class="text-center">
                <i class="fas fa-spinner fa-spin fa-2x text-primary"></i>
                <p class="mt-3">Analyzing system for duplicate combinations...</p>
            </div>
        `;
        
        document.getElementById('validationModalLabel').textContent = 'System Duplicate Analysis';
        modal.show();
        
        fetch('/admin/analyze-duplicates', {
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            credentials: 'same-origin'
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                let html = `
                    <div class="duplicate-analysis">
                        <h5 class="text-primary mb-3">
                            <i class="fas fa-copy"></i> System Duplicate Analysis Results
                        </h5>
                `;
                
                if (data.duplicates.length === 0) {
                    html += `
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle"></i> 
                            <strong>Great!</strong> No duplicate School Year + Campus + Semester combinations found.
                            Your system has clean, non-overlapping data.
                        </div>
                    `;
                } else {
                    html += `
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle"></i> 
                            <strong>Found ${data.total_duplicate_combinations} duplicate combinations</strong> with ${data.total_duplicate_files} total files.
                        </div>
                        
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>School Year</th>
                                        <th>Campus</th>
                                        <th>Semester</th>
                                        <th>File Count</th>
                                        <th>Files</th>
                                    </tr>
                                </thead>
                                <tbody>
                    `;
                    
                    data.duplicates.forEach(dup => {
                        html += `
                            <tr>
                                <td><strong>${dup.school_year}</strong></td>
                                <td>${dup.campus_name}</td>
                                <td>${dup.semester_type}</td>
                                <td><span class="badge bg-warning">${dup.file_count} files</span></td>
                                <td><small>${dup.files}</small></td>
                            </tr>
                        `;
                    });
                    
                    html += `
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="alert alert-info mt-3">
                            <h6><i class="fas fa-lightbulb"></i> Recommendations:</h6>
                            <ul class="mb-0">
                                <li>Review the duplicate combinations above to ensure they are intentional</li>
                                <li>Consider whether multiple files for the same combination represent different data types or time periods</li>
                                <li>Use the validation tools to check for data contamination between imports</li>
                                <li>Delete unnecessary duplicate files to maintain data integrity</li>
                            </ul>
                        </div>
                    `;
                }
                
                html += '</div>';
                content.innerHTML = html;
            } else {
                content.innerHTML = `
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle"></i> 
                        Failed to analyze duplicates: ${data.error || 'Unknown error'}
                    </div>
                `;
            }
        })
        .catch(error => {
            console.error('Duplicate analysis error:', error);
            content.innerHTML = `
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i> 
                    An error occurred while analyzing duplicates.
                </div>
            `;
        });
    };
});
</script>
@endpush

@push('styles')
<style>
    @media (max-width: 768px) {
        .filter-form {
            flex-direction: column;
            gap: 1rem;
        }
        .filter-form .col-md-4 {
            width: 100%;
            margin-bottom: 0.5rem;
        }
        .action-buttons .btn {
            margin-bottom: 0.5rem;
        }
        .table td, .table th {
            white-space: nowrap;
            min-width: 120px;
        }
    }
    
    /* Modal z-index fixes - ensure modals appear above sidebar */
    #viewModal {
        z-index: 100015 !important;
    }
    #validationModal {
        z-index: 100016 !important;
    }
    #deleteModal {
        z-index: 100017 !important;
    }
    .modal-backdrop {
        z-index: 100014 !important;
    }
    .modal-backdrop.show {
        z-index: 100014 !important;
    }
    
    /* Ensure modal dialogs are properly positioned */
    .modal-dialog {
        z-index: inherit !important;
        position: relative;
    }
    
    /* Prevent body scroll when modal is open */
    body.modal-open {
        overflow: hidden;
    }
    
    /* Force remove any stuck modal backdrops */
    .modal-backdrop.fade {
        transition: opacity 0.15s linear;
    }
    
    /* Ensure backdrops are removed properly */
    body:not(.modal-open) .modal-backdrop {
        display: none !important;
    }
</style>
@endpush
