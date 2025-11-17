{{-- programs.blade.php - Program Management View --}}
@extends('layouts.app')

@section('content')
<style>
    /* Sortable header styling (copied from logs/campuses) */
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
    .sortable-header.active {
        background: #343a40 !important;
        color: white !important;
        box-shadow: none;
        border: 1px solid #454d55;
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
    /* Clean Search Bar Styling */
    .search-container {
        position: relative;
    }
    
    .search-input {
        border-radius: 20px !important;
        border: 1px solid #e4e6ea !important;
        background: #f0f2f5 !important;
        padding: 8px 16px !important;
        font-size: 15px !important;
        transition: all 0.2s ease !important;
        box-shadow: none !important;
    }
    
    .search-input:focus {
        border-color: #1877f2 !important;
        background: #ffffff !important;
        box-shadow: 0 0 0 2px rgba(24, 119, 242, 0.2) !important;
        outline: none !important;
    }
    
    .clear-btn {
        position: absolute;
        right: 8px;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        color: #666;
        cursor: pointer;
        padding: 0;
        width: 20px;
        height: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        transition: all 0.2s ease;
    }
    
    .clear-btn:hover {
        background: #e4e6ea;
        color: #000;
    }

    /* Fix pagination styling (copied from logs.blade.php) */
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
        color: #212529 !important; /* black for numbers, not blue */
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
    .pagination-wrapper .page-link[rel="prev"],
    .pagination-wrapper .page-link[rel="next"] {
        padding: 0.375rem 0.5rem;
        min-width: 38px;
        font-size: 1rem;
    }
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
        background-color: #007bff !important;
        border-color: #007bff !important;
        color: #fff !important;
    }
    .pagination-wrapper .page-item.disabled .page-link {
        color: #6c757d !important;
        background-color: #fff !important;
        border-color: #dee2e6 !important;
        cursor: not-allowed;
        opacity: 0.5;
    }
    
    /* Duplicate warning styling */
    .text-danger.small {
        animation: fadeIn 0.3s ease-in;
        font-weight: 500;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-5px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    /* Loading state for submit buttons */
    .btn:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }
    
    /* Success validation styling */
    .is-valid {
        border-color: #28a745 !important;
        background-color: #f8fff9 !important;
    }
    
    .is-valid:focus {
        border-color: #28a745 !important;
        box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25) !important;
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
            font-size: 12px;
        }
        
        .table-responsive {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }
        
        /* Hide less important columns on mobile */
        .table th.mobile-hide,
        .table td.mobile-hide {
            display: none;
        }
        
        /* Make action buttons smaller */
        .table .btn {
            font-size: 10px;
            padding: 4px 8px;
            margin: 1px;
        }
        
        /* Stack action buttons vertically on very small screens */
        .action-buttons {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }
        
        .modal-dialog {
            margin: 10px;
            max-width: calc(100% - 20px);
        }
        
        .search-input {
            font-size: 14px !important;
        }
        
        .pagination-wrapper .page-link {
            padding: 0.25rem 0.5rem;
            font-size: 0.75rem;
            min-width: 30px;
            height: 30px;
        }
    }
    
    @media (max-width: 480px) {
        .container-fluid {
            padding: 5px !important;
        }
        
        .btn {
            font-size: 11px;
            padding: 4px 8px;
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
</style>
<div class="container-fluid px-4 py-4">
    <!-- Instructions Card -->
    <div class="card mb-4 border-info shadow-sm">
        <div class="card-body bg-light">
            <h5 class="card-title text-info"><i class="fas fa-info-circle"></i> Program Management Instructions</h5>
            <ul class="mb-0">
                <li>View, add, edit, or delete program records using the buttons provided.</li>
                <li>Click <strong>Add Program</strong> to create a new entry. Enter the program name and description.</li>
                <li>Use the <strong>Edit</strong> button to update a program, or <strong>Delete</strong> to remove it.</li>
                <li>Use the search bar to quickly find programs by name.</li>
                <li>If you need help, contact your system administrator or refer to the documentation.</li>
            </ul>
        </div>
    </div>
    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white text-center">
            <h5 class="mb-0">Program Management</h5>
        </div>
        <div class="card-body">
            <div class="d-flex justify-content-between mb-3">
                <!-- Server-side Search Input -->
                <form method="GET" action="{{ route('management.programs.index') }}" class="input-group search-container" style="max-width: 400px;">
                    <input type="text" name="q" id="programSearch" class="form-control search-input" placeholder="Search programs..." value="{{ $search ?? '' }}">
                    @if(!empty($search))
                        <button type="submit" name="q" value="" class="btn clear-btn" title="Clear">&times;</button>
                    @endif
                </form>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">Add Program</button>
            </div>

            <!-- Search Results Info -->
            <div class="mb-2">
                <small class="text-muted">
                    Showing <span id="visibleCount">{{ count($programs) }}</span> of <span id="totalCount">{{ count($programs) }}</span> programs
                </small>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover" style="min-width: 600px;">
                    <thead class="table-dark">
                        <tr>
                            <th class="sortable-header {{ (isset($column) && $column == 'Name') ? 'active' : '' }} {{ (isset($direction) && $direction == 'asc' && isset($column) && $column == 'Name') ? 'sort-asc' : ((isset($direction) && $direction == 'desc' && isset($column) && $column == 'Name') ? 'sort-desc' : '') }}" style="position:relative; cursor:pointer;">
                                @php
                                    $nextDirection = (isset($direction) && $direction == 'asc') ? 'desc' : 'asc';
                                    $sortUrl = request()->fullUrlWithQuery(['sort_column' => 'Name', 'sort_direction' => $nextDirection]);
                                @endphp
                                <a href="{{ $sortUrl }}" style="color:inherit; text-decoration:none; display:block;">
                                    <span class="header-content">
                                        Program Name
                                        <span class="sort-icon-container">
                                            <span class="sort-arrows">
                                                <span class="sort-arrow up"></span>
                                                <span class="sort-arrow down"></span>
                                            </span>
                                        </span>
                                    </span>
                                </a>
                            </th>
                            <th class="mobile-hide">Description</th>
                            <th style="text-align: center;">Status</th>
                            <th style="text-align: center;">Action</th>
                        </tr>
                    </thead>
                    <tbody id="programsTableBody">
                        @foreach($programs as $program)
                        <tr>
                            <td>{{ $program->Name }}</td>
                            <td class="mobile-hide">{{ $program->Description ?? 'N/A' }}</td>
                            <td style="text-align: center;">
                                <span class="badge {{ $program->IsActive ? 'bg-success' : 'bg-danger' }}">
                                    {{ $program->IsActive ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="d-flex justify-content-center gap-2">
                                <button type="button"
                                    class="btn btn-warning btn-sm edit-btn"
                                    data-id="{{ $program->Id }}"
                                    data-name="{{ $program->Name }}"
                                    data-description="{{ $program->Description }}"
                                    data-active="{{ $program->IsActive }}">
                                    Edit
                                </button>
                                <button type="button"
                                    class="btn btn-danger btn-sm"
                                    data-bs-toggle="modal"
                                    data-bs-target="#deleteModal"
                                    data-id="{{ $program->Id }}"
                                    data-name="{{ $program->Name }}">
                                    Delete
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <!-- AJAX Pagination Links -->
                <div class="d-flex justify-content-center mt-3">
                    <div class="pagination-wrapper" id="bladePagination">
                        {{ $programs->appends(request()->except('page'))->links('pagination.custom') }}
                    </div>
                    <div id="programsPagination" class="pagination-wrapper d-flex justify-content-center mt-3" style="display:none;"></div>
                </div>
            </div>
            
        </div>
    </div>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('management.programs.store') }}" method="POST" class="modal-content" id="addForm">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">Add Program</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <!-- Error Alert -->
                <div class="alert alert-danger d-none" id="addErrorAlert">
                    <ul class="mb-0" id="addErrorList"></ul>
                </div>
                
                <div class="mb-3">
                    <label for="program_name" class="form-label">Program Name</label>
                    <input type="text"
                           name="name"
                           id="program_name"
                           class="form-control @if($errors->has('name')) is-invalid @endif"
                           placeholder="Enter program name"
                           value="{{ old('name') }}"
                           required>
                    @if($errors->has('name'))
                        <div class="invalid-feedback" id="programNameFeedback">{{ $errors->first('name') }}</div>
                    @else
                        <div class="invalid-feedback" id="programNameFeedback"></div>
                    @endif
                    <div class="text-danger small" id="duplicateWarning" style="display: none;">
                        <i class="fas fa-exclamation-triangle"></i> A program with this name already exists!
                    </div>
                </div>
                <div class="mb-3">
                    <label for="program_description" class="form-label">Description</label>
                    <textarea name="description"
                           id="program_description"
                           class="form-control @if($errors->has('description')) is-invalid @endif"
                           placeholder="Enter program description"
                           rows="3">{{ old('description') }}</textarea>
                    @if($errors->has('description'))
                        <div class="invalid-feedback" id="programDescriptionFeedback">{{ $errors->first('description') }}</div>
                    @else
                        <div class="invalid-feedback" id="programDescriptionFeedback"></div>
                    @endif
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary" id="addSubmitBtn">Add</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form id="editForm" method="POST" class="modal-content">
            @csrf
            @method('PUT')
            <div class="modal-header">
                <h5 class="modal-title">Edit Program</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="edit_program_name" class="form-label">Program Name</label>
                    <input type="text" 
                           name="name" 
                           id="editProgramName" 
                           class="form-control" 
                           required>
                    <div class="invalid-feedback" id="editProgramNameFeedback"></div>
                    <div class="text-danger small" id="editDuplicateWarning" style="display: none;">
                        <i class="fas fa-exclamation-triangle"></i> A program with this name already exists!
                    </div>
                </div>
                <div class="mb-3">
              <label for="edit_program_description" class="form-label">Description</label>
              <textarea name="description"
                  id="editProgramDescription"
                  class="form-control"
                  rows="3"></textarea>
              <div class="invalid-feedback" id="editProgramDescriptionFeedback"></div>
                </div>
                <div class="mb-3">
                    <label for="edit_program_active" class="form-label">Status</label>
                    <select name="is_active" id="editProgramActive" class="form-control" required>
                        <option value="1">Active</option>
                        <option value="0">Inactive</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-warning" id="editSubmitBtn">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<!-- Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form id="deleteForm" method="POST" class="modal-content">
            @csrf
            @method('DELETE')
            <div class="modal-header">
                <h5 class="modal-title">Confirm Delete</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this program?</p>
                <p><strong>Name:</strong> <span id="programNameToDelete"></span></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-danger">Delete</button>
            </div>
        </form>
    </div>
</div>

@if(session('success') || session('error'))
<div class="modal fade" id="notificationModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Notification</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                @if(session('success'))
                    <div class="text-success">{{ session('success') }}</div>
                @elseif(session('error'))
                    <div class="text-danger">{{ session('error') }}</div>
                @endif
            </div>
        </div>
    </div>
</div>
@endif

@push('scripts')
<script>
// Blade template data
window.validationData = {
    hasErrors: @json($errors->any()),
    errors: @json($errors->all()),
    nameError: @json($errors->first('name')),
    descriptionError: @json($errors->first('description')),
    oldName: @json(old('name')),
    oldDescription: @json(old('description'))
};
</script>
<script src="{{ asset('js/programs-management.js') }}"></script>
@endpush
@endsection
