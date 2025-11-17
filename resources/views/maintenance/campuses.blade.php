@extends('layouts.app')

@section('content')
  <style>
  /* Sortable header styling (from logs.blade.php) */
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
        
        /* Stack action buttons vertically on mobile */
        .table .d-flex {
            flex-direction: column;
            gap: 0.25rem;
        }
        
        .table .btn {
            font-size: 10px;
            padding: 4px 8px;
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
      <h5 class="card-title text-info"><i class="fas fa-info-circle"></i> Campus Management Instructions</h5>
      <ul class="mb-0">
        <li>View, add, edit, or delete campus records using the buttons provided.</li>
        <li>Click <strong>Add Campus</strong> to create a new campus entry.</li>
        <li>Use the <strong>Edit</strong> button to update campus details, or <strong>Delete</strong> to remove a campus.</li>
        <li>All changes are reflected immediately in the table below.</li>
        <li>If you need help, contact your system administrator or refer to the documentation.</li>
      </ul>
    </div>
  </div>
    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white text-center">
            <h5 class="mb-0">Campus Management</h5>
        </div>
        <div class="card-body">
            <div class="d-flex justify-content-end mb-2">
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCampusModal">Add Campus</button>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover" style="min-width: 500px;">
                    <thead class="table-dark">
                        <tr>
                            {{-- <th>#</th> --}}
              <th class="sortable-header {{ (isset($column) && $column == 'campus_name') ? 'active' : '' }} {{ (isset($direction) && $direction == 'asc' && isset($column) && $column == 'campus_name') ? 'sort-asc' : ((isset($direction) && $direction == 'desc' && isset($column) && $column == 'campus_name') ? 'sort-desc' : '') }}" style="position:relative; cursor:pointer;">
                @php
                  $nextDirection = (isset($direction) && $direction == 'asc') ? 'desc' : 'asc';
                  $sortUrl = request()->fullUrlWithQuery(['sort_column' => 'campus_name', 'sort_direction' => $nextDirection]);
                @endphp
                <a href="{{ $sortUrl }}" style="color:inherit; text-decoration:none; display:block;">
                  <span class="header-content">
                    Campus Name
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
                        @foreach($campuses as $campus)
                        <tr>
                            {{-- <td>{{ $campus->campus_id }}</td> --}}
                            <td>{{ $campus->campus_name }}</td>
                            <td class="d-flex justify-content-center gap-2">
                                <!-- Edit Button -->
                                <button type="button"
                                    class="btn btn-warning btn-sm edit-campus-btn"
                                    data-campus-id="{{ $campus->campus_id }}"
                                    data-campus-name="{{ $campus->campus_name }}">
                                    Edit
                                </button>
                                <!-- Delete Button -->
                                <button type="button"
                                    class="btn btn-danger btn-sm"
                                    data-bs-toggle="modal"
                                    data-bs-target="#deleteCampusModal"
                                    data-campus-id="{{ $campus->campus_id }}"
                                    data-campus-name="{{ $campus->campus_name }}">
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
          {{ $campuses->appends(request()->except('page'))->links('pagination.custom') }}
        </div>
      </div>
        </div>
    </div>
</div>

<!-- Add Campus Modal -->
<div class="modal fade" id="addCampusModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form action="{{ route('campuses.store') }}" method="POST" class="modal-content">
      @csrf
      <div class="modal-header">
        <h5 class="modal-title">Add Campus</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label for="addCampusInput" class="form-label">Campus Name</label>
          <div class="position-relative">
            <input type="text" name="campus_name" id="addCampusInput" class="form-control" placeholder="Enter campus name" required autocomplete="off" style="padding-right: 2.5rem;">
            <span id="campusLoadingIcon" class="position-absolute top-50 end-0 translate-middle-y" style="right: 1rem; display:none; z-index:2;">
              <span class="spinner-border spinner-border-sm text-primary" role="status" aria-hidden="true" style="margin-right:2px;"></span>
            </span>
            <span id="campusErrorIcon" class="position-absolute top-50 end-0 translate-middle-y text-danger" style="right: 1rem; display:none;">
              <i class="fas fa-exclamation-circle"></i>
            </span>
            <span id="campusCheckIcon" class="position-absolute top-50 end-0 translate-middle-y text-success" style="right: 1rem; display:none;">
              <i class="fas fa-check-circle"></i>
            </span>
          </div>
          <div class="invalid-feedback" id="campusNameFeedback"></div>
          <div class="text-danger small" id="duplicateCampusWarning" style="display: none;">
            <i class="fas fa-exclamation-triangle"></i> A campus with this name already exists!
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary">Add</button>
      </div>
    </form>
  </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteCampusModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form id="deleteCampusForm" method="POST" class="modal-content">
      @csrf
      @method('DELETE')
      <div class="modal-header">
        <h5 class="modal-title">Confirm Delete</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        Are you sure you want to delete campus <strong id="campusToDelete"></strong>?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-danger">Delete</button>
      </div>
    </form>
  </div>
</div>

<!-- Single Edit Modal (reused for all campuses) -->
<div class="modal fade" id="editCampusModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form id="editCampusForm" method="POST" class="modal-content">
      @csrf
      @method('PUT')
      <div class="modal-header">
        <h5 class="modal-title">Edit Campus</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input type="text" name="campus_name" id="editCampusName" class="form-control" value="" required>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-warning">Save Changes</button>
      </div>
    </form>
  </div>
</div>

<!-- Notification Modal (success/error) -->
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

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Show notification modal if there's a success or error message
    @if(session('success') || session('error'))
      new bootstrap.Modal(document.getElementById('notificationModal')).show();
    @endif
      // Existing campus names for duplicate check
    window.campusNames = @json($allCampusNames);

      // Duplicate campus name validation for Add Campus
      var campusInput = document.getElementById('addCampusInput');
      var duplicateWarning = document.getElementById('duplicateCampusWarning');
      var addCampusBtn = document.querySelector('#addCampusModal button[type="submit"]');
      var loadingIcon = document.getElementById('campusLoadingIcon');
      var errorIcon = document.getElementById('campusErrorIcon');
      var checkIcon = document.getElementById('campusCheckIcon');
      var campusNameFeedback = document.getElementById('campusNameFeedback');
      if (campusInput && duplicateWarning && addCampusBtn && loadingIcon && errorIcon && checkIcon) {
        var checkTimeout;
        campusInput.addEventListener('input', function() {
          loadingIcon.style.display = '';
          errorIcon.style.display = 'none';
          checkIcon.style.display = 'none';
          duplicateWarning.style.display = 'none';
          campusInput.classList.remove('is-invalid', 'is-valid');
          campusNameFeedback.textContent = '';
          addCampusBtn.disabled = true;
          if (checkTimeout) clearTimeout(checkTimeout);
          checkTimeout = setTimeout(function() {
            var value = campusInput.value.trim();
            var valueLower = value.toLowerCase();
            var isDuplicate = window.campusNames.includes(valueLower);
            loadingIcon.style.display = 'none';
            if (!value) {
              errorIcon.style.display = 'none';
              checkIcon.style.display = 'none';
              campusInput.classList.remove('is-invalid', 'is-valid');
              campusNameFeedback.textContent = '';
              addCampusBtn.disabled = true;
              duplicateWarning.style.display = 'none';
              return;
            }
            if (isDuplicate) {
              errorIcon.style.display = '';
              checkIcon.style.display = 'none';
              campusInput.classList.add('is-invalid');
              campusInput.classList.remove('is-valid');
              campusNameFeedback.textContent = 'A campus with this name already exists!';
              duplicateWarning.style.display = '';
              addCampusBtn.disabled = true;
            } else {
              errorIcon.style.display = 'none';
              checkIcon.style.display = '';
              campusInput.classList.remove('is-invalid');
              campusInput.classList.add('is-valid');
              campusNameFeedback.textContent = '';
              duplicateWarning.style.display = 'none';
              addCampusBtn.disabled = false;
            }
          }, 300);
        });
        document.getElementById('addCampusModal').addEventListener('shown.bs.modal', function() {
          duplicateWarning.style.display = 'none';
          addCampusBtn.disabled = false;
          campusInput.value = '';
          loadingIcon.style.display = 'none';
          errorIcon.style.display = 'none';
          checkIcon.style.display = 'none';
          campusInput.classList.remove('is-invalid', 'is-valid');
          campusNameFeedback.textContent = '';
        });
      }

    // Delete confirmation modal logic
    var deleteModal = document.getElementById('deleteCampusModal');
    var deleteForm = document.getElementById('deleteCampusForm');
    var campusToDelete = document.getElementById('campusToDelete');
    var deleteButtons = document.querySelectorAll('button[data-bs-target="#deleteCampusModal"]');

    deleteButtons.forEach(function(btn) {
        btn.addEventListener('click', function() {
            var campusId = btn.getAttribute('data-campus-id');
            var campusName = btn.getAttribute('data-campus-name');
            campusToDelete.textContent = campusName;
            deleteForm.action = "{{ route('campuses.destroy', 0) }}".replace('/0', '/' + campusId);
        });
    });

    // Edit modal logic (single modal for all campuses)
    var editModal = new bootstrap.Modal(document.getElementById('editCampusModal'));
    var editForm = document.getElementById('editCampusForm');
    var editCampusName = document.getElementById('editCampusName');
    document.querySelectorAll('.edit-campus-btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var campusId = btn.getAttribute('data-campus-id');
            var campusName = btn.getAttribute('data-campus-name');
            editCampusName.value = campusName;
            editForm.action = "{{ route('campuses.update', 0) }}".replace('/0', '/' + campusId);
            editModal.show();
        });
    });

  // No client-side sorting needed; handled by controller and blade links
});
</script>
@endpush
