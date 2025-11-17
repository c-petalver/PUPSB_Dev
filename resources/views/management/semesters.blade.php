@extends('layouts.app')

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
</style>

<div class="container-fluid px-4 py-4">
    <!-- Instructions Card -->
    <div class="card mb-4 border-info shadow-sm">
        <div class="card-body bg-light">
            <h5 class="card-title text-info"><i class="fas fa-info-circle"></i> Semester Management Instructions</h5>
            <ul class="mb-0">
                <li>View, add, edit, or delete semester records using the buttons provided.</li>
                <li>Click <strong>Add Semester</strong> to create a new entry (e.g., <code>1st Semester</code>).</li>
                <li>Use the <strong>Edit</strong> button to update a semester, or <strong>Delete</strong> to remove it.</li>
                <li>All changes are reflected immediately in the table below.</li>
                <li>If you need help, contact your system administrator or refer to the documentation.</li>
            </ul>
    </div>
    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white text-center">
            <h5 class="mb-0">Semester Management</h5>
        </div>
        <div class="card-body">
            <div class="d-flex justify-content-end mb-2">
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">Add Semester</button>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th class="sortable-header {{ (isset($column) && $column == 'semester_type') ? 'active' : '' }} {{ (isset($direction) && $direction == 'asc' && isset($column) && $column == 'semester_type') ? 'sort-asc' : ((isset($direction) && $direction == 'desc' && isset($column) && $column == 'semester_type') ? 'sort-desc' : '') }}" style="position:relative; cursor:pointer;">
                                @php
                                    $nextDirection = (isset($direction) && $direction == 'asc') ? 'desc' : 'asc';
                                    $sortUrl = request()->fullUrlWithQuery(['sort_column' => 'semester_type', 'sort_direction' => $nextDirection]);
                                @endphp
                                <a href="{{ $sortUrl }}" style="color:inherit; text-decoration:none; display:block;">
                                    <span class="header-content">
                                        Semester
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
                        @foreach($semesters as $semester)
                        <tr>                            <td>{{ $semester->semester_type }}</td>
                            <td class="d-flex justify-content-center gap-2">
                                <button type="button"
                                    class="btn btn-warning btn-sm edit-btn"
                                    data-id="{{ $semester->semester_id }}"
                                    data-name="{{ $semester->semester_type }}">
                                    Edit
                                </button>
                                <button type="button"
                                    class="btn btn-danger btn-sm"
                                    data-bs-toggle="modal"
                                    data-bs-target="#deleteModal"
                                    data-id="{{ $semester->semester_id }}"
                                    data-name="{{ $semester->semester_type }}">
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
                {{ $semesters->links() }}
            </div>
        </div>
    </div>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('management.semesters.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">Add Semester</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="text" 
                       name="semester_type" 
                       class="form-control" 
                       placeholder="Enter semester (e.g. 1st Semester)" 
                       required>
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
                <h5 class="modal-title">Edit Semester</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="text" 
                       name="semester_type" 
                       id="editSemester" 
                       class="form-control" 
                       required>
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
                Are you sure you want to delete semester <strong id="semesterToDelete"></strong>?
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
document.addEventListener('DOMContentLoaded', function() {
    // Show notification modal if there's a success or error message
    @if(session('success') || session('error'))
        new bootstrap.Modal(document.getElementById('notificationModal')).show();
    @endif

    // Edit modal logic
    const editModal = new bootstrap.Modal(document.getElementById('editModal'));
    const editForm = document.getElementById('editForm');
    const editSemester = document.getElementById('editSemester');
    
    document.querySelectorAll('.edit-btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            const name = this.getAttribute('data-name');
            editSemester.value = name;
            editForm.action = "{{ url('/management/semesters') }}/" + id;
            editModal.show();
        });
    });

    // Delete modal logic
    const deleteModal = document.getElementById('deleteModal');
    const deleteForm = document.getElementById('deleteForm');
    const semesterToDelete = document.getElementById('semesterToDelete');
    
    deleteModal.addEventListener('show.bs.modal', function(event) {
        const button = event.relatedTarget;
        const id = button.getAttribute('data-id');
        const name = button.getAttribute('data-name');
        semesterToDelete.textContent = name;
        deleteForm.action = "{{ url('/management/semesters') }}/" + id;
    });
});
</script>
@endpush
@endsection
