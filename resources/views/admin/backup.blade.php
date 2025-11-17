@extends('layouts.app')

@section('content')
<style>
    /* Dark mode styles for backup page */
    [data-theme="dark"] .container {
        background-color: transparent !important;
        color: #ffffff !important;
    }
    
    [data-theme="dark"] h2 {
        color: #ffffff !important;
    }
    
    [data-theme="dark"] .form-label {
        color: #ffffff !important;
    }
    
    [data-theme="dark"] .alert-success {
        background-color: #155724 !important;
        border-color: #28a745 !important;
        color: #ffffff !important;
    }
    
    /* File input styling for dark mode */
    [data-theme="dark"] .form-control[type="file"] {
        background-color: #3d3d3d !important;
        border-color: #555555 !important;
        color: #ffffff !important;
    }
    
    [data-theme="dark"] .form-control[type="file"]::-webkit-file-upload-button {
        background-color: #6c757d !important;
        border-color: #6c757d !important;
        color: #ffffff !important;
        border: 1px solid #6c757d !important;
        padding: 0.375rem 0.75rem !important;
        margin-right: 0.75rem !important;
        border-radius: 0.25rem !important;
    }
    
    [data-theme="dark"] .form-control[type="file"]::-webkit-file-upload-button:hover {
        background-color: #5a6268 !important;
        border-color: #545b62 !important;
    }
    
    /* Firefox file input button */
    [data-theme="dark"] .form-control[type="file"]::file-selector-button {
        background-color: #6c757d !important;
        border-color: #6c757d !important;
        color: #ffffff !important;
        border: 1px solid #6c757d !important;
        padding: 0.375rem 0.75rem !important;
        margin-right: 0.75rem !important;
        border-radius: 0.25rem !important;
    }
    
    [data-theme="dark"] .form-control[type="file"]::file-selector-button:hover {
        background-color: #5a6268 !important;
        border-color: #545b62 !important;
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
        
        .container {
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
        .container {
            padding: 10px !important;
            margin-top: 20px !important;
        }
        
        .card {
            margin-bottom: 15px;
        }
        
        .btn {
            font-size: 12px;
            padding: 8px 12px;
        }
        
        h2 {
            font-size: 1.5rem;
        }
        
        .form-label {
            font-size: 14px;
        }
    }
    
    @media (max-width: 480px) {
        .container {
            padding: 5px !important;
        }
        
        .btn {
            font-size: 11px;
            padding: 6px 10px;
        }
        
        h2 {
            font-size: 1.25rem;
        }
        
        .card-body {
            padding: 15px;
        }
    }
</style>

<div class="container mt-5">
    <h2>Database Backup & Restore</h2>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <div class="card mb-4">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.backup.download') }}">
                @csrf
                <button type="submit" class="btn btn-primary">
                    <i class="bx bx-cloud-download"></i> Download Backup
                </button>
            </form>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.backup.restore') }}" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label for="backup_file" class="form-label">Restore from Backup File (.sql/.sqlite):</label>
                    <input type="file" class="form-control" id="backup_file" name="backup_file" required>
                </div>
                <button type="submit" class="btn btn-danger">
                    <i class="bx bx-cloud-upload"></i> Restore Database
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
