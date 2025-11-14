@extends('layouts.app')

@section('content')
<style>
    /* Sortable header styling (copied from campuses.blade.php for consistency) */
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
        
        .modal-dialog {
            margin: 10px;
            max-width: calc(100% - 20px);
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
    }
</style>
<div class="container-fluid px-4 py-4">
    <!-- Instructions Card -->
    <div class="card mb-4 border-info shadow-sm">
        <div class="card-body bg-light">
            <h5 class="card-title text-info"><i class="fas fa-info-circle"></i> School Year Management Instructions</h5>
            <ul class="mb-0">
                <li>View, add, edit, or delete school year records using the buttons provided.</li>
                <li>Click <strong>Add School Year</strong> to create a new entry. Use the format <code>YYYY-YYYY</code>.</li>
                <li>Use the <strong>Edit</strong> button to update a school year, or <strong>Delete</strong> to remove it.</li>
                <li>All changes are reflected immediately in the table below.</li>
                <li>If you need help, contact your system administrator or refer to the documentation.</li>
            </ul>
        </div>
    </div>
    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white text-center">
            <h5 class="mb-0">School Year Management</h5>
        </div>
        <div class="card-body">
            <div class="d-flex justify-content-end mb-2">
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">Add School Year</button>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-dark">
                        <tr>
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
                            <th style="text-align: center;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($schoolYears as $year)
                        <tr>
                            <td>{{ $year->school_year }}</td>
                            <td class="d-flex justify-content-center gap-2">
                                <button type="button"
                                    class="btn btn-warning btn-sm edit-btn"
                                    data-id="{{ $year->school_year_id }}"
                                    data-name="{{ $year->school_year }}">
                                    Edit
                                </button>
                                <button type="button"
                                    class="btn btn-info btn-sm migrate-btn"
                                    data-id="{{ $year->school_year_id }}"
                                    data-name="{{ $year->school_year }}"
                                    title="Migrate data to another school year">
                                    Migrate
                                </button>
                                <button type="button"
                                    class="btn btn-danger btn-sm"
                                    data-bs-toggle="modal"
                                    data-bs-target="#deleteModal"
                                    data-id="{{ $year->school_year_id }}"
                                    data-name="{{ $year->school_year }}">
                                    Delete
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-3">
                <div class="pagination-wrapper">
                        {{ $schoolYears->appends(request()->except('page'))->links('pagination.custom') }}
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('management.school-years.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">Add School Year</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="text" 
                       name="school_year" 
                       class="form-control" 
                       placeholder="YYYY-YYYY" 
                       required
                       pattern="\d{4}-\d{4}"
                       title="Please enter in format: YYYY-YYYY">
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Add</button>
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
                <h5 class="modal-title">Edit School Year</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="text" 
                       name="school_year" 
                       id="editSchoolYear" 
                       class="form-control" 
                       required
                       pattern="\d{4}-\d{4}"
                       title="Please enter in format: YYYY-YYYY">
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-warning">Save Changes</button>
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
                Are you sure you want to delete school year <strong id="yearToDelete"></strong>?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-danger">Delete</button>
            </div>
        </form>
    </div>
</div>

<!-- Migrate Data Modal -->
<div class="modal fade" id="migrateModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form id="migrateForm" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">Migrate School Year Data</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Migrate all data from <strong id="yearToMigrate"></strong> to:</p>
                <div class="mb-3">
                    <label for="migrateToSchoolYear" class="form-label">Target School Year</label>
                    <select name="to_school_year_id" id="migrateToSchoolYear" class="form-select" required>
                        <option value="">Select school year...</option>
                        @foreach($schoolYears as $sy)
                            <option value="{{ $sy->school_year_id }}">{{ $sy->school_year }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="alert alert-info">
                    <small><i class="fas fa-info-circle"></i> This will move all statistics and imported files to the selected school year. This action cannot be undone.</small>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-info">Migrate Data</button>
            </div>
        </form>
    </div>
</div>

@if(session('success') || session('error') || session('warning'))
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
                @elseif(session('warning'))
                    <div class="text-warning">{{ session('warning') }}</div>
                @endif
            </div>
        </div>
    </div>
</div>
@endif

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Show notification modal if there's a success or error message
    @if(session('success') || session('error') || session('warning'))
        new bootstrap.Modal(document.getElementById('notificationModal')).show();
    @endif

    // Edit modal logic
    const editModal = new bootstrap.Modal(document.getElementById('editModal'));
    const editForm = document.getElementById('editForm');
    const editSchoolYear = document.getElementById('editSchoolYear');
    
    document.querySelectorAll('.edit-btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            const name = this.getAttribute('data-name');
            editSchoolYear.value = name;
            editForm.action = `/management/school-years/${id}`;
            editModal.show();
        });
    });

    // Delete modal logic
    const deleteModal = document.getElementById('deleteModal');
    const deleteForm = document.getElementById('deleteForm');
    const yearToDelete = document.getElementById('yearToDelete');
    
    deleteModal.addEventListener('show.bs.modal', function(event) {
        const button = event.relatedTarget;
        const id = button.getAttribute('data-id');
        const name = button.getAttribute('data-name');
        yearToDelete.textContent = name;
        deleteForm.action = `/management/school-years/${id}`;
    });

    // Migrate modal logic
    const migrateModal = new bootstrap.Modal(document.getElementById('migrateModal'));
    const migrateForm = document.getElementById('migrateForm');
    const yearToMigrate = document.getElementById('yearToMigrate');
    const migrateToSelect = document.getElementById('migrateToSchoolYear');
    
    document.querySelectorAll('.migrate-btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            const name = this.getAttribute('data-name');
            
            yearToMigrate.textContent = name;
            migrateForm.action = `/management/school-years/${id}/migrate`;
            
            // Remove the current school year from the options
            Array.from(migrateToSelect.options).forEach(option => {
                if (option.value == id) {
                    option.style.display = 'none';
                } else {
                    option.style.display = 'block';
                }
            });
            
            // Reset selection
            migrateToSelect.value = '';
            
            migrateModal.show();
        });
    });
});
</script>
@endpush
@endsection
