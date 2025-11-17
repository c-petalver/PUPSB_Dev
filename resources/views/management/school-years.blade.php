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
        <form action="{{ route('management.school-years.store') }}" method="POST" class="modal-content" id="addSchoolYearForm">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">Add School Year</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted small mb-3">
                    <i class="fas fa-info-circle"></i> School years can only be added up to one year ahead of the current year.
                </p>
                <label for="startYear" class="form-label">Start Year</label>
                <select name="start_year" id="startYear" class="form-select mb-3" required>
                    <option value="">Select Start Year</option>
                    @php
                        $currentYear = date('Y');
                        // Allow selection from 1904 to 1 year ahead
                        for ($year = $currentYear + 1; $year >= 1904; $year--) {
                            echo "<option value=\"{$year}\">{$year}</option>";
                        }
                    @endphp
                </select>
                
                <label for="endYear" class="form-label">End Year</label>
                <select name="end_year" id="endYear" class="form-select" disabled required>
                    <option value="">Select Start Year First</option>
                </select>
                
                <input type="hidden" name="school_year" id="schoolYearInput">
                
                <div class="mt-3 p-2 bg-light rounded">
                    <strong>Preview:</strong> <span id="schoolYearPreview">-</span>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary" id="addSchoolYearBtn" disabled>Add</button>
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
                <p class="text-muted small mb-3">
                    <i class="fas fa-info-circle"></i> School years can only be edited to dates up to one year ahead of the current year.
                </p>
                <label for="editStartYear" class="form-label">Start Year</label>
                <select name="edit_start_year" id="editStartYear" class="form-select mb-3" required>
                    <option value="">Select Start Year</option>
                    @php
                        $currentYear = date('Y');
                        for ($year = $currentYear + 1; $year >= 1904; $year--) {
                            echo "<option value=\"{$year}\">{$year}</option>";
                        }
                    @endphp
                </select>
                
                <label for="editEndYear" class="form-label">End Year</label>
                <select name="edit_end_year" id="editEndYear" class="form-select" disabled required>
                    <option value="">Select Start Year First</option>
                </select>
                
                <input type="hidden" name="school_year" id="editSchoolYearInput">
                
                <div class="mt-3 p-2 bg-light rounded">
                    <strong>Preview:</strong> <span id="editSchoolYearPreview">-</span>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-warning" id="editSchoolYearBtn" disabled>Save Changes</button>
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

