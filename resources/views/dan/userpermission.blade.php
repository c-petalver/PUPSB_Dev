@extends('layouts.app')
@section('content')
<!doctype html>
<html lang="en">
<head>
  <style>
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
  </style><meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Roles &amp; Permissions</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
  
  <!-- Custom Overrides -->
  <style>
    /* Convert blue (primary) elements to maroon */
    .bg-primary, .btn-primary {
      background-color: maroon !important;
      border-color: maroon !important;
    }
    
    /* Convert dark/black backgrounds to yellow-600 (#D97706) */
    .bg-dark, .table-dark, .card-header.bg-dark {
      background-color: #D97706 !important;
      border-color: #D97706 !important;
    }
    
    /* Optional: Override borders for cards and modals to use yellow-600 */
    .card, .card-header, .modal-content {
      border-color: #D97706 !important;
    }
    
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
  </style>
</head>
<body>
  <div class="container-fluid px-4 py-4">
    <div class="row justify-content-center">
      <div class="col-lg-12">
        <div class="card shadow-sm">
          <div class="card-header bg-dark text-white text-center d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Roles &amp; Permissions List</h5>
            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addPermissionModal">Add Permission</button>
          </div>
<!-- Add Permission Modal -->
<div class="modal fade" id="addPermissionModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="{{ route('permissions.store') }}" method="POST">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title">Add Permission</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label for="permission_name" class="form-label">Permission Key/Code</label>
            <input type="text" name="name" id="permission_name" class="form-control" required placeholder="e.g. File_View">
          </div>
          <div class="mb-3">
            <label for="permission_label" class="form-label">Permission Label (Human Name)</label>
            <input type="text" name="label" id="permission_label" class="form-control" required placeholder="e.g. View Files">
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Add Permission</button>
        </div>
      </form>
    </div>
  </div>
</div>
@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show" role="alert">
  <strong>Error:</strong> {{ session('error') }}
  <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark">
                  <tr>
                    <th style="width:40%">Permission</th>
                    <th style="width:40%">Key/Code</th>
                    <th style="width:20%; text-align: center;">Roles</th>
                  </tr>
                </thead>
                <tbody>
  <!-- Permission Search/Filter -->
  <div class="mb-3">
    <input type="text" id="permissionSearch" class="form-control" placeholder="Search permissions..." autocomplete="off">
  </div>
  <script>
  document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('permissionSearch');
    if (!searchInput) return;
    searchInput.addEventListener('input', function() {
      const filter = this.value.toLowerCase();
      document.querySelectorAll('tr.permission-row').forEach(function(row) {
        const text = row.innerText.toLowerCase();
        row.style.display = text.includes(filter) ? '' : 'none';
      });
    });
  });
  </script>
                  @if(isset($permissions) && count($permissions))
                    @foreach($permissions as $permission)
                    <tr class="permission-row">
                      <td>{{ $permission->label ?? '-' }}</td>
                      <td>{{ $permission->name }}</td>
                      <td style="text-align: center;">
                        <button type="button" class="btn btn-outline-primary btn-sm view-roles-btn"
                          data-permission-id="{{ $permission->permission_id }}"
                          data-permission-name="{{ $permission->name }}"
                          data-permission-label="{{ $permission->label ?? '-' }}">
                          View Roles
                        </button>
                      </td>
                    </tr>
                    @endforeach
                  @else
                    <tr>
                      <td colspan="3" class="text-danger">No permissions data available. Please ensure the controller passes $permissions to the view.</td>
                    </tr>
                  @endif
                </tbody>
              </table>
            </div><!-- table-responsive -->
            
            <!-- Roles for Permission Modals -->
            @foreach($permissions as $permission)

            <!-- Single dynamic modal for View Roles -->
            <div class="modal fade" id="viewRolesModal" tabindex="-1" aria-hidden="true">
              <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title" id="viewRolesModalTitle">Roles with "" Permission</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                  </div>
                  <div class="modal-body" id="viewRolesModalBody">
                    <!-- Content will be injected by JS -->
                  </div>
                </div>
              </div>
            </div>
            @endforeach

            <!-- Pagination (after all modals and table) -->
            <div class="d-flex justify-content-center mt-3">
              <div class="pagination-wrapper">
                {{ $permissions->links('pagination.custom') }}
              </div>
            </div>
          </div><!-- card-body -->
        </div><!-- card -->
      </div><!-- col-lg-12 -->
    </div><!-- row -->
  </div><!-- container-fluid -->

  <!-- Removed duplicate pagination at the bottom -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>

<script>
  // Prepare roles/permissions data for JS
  const allRoles = {!! json_encode($roles) !!};
  const allPermissions = {!! json_encode($permissions->items()) !!};

  document.querySelectorAll('.view-roles-btn').forEach(btn => {
    btn.addEventListener('click', function() {
      const permId = this.getAttribute('data-permission-id');
      const permName = this.getAttribute('data-permission-name');
      const permLabel = this.getAttribute('data-permission-label');

      // Find the permission object
      const permission = allPermissions.find(p => p.permission_id == permId);
      // Find roles with this permission
      const rolesWithPermission = allRoles.filter(role => {
        if (!role.permissions) return false;
        return role.permissions.some(perm => perm.name === permName);
      });

      // Set modal title
      document.getElementById('viewRolesModalTitle').textContent = `Roles with "${permLabel || permName}" Permission`;

      // Build table
      let html = '';
      if (rolesWithPermission.length === 0) {
        html = '<div class="alert alert-warning mb-0">No roles have this permission.</div>';
      } else {
        html = `<div class="table-responsive"><table class="table table-bordered table-striped align-middle mb-0"><thead class="table-light"><tr><th>Role Name</th><th>Status</th></tr></thead><tbody>`;
        rolesWithPermission.forEach(role => {
          html += `<tr><td>${role.role_type}</td><td>${role.status === 'active' ? '<span class=\"badge bg-success\">Active</span>' : '<span class=\"badge bg-secondary\">Inactive</span>'}</td></tr>`;
        });
        html += '</tbody></table></div>';
      }
      document.getElementById('viewRolesModalBody').innerHTML = html;

      // Show modal
      const modal = new bootstrap.Modal(document.getElementById('viewRolesModal'));
      modal.show();
    });
  });
</script>
  </script>
@endsection
