@extends('layouts.app')
@section('content')
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Roles List</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
  <style>
    .bg-primary, .btn-primary { background-color: maroon !important; border-color: maroon !important; }
    .bg-dark, .table-dark, .card-header.bg-dark { background-color: #D97706 !important; border-color: #D97706 !important; }
    .card, .card-header, .modal-content { border-color: #D97706 !important; }
    
    /* Dark mode overrides for tables */
    [data-theme="dark"] .table {
      --bs-table-bg: #2d2d2d !important;
      --bs-table-color: #ffffff !important;
      --bs-table-border-color: #404040 !important;
      --bs-table-striped-bg: #404040 !important;
      --bs-table-hover-bg: #505050 !important;
    }
    
    [data-theme="dark"] .table > :not(caption) > * > * {
      background-color: var(--bs-table-bg) !important;
      border-bottom-color: var(--bs-table-border-color) !important;
      color: var(--bs-table-color) !important;
    }
    
    [data-theme="dark"] .table-dark {
      --bs-table-bg: #D97706 !important;
      --bs-table-color: #ffffff !important;
      --bs-table-border-color: #D97706 !important;
    }
    
    [data-theme="dark"] .table-dark > :not(caption) > * > * {
      background-color: var(--bs-table-bg) !important;
      border-bottom-color: var(--bs-table-border-color) !important;
      color: var(--bs-table-color) !important;
    }
    
    [data-theme="dark"] .bg-dark, 
    [data-theme="dark"] .table-dark, 
    [data-theme="dark"] .card-header.bg-dark {
      background-color: #D97706 !important;
      border-color: #D97706 !important;
      color: #ffffff !important;
    }
    
    /* Pagination Styling */
    .pagination-wrapper {
      margin: 20px 0;
    }
    
    .pagination .page-link {
      color: maroon;
      background-color: #fff;
      border: 1px solid #dee2e6;
      padding: 8px 12px;
      margin: 0 2px;
      border-radius: 4px;
      text-decoration: none;
      transition: all 0.2s ease-in-out;
    }
    
    .pagination .page-link:hover {
      color: #fff;
      background-color: maroon;
      border-color: maroon;
    }
    
    .pagination .page-item.active .page-link {
      color: #fff;
      background-color: maroon;
      border-color: maroon;
    }
    
    .pagination .page-item.disabled .page-link {
      color: #6c757d;
      background-color: #fff;
      border-color: #dee2e6;
      cursor: not-allowed;
    }
    
    .pagination .page-link:focus {
      box-shadow: 0 0 0 0.2rem rgba(128, 0, 0, 0.25);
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
            font-size: 11px;
        }
        
        .table-responsive {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }
        
        .modal-dialog {
            margin: 10px;
            max-width: calc(100% - 20px);
        }
        
        .pagination .page-link {
            padding: 4px 8px;
            margin: 0 1px;
            font-size: 0.75rem;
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
</head>
<body>
  <div class="container-fluid px-4 py-4">
    <!-- Remove Debug Output: Logged in Admin ... -->
    <div class="row justify-content-center">
      <div class="col-lg-12">
        <div class="card shadow-sm">
          <div class="card-header bg-dark text-white text-center">
            <h5 class="mb-0">Roles List</h5>
          </div>
          <div class="card-body">
            {{-- Add Role Button at the top right above the table --}}
            @if(Auth::guard('admin')->check() && strtolower(optional(Auth::guard('admin')->user()->roles->first())->role_type) === 'superadmin')
              <div class="d-flex justify-content-end mb-2">
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addRoleModal">Add Role</button>
              </div>
            @endif
            {{-- Roles Table --}}
            <div class="table-responsive">
              <table class="table table-bordered table-hover">
                <thead class="table-dark">
                  <tr>
                    <th>Role</th>
                    <th>Created At</th>
                    <th>Updated At</th>
                    <th style="text-align: center;">Status</th>
                    <th style="text-align: center;">Action</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach ($roles as $role)
                  <tr>
                    <td>{{ $role->role_type }}</td>
                    <td>{{ $role->created_at }}</td>
                    <td>{{ $role->updated_at }}</td>
                    <td style="text-align: center;">{{ $role->status }}</td>
                    <td class="d-flex justify-content-center gap-2">
                      <button type="button" 
                              class="btn btn-sm btn-warning edit-role"
                              data-role-id="{{ $role->role_id }}">
                        Edit
                      </button>
                      <button type="button"
                              class="btn btn-sm btn-info view-permissions"
                              data-role-id="{{ $role->role_id }}"
                              data-role-name="{{ $role->role_type }}"
                              data-permissions='@json($role->permissions->pluck("permission_access"))'
                              data-bs-toggle="modal"
                              data-bs-target="#viewPermissionsModal">
                        View
                      </button>
                      <form action="{{ route('roles.toggle', $role->role_id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-sm {{ $role->status === 'active' ? 'btn-warning' : 'btn-success' }}">
                          {{ $role->status === 'active' ? 'Deactivate' : 'Activate' }}
                        </button>
                      </form>
                      <button type="button" class="btn btn-danger btn-sm delete-role" 
                              data-role-id="{{ $role->role_id }}" 
                              data-bs-toggle="modal" 
                              data-bs-target="#deleteRoleModal">
                        Delete
                      </button>
                    </td>
  <!-- View Permissions Modal for Roles List -->
  <div class="modal fade" id="viewPermissionsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Permissions for <span id="viewRoleName"></span></h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <ul id="viewPermissionsList">
            {{-- Dynamically filled by JS, but fallback for server-side rendering --}}
            @if(isset($roles) && $roles->count())
              @foreach($roles as $role)
                <template id="permissions-list-{{ $role->role_id }}">
                  @if($role->permissions->count())
                    @foreach($role->permissions as $perm)
                      <li>{{ $perm->label ?? $perm->permission_access }}</li>
                    @endforeach
                  @else
                    <li><em>No permissions assigned.</em></li>
                  @endif
                </template>
              @endforeach
            @endif
          </ul>
        </div>
      </div>
    </div>
  </div>
  <script>
  // For roles.blade.php: View Permissions modal logic
  document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.view-permissions').forEach(function(btn) {
      btn.addEventListener('click', function() {
        const roleName = btn.getAttribute('data-role-name');
        const roleId = btn.getAttribute('data-role-id');
        document.getElementById('viewRoleName').textContent = roleName;
        const list = document.getElementById('viewPermissionsList');
        // Remove all children
        while (list.firstChild) list.removeChild(list.firstChild);
        // Find the template for this role
        const tpl = document.getElementById('permissions-list-' + roleId);
        if (tpl) {
          list.innerHTML = tpl.innerHTML;
        } else {
          const li = document.createElement('li');
          li.innerHTML = '<em>No permissions assigned.</em>';
          list.appendChild(li);
        }
      });
    });
  });
  </script>
                  </tr>
                  @endforeach
                </tbody>
              </table>
            </div><!-- table-responsive -->
            
            <!-- Pagination -->
            <div class="pagination-wrapper d-flex justify-content-center mt-3">
              {{ $roles->links('pagination.custom') }}
            </div>

          </div><!-- card-body -->
        </div><!-- card -->
      </div><!-- col-lg-12 -->
    </div><!-- row -->
  </div><!-- container-fluid -->

  <!-- Modal for Add Role -->
  <div class="modal fade" id="addRoleModal" tabindex="-1" aria-labelledby="addRoleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <form action="{{ route('roles.store') }}" method="POST" class="modal-content">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title" id="addRoleModalLabel">Add Role</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <!-- Role Type Input -->
          <div class="mb-3">
            <label for="role_type" class="form-label">Role Type</label>
            <input type="text" class="form-control" name="role_type" required>
          </div>
          <!-- Permissions Checkboxes -->
          <fieldset class="mb-3">
            <legend>Assign Permissions</legend>
            @foreach($permissions as $permission)
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="permissions[]" value="{{ $permission->name }}" id="perm{{ $permission->id }}">
                <label class="form-check-label" for="perm{{ $permission->id }}">
                  {{ $permission->label ?? $permission->name }}
                </label>
              </div>
            @endforeach
          </fieldset>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Add</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Modal for Edit Role -->
  <div class="modal fade" id="editRoleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <form id="editRoleForm" method="POST" class="modal-content">
        @csrf
        @method('PUT')
        <div class="modal-header">
          <h5 class="modal-title">Edit Role</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label for="edit_role_type" class="form-label">Role Type</label>
            <input type="text" class="form-control" id="edit_role_type" name="role_type" required>
          </div>
          <fieldset class="mb-3">
            <legend>Permissions</legend>
            @foreach($permissions as $permission)
              <div class="form-check">
                <input class="form-check-input edit-permission" 
                       type="checkbox" 
                       name="permissions[]" 
                       value="{{ $permission->name }}" 
                       id="edit_perm_{{ $permission->id }}">
                <label class="form-check-label" for="edit_perm_{{ $permission->id }}">
                  {{ $permission->label ?? $permission->name }}
                </label>
              </div>
            @endforeach
          </fieldset>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-warning">Save Changes</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Modal for Success Notification -->
  @if(session('success'))
  <div class="modal fade" id="statusModal" tabindex="-1" aria-labelledby="statusModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="statusModalLabel">Status</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">{{ session('success') }}</div>
        <div class="modal-footer">
          <button type="button" class="btn btn-primary" data-bs-dismiss="modal">OK</button>
        </div>
      </div>
    </div>
  </div>
  @endif

  <!-- Delete Confirmation Modal -->
  <div class="modal fade" id="deleteRoleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Confirm Delete</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          Are you sure you want to delete this role?
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <form id="deleteRoleForm" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">Delete</button>
          </form>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>

  @if(session('success'))
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      new bootstrap.Modal(document.getElementById('statusModal')).show();
    });
  </script>
  @endif

  @push('scripts')
  <script>
    document.querySelectorAll('.edit-role').forEach(button => {
        button.addEventListener('click', () => {
            const roleId = button.dataset.roleId;
            fetch(`/dan/roles/${roleId}/edit`)
                .then(response => response.json())
                .then(data => {
                    const form = document.getElementById('editRoleForm');
                    form.action = `/dan/roles/${roleId}`;
                    document.getElementById('edit_role_type').value = data.role.role_type;
                    
                    // Reset all checkboxes first
                    document.querySelectorAll('.edit-permission').forEach(cb => cb.checked = false);
                    
                    // Check boxes for existing permissions
                    data.permissions.forEach(permission => {
                        const checkbox = document.querySelector(`.edit-permission[value="${permission}"]`);
                        if (checkbox) checkbox.checked = true;
                    });
                    
                    new bootstrap.Modal(document.getElementById('editRoleModal')).show();
                })
                .catch(console.error);
        });
    });

    document.querySelectorAll('.delete-role').forEach(button => {
      button.addEventListener('click', () => {
        const roleId = button.dataset.roleId;
        const form = document.getElementById('deleteRoleForm');
        form.action = `/dan/roles/${roleId}`;  // This path now matches the route
      });
    });
  </script>
  @endpush
</body>
</html>
@endsection