@if(session('success') || session('error') || session('warning'))
<div class="modal fade" id="notificationModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Notification</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                @if(session('success'))
                    <div class="text-success"><i class="fas fa-check-circle me-2"></i>{{ session('success') }}</div>
                @elseif(session('error'))
                    <div class="text-danger"><i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}</div>
                @elseif(session('warning'))
                    <div class="text-warning"><i class="fas fa-exclamation-triangle me-2"></i>{{ session('warning') }}</div>
                @endif
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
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
        const notificationModal = document.getElementById('notificationModal');
        if (notificationModal) {
            const modalInstance = new bootstrap.Modal(notificationModal, {
                backdrop: 'static',
                keyboard: true,
                focus: true
            });
            
            // Show the modal and remove aria-hidden after it's shown
            modalInstance.show();
            
            // Remove aria-hidden after modal is shown to prevent accessibility warnings
            notificationModal.addEventListener('shown.bs.modal', function () {
                this.removeAttribute('aria-hidden');
            });
            
            // Auto-close after 5 seconds for success messages
            @if(session('success'))
                setTimeout(() => {
                    modalInstance.hide();
                }, 5000);
            @endif
        }
    @endif

    // Get existing school years from the table for duplicate checking
    const existingSchoolYears = new Set();
    document.querySelectorAll('.table tbody tr').forEach(row => {
        const yearCell = row.cells[0];
        if (yearCell) {
            existingSchoolYears.add(yearCell.textContent.trim());
        }
    });
    
    // Add Modal Year Picker Logic with duplicate check
    const startYearSelect = document.getElementById('startYear');
    const endYearSelect = document.getElementById('endYear');
    const schoolYearInput = document.getElementById('schoolYearInput');
    const schoolYearPreview = document.getElementById('schoolYearPreview');
    const addSchoolYearBtn = document.getElementById('addSchoolYearBtn');
    const addSchoolYearForm = document.getElementById('addSchoolYearForm');
    
    if (startYearSelect) {
        startYearSelect.addEventListener('change', function() {
            const startYear = parseInt(this.value);
            if (startYear) {
                const endYear = startYear + 1;
                const schoolYear = `${startYear}-${endYear}`;
                
                endYearSelect.innerHTML = `<option value="${endYear}">${endYear}</option>`;
                endYearSelect.disabled = false;
                endYearSelect.value = endYear;
                
                schoolYearInput.value = schoolYear;
                
                // Check for duplicates
                if (existingSchoolYears.has(schoolYear)) {
                    schoolYearPreview.innerHTML = `<span style="color:#dc3545;">${schoolYear} <strong>(Already exists!)</strong></span>`;
                    addSchoolYearBtn.disabled = true;
                } else {
                    schoolYearPreview.textContent = schoolYear;
                    addSchoolYearBtn.disabled = false;
                }
            } else {
                endYearSelect.innerHTML = '<option value="">Select Start Year First</option>';
                endYearSelect.disabled = true;
                schoolYearInput.value = '';
                schoolYearPreview.textContent = '-';
                addSchoolYearBtn.disabled = true;
            }
        });
    }
    
    // Prevent form submission if duplicate exists
    if (addSchoolYearForm) {
        addSchoolYearForm.addEventListener('submit', function(e) {
            const schoolYear = schoolYearInput.value;
            if (existingSchoolYears.has(schoolYear)) {
                e.preventDefault();
                alert('This school year already exists! Please select a different year.');
                return false;
            }
        });
    }

    // Edit Modal Year Picker Logic
    const editStartYearSelect = document.getElementById('editStartYear');
    const editEndYearSelect = document.getElementById('editEndYear');
    const editSchoolYearInput = document.getElementById('editSchoolYearInput');
    const editSchoolYearPreview = document.getElementById('editSchoolYearPreview');
    const editSchoolYearBtn = document.getElementById('editSchoolYearBtn');
    
    if (editStartYearSelect) {
        editStartYearSelect.addEventListener('change', function() {
            const startYear = parseInt(this.value);
            if (startYear) {
                const endYear = startYear + 1;
                editEndYearSelect.innerHTML = `<option value="${endYear}">${endYear}</option>`;
                editEndYearSelect.disabled = false;
                editEndYearSelect.value = endYear;
                
                const schoolYear = `${startYear}-${endYear}`;
                editSchoolYearInput.value = schoolYear;
                editSchoolYearPreview.textContent = schoolYear;
                editSchoolYearBtn.disabled = false;
            } else {
                editEndYearSelect.innerHTML = '<option value="">Select Start Year First</option>';
                editEndYearSelect.disabled = true;
                editSchoolYearInput.value = '';
                editSchoolYearPreview.textContent = '-';
                editSchoolYearBtn.disabled = true;
            }
        });
    }

    // Edit modal logic
    const editModal = document.getElementById('editModal');
    const editForm = document.getElementById('editForm');
    
    if (editModal && editForm) {
        const editModalInstance = new bootstrap.Modal(editModal);
        
        document.querySelectorAll('.edit-btn').forEach(function(btn) {
            btn.addEventListener('click', function() {
                const id = this.getAttribute('data-id');
                const name = this.getAttribute('data-name');
                
                // Parse the school year (e.g., "2024-2025")
                const yearParts = name.split('-');
                if (yearParts.length === 2) {
                    const startYear = yearParts[0];
                    const endYear = yearParts[1];
                    
                    editStartYearSelect.value = startYear;
                    editStartYearSelect.dispatchEvent(new Event('change'));
                }
                
                editForm.action = window.location.origin + "/management/school-years/" + id;
                editModalInstance.show();
            });
        });
        
        // Reset form when modal is closed
        editModal.addEventListener('hidden.bs.modal', function() {
            editStartYearSelect.value = '';
            editEndYearSelect.innerHTML = '<option value="">Select Start Year First</option>';
            editEndYearSelect.disabled = true;
            editSchoolYearInput.value = '';
            editSchoolYearPreview.textContent = '-';
            editSchoolYearBtn.disabled = true;
        });
    }
    
    // Reset Add Modal when closed
    const addModal = document.getElementById('addModal');
    if (addModal) {
        addModal.addEventListener('hidden.bs.modal', function() {
            startYearSelect.value = '';
            endYearSelect.innerHTML = '<option value="">Select Start Year First</option>';
            endYearSelect.disabled = true;
            schoolYearInput.value = '';
            schoolYearPreview.textContent = '-';
            addSchoolYearBtn.disabled = true;
        });
    }

    // Delete modal logic - Use event delegation for better reliability
    const deleteModal = document.getElementById('deleteModal');
    const deleteForm = document.getElementById('deleteForm');
    const yearToDelete = document.getElementById('yearToDelete');
    
    if (deleteModal && deleteForm && yearToDelete) {
        // Use event delegation on the document body to handle dynamically added buttons
        document.body.addEventListener('click', function(event) {
            const button = event.target;
            if (button.matches('[data-bs-target="#deleteModal"]')) {
                event.preventDefault();
                
                const id = button.getAttribute('data-id');
                const name = button.getAttribute('data-name');
                
                if (id && name) {
                    yearToDelete.textContent = name;
                    deleteForm.action = window.location.origin + "/management/school-years/" + id;
                    
                    // Show modal manually
                    const deleteModalInstance = new bootstrap.Modal(deleteModal, {
                        backdrop: 'static',
                        keyboard: true,
                        focus: true
                    });
                    deleteModalInstance.show();
                } else {
                    alert('Error: Unable to delete school year. Missing required data.');
                }
            }
        });
    }

    // Add form submission loading state
    if (deleteForm) {
        deleteForm.addEventListener('submit', function(e) {
            const action = this.action;
            
            // Basic validation
            if (!action || !action.includes('/management/school-years/')) {
                e.preventDefault();
                alert('Error: Invalid delete request. Please refresh the page and try again.');
                return false;
            }
            
            // Add loading state
            const submitButton = this.querySelector('button[type="submit"]');
            if (submitButton) {
                submitButton.disabled = true;
                submitButton.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status"></span>Deleting...';
            }
        });
    }
});
</script>
@endpush
@endsection
