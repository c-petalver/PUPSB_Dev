{{-- resources/views/dan/usersdb.blade.php --}}

@extends('layouts.app')

@section('content')
@php
    $loggedIn = auth()->guard('admin')->user();
    if ($loggedIn) {
        $loggedIn->loadMissing('roles.permissions');
    }
@endphp

<style>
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
            width: 100% !important;
            max-width: none !important;
        }
        
        .sidebar {
            display: none !important;
        }
    }
    
    /* Fix modal z-index to appear above sidebar */
    .modal {
        z-index: 9999 !important;
    }
    
    .modal-backdrop {
        z-index: 9998 !important;
    }
    
    /* Ensure modal dialog is properly positioned */
    .modal-dialog {
        z-index: 10000 !important;
        position: relative;
    }
    
    /* Additional fix for Hostinger deployment - ensure modals are not affected by sidebar */
    body.modal-open {
        overflow: hidden !important;
    }
    
    body.modal-open .sidebar {
        z-index: 1000 !important;
    }
    
    /* Ensure modal content appears above everything */
    .modal-content {
        position: relative;
        z-index: 10001 !important;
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
        
        .modal-dialog {
            margin: 0.5rem;
            max-width: calc(100% - 1rem);
        }
        
        /* Hide table on mobile and show card layout instead */
        .table-responsive {
            display: none !important;
        }
        
        /* Mobile card layout */
        .mobile-cards {
            display: block !important;
        }
        
        .user-card {
            background: #fff;
            border: 1px solid #dee2e6;
            border-radius: 0.375rem;
            margin-bottom: 1rem;
            padding: 1rem;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        }
        
        .user-card-header {
            display: flex;
            justify-content: between;
            align-items: center;
            margin-bottom: 0.75rem;
            padding-bottom: 0.5rem;
            border-bottom: 1px solid #dee2e6;
        }
        
        .user-card-name {
            font-weight: 600;
            font-size: 1.1rem;
            color: #2c3e50;
            margin: 0;
        }
        
        .user-card-role {
            background: #e3f2fd;
            color: #1976d2;
            padding: 0.25rem 0.5rem;
            border-radius: 0.25rem;
            font-size: 0.75rem;
            font-weight: 500;
        }
        
        .user-card-body {
            margin-bottom: 1rem;
        }
        
        .user-card-field {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.5rem;
            padding: 0.25rem 0;
        }
        
        .user-card-label {
            font-weight: 500;
            color: #6c757d;
            font-size: 0.875rem;
            flex: 0 0 40%;
        }
        
        .user-card-value {
            color: #212529;
            font-size: 0.875rem;
            text-align: right;
            flex: 1;
        }
        
        .user-card-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            justify-content: center;
            margin-top: 1rem;
            padding-top: 0.75rem;
            border-top: 1px solid #dee2e6;
        }
        
        .user-card-actions .btn {
            font-size: 0.75rem;
            padding: 0.375rem 0.75rem;
            flex: 1;
            min-width: 80px;
        }
        
        .user-card-email {
            font-size: 0.8rem;
            color: #6c757d;
            word-break: break-all;
        }
        
        .user-card-status {
            display: inline-block;
            padding: 0.25rem 0.5rem;
            border-radius: 0.25rem;
            font-size: 0.75rem;
            font-weight: 500;
        }
        
        .user-card-status.verified {
            background: #d4edda;
            color: #155724;
        }
        
        .user-card-status.unverified {
            background: #f8d7da;
            color: #721c24;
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
    
    /* Replace default arrow text with smaller symbols */
    .pagination-wrapper .page-link[rel="prev"] {
        font-size: 1.2rem;
        font-weight: bold;
    }
    
    .pagination-wrapper .page-link[rel="next"] {
        font-size: 1.2rem;
        font-weight: bold;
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
    
    /* Desktop: Hide mobile cards, show table */
    .mobile-cards {
        display: none;
    }
    
    /* Sorting functionality styles */
    .sortable {
        cursor: pointer;
        position: relative;
        user-select: none;
    }
    
    .sort-icons {
        display: inline-block;
        margin-left: 5px;
        font-size: 0.8em;
        opacity: 0.6;
    }
    
    .sort-icons i {
        display: block;
        line-height: 0.5;
        cursor: pointer;
        margin: 1px 0;
        transition: opacity 0.2s;
    }
    
    .sort-icons i:hover {
        opacity: 1;
        color: #ffc107;
    }
    
    .sortable.asc .sort-asc,
    .sortable.desc .sort-desc {
        opacity: 1;
        color: #ffc107;
    }
    
    .sortable:hover .sort-icons {
        opacity: 0.8;
    }
</style>

<div class="container-fluid px-4 py-4">
    <!-- Admin List -->
    <div class="row justify-content-center">
        <div class="col-lg-12">
            <div class="card shadow-lg">
                <div class="card-header bg-primary text-white text-center">
                    <h5 class="mb-0">Admin List</h5>
                </div>
                <div class="card-body">
          <form method="GET" action="{{ route('admin.index') }}" class="row mb-3 align-items-center">
            <div class="col-md-4">
              <select name="campus_id" class="form-select" onchange="this.form.submit()">
                <option value="">All Campuses</option>
                @foreach($campuses as $campus)
                  <option value="{{ $campus->campus_id }}" {{ request('campus_id') == $campus->campus_id ? 'selected' : '' }}>
                    {{ $campus->campus_name }}
                  </option>
                @endforeach
              </select>
            </div>
            <div class="col-md-8 d-flex justify-content-end gap-2">
              <input type="text"
                   name="search"
                   id="searchInput"
                   class="form-control"
                   placeholder="Search admins by name or email..."
                   value="{{ request('search') }}"
                   style="max-width: 250px;">
              <button type="button"
                  class="btn btn-primary"
                  data-bs-toggle="modal"
                  data-bs-target="#addUserModal"
                  style="white-space:nowrap;">
                Add User
              </button>
            </div>
          </form>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover" style="min-width: 800px;" id="usersTable">
                            <thead class="table-dark">
                                <tr>
                                    <th class="sortable" data-column="name" style="width: 15%;">
                                        Full Name 
                                        <span class="sort-icons">
                                            <i class="fas fa-sort-up sort-asc" title="Sort ascending"></i>
                                            <i class="fas fa-sort-down sort-desc" title="Sort descending"></i>
                                        </span>
                                    </th>
                                    <th class="sortable" data-column="email" style="width: 15%;">
                                        Email 
                                        <span class="sort-icons">
                                            <i class="fas fa-sort-up sort-asc" title="Sort ascending"></i>
                                            <i class="fas fa-sort-down sort-desc" title="Sort descending"></i>
                                        </span>
                                    </th>
                                    <th class="sortable" data-column="role" style="width: 10%;">
                                        Current Role 
                                        <span class="sort-icons">
                                            <i class="fas fa-sort-up sort-asc" title="Sort ascending"></i>
                                            <i class="fas fa-sort-down sort-desc" title="Sort descending"></i>
                                        </span>
                                    </th>
                                    <th class="sortable" data-column="campus" style="width: 15%;">
                                        Campus 
                                        <span class="sort-icons">
                                            <i class="fas fa-sort-up sort-asc" title="Sort ascending"></i>
                                            <i class="fas fa-sort-down sort-desc" title="Sort descending"></i>
                                        </span>
                                    </th>
                                    <th class="sortable" data-column="created" style="width: 12%;">
                                        Created At 
                                        <span class="sort-icons">
                                            <i class="fas fa-sort-up sort-asc" title="Sort ascending"></i>
                                            <i class="fas fa-sort-down sort-desc" title="Sort descending"></i>
                                        </span>
                                    </th>
                                    <th class="sortable" data-column="updated" style="width: 12%;">
                                        Updated At 
                                        <span class="sort-icons">
                                            <i class="fas fa-sort-up sort-asc" title="Sort ascending"></i>
                                            <i class="fas fa-sort-down sort-desc" title="Sort descending"></i>
                                        </span>
                                    </th>
                                    <th style="width: 21%;">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="adminTableBody">
                                @foreach ($users as $admin)
                                    @php $currentRole = optional($admin->roles)->first(); @endphp
                                    <tr>
                                        {{-- <th>{{ $loop->iteration }}</th> --}}
                                        {{-- <td>{{ $admin->admin_id }}</td> --}}
                                        {{-- <td>{{ $admin->username }}</td> --}}
                                        <td>{{ $admin->first_name }} {{ $admin->last_name }}</td>
                                        <td>{{ $admin->email }}</td>
                                        <td>{{ $currentRole ? ucfirst($currentRole->role_type) : 'No Role' }}</td>
                                        <td>{{ optional($admin->campus)->campus_name }}</td>
                                        <td>{{ $admin->created_at }}</td>
                                        <td>{{ $admin->updated_at }}</td>
                                        <td>
                      @if($loggedIn && $loggedIn->hasPermission('RolesAccess'))
                        <button type="button"
                            class="btn btn-sm btn-primary"
                            data-bs-toggle="modal"
                            data-bs-target="#rolesModal{{ $admin->admin_id }}">
                          Roles
                        </button>
                      @endif

                      @if($loggedIn && $loggedIn->hasPermission('UserAccess'))
                        <button type="button"
                            class="btn btn-sm btn-warning"
                            data-bs-toggle="modal"
                            data-bs-target="#editUserModal{{ $admin->admin_id }}">
                          Edit
                        </button>
                        <button type="button"
                            class="btn btn-sm btn-danger"
                            data-bs-toggle="modal"
                            data-bs-target="#deleteUserModal{{ $admin->admin_id }}">
                          Delete
                        </button>
                      @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Mobile Card Layout (hidden on desktop) -->
                    <div class="mobile-cards d-none">
                        @foreach ($users as $admin)
                            @php $currentRole = optional($admin->roles)->first(); @endphp
                            <div class="user-card">
                                <div class="user-card-header">
                                    <h6 class="user-card-name">{{ $admin->first_name }} {{ $admin->last_name }}</h6>
                                    <span class="user-card-role">{{ $currentRole ? ucfirst($currentRole->role_type) : 'No Role' }}</span>
                                </div>
                                
                                <div class="user-card-body">
                                    <div class="user-card-field">
                                        <span class="user-card-label">Email:</span>
                                        <span class="user-card-value user-card-email">{{ $admin->email }}</span>
                                    </div>
                                    
                                    <div class="user-card-field">
                                        <span class="user-card-label">Campus:</span>
                                        <span class="user-card-value">{{ optional($admin->campus)->campus_name ?? 'N/A' }}</span>
                                    </div>
                                    
                                    <div class="user-card-field">
                                        <span class="user-card-label">Created:</span>
                                        <span class="user-card-value">
                                            @if($admin->created_at)
                                                {{ $admin->created_at->format('M d, Y') }}
                                            @else
                                                <span class="text-muted">
                                                    <i class="fas fa-exclamation-triangle"></i> 
                                                    No Creation Date
                                                </span>
                                            @endif
                                        </span>
                                    </div>
                                    
                                    <div class="user-card-field">
                                        <span class="user-card-label">Updated:</span>
                                        <span class="user-card-value">
                                            @if($admin->updated_at)
                                                {{ $admin->updated_at->format('M d, Y') }}
                                            @else
                                                <span class="text-muted">
                                                    <i class="fas fa-clock"></i> 
                                                    Never Updated
                                                </span>
                                            @endif
                                        </span>
                                    </div>
                                </div>
                                
                                <div class="user-card-actions">
                                    @if($loggedIn && $loggedIn->hasPermission('RolesAccess'))
                                        <button type="button"
                                            class="btn btn-sm btn-primary"
                                            data-bs-toggle="modal"
                                            data-bs-target="#rolesModal{{ $admin->admin_id }}">
                                            <i class="fas fa-user-tag"></i> Roles
                                        </button>
                                    @endif

                                    @if($loggedIn && $loggedIn->hasPermission('UserAccess'))
                                        <button type="button"
                                            class="btn btn-sm btn-warning"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editUserModal{{ $admin->admin_id }}">
                                            <i class="fas fa-edit"></i> Edit
                                        </button>
                                        <button type="button"
                                            class="btn btn-sm btn-danger"
                                            data-bs-toggle="modal"
                                            data-bs-target="#deleteUserModal{{ $admin->admin_id }}">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                    
                    <!-- Pagination -->
                    <div id="pagination-container" class="d-flex justify-content-center mt-3">
              <div class="pagination-wrapper">
                {{ $users->appends(request()->query())->links('pagination.custom') }}
              </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add User Modal -->
<div class="modal fade" id="addUserModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <form action="{{ route('users.store') }}" method="POST">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title">Add User</h5>
          <button type="button"
                  class="btn-close"
                  data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          {{-- Show validation errors --}}
          @if ($errors->any())
            <div class="alert alert-danger">
              <ul class="mb-0">
                @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
              </ul>
            </div>
            <script>
              // Auto-open modal if there are errors
              document.addEventListener("DOMContentLoaded", function() {
                new bootstrap.Modal(document.getElementById('addUserModal')).show();
              });
            </script>
          @endif
          <div class="row">
            <div class="col-md-6 mb-3">
              <label for="first_name" class="form-label">First Name <span class="text-danger">*</span></label>
              <input type="text"
                     name="first_name"
                     id="first_name"
                     class="form-control @error('first_name') is-invalid @enderror"
                     placeholder="First Name"
                     required
                     value="{{ old('first_name') }}">
              @error('first_name')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-md-6 mb-3">
              <label for="last_name" class="form-label">Last Name <span class="text-danger">*</span></label>
              <input type="text"
                     name="last_name"
                     id="last_name"
                     class="form-control @error('last_name') is-invalid @enderror"
                     placeholder="Last Name"
                     required
                     value="{{ old('last_name') }}">
              @error('last_name')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
          </div>
          <div class="mb-3">
            <label for="middle_name" class="form-label">Middle Name (Optional)</label>
            <input type="text"
                   name="middle_name"
                   id="middle_name"
                   class="form-control @error('middle_name') is-invalid @enderror"
                   placeholder="Middle Name (optional - leave blank if none)"
                   value="{{ old('middle_name') }}">
            @error('middle_name')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            <small class="form-text text-muted">You can leave this field empty if the user doesn't have a middle name.</small>
          </div>
          <div class="mb-3">
            <label for="email_input" class="form-label">Email Address <span class="text-danger">*</span></label>
            <input type="email"
                   name="email"
                   id="email_input"
                   class="form-control @error('email') is-invalid @enderror"
                   placeholder="Email Address"
                   required
                   value="{{ old('email') }}">
            <div id="email_feedback" class="invalid-feedback" style="display: none;"></div>
            <div id="email_success" class="valid-feedback" style="display: none;">Email is available!</div>
            @error('email')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
          <div class="mb-3">
            {{-- Password is generated automatically --}}
            <div class="alert alert-info mb-0">
              Password will be generated automatically and sent to the user's email.
            </div>
          </div>
          <div class="mb-3">
            <label for="role_id" class="form-label">Select Role <span class="text-danger">*</span></label>
            <select name="role_id"
                    id="role_id"
                    class="form-select"
                    required>
              @foreach ($roles->where('status', 'active') as $role)
                @if($role->role_type === 'SuperAdmin'
                    && optional($loggedIn->roles->first())->role_type !== 'SuperAdmin')
                  @continue
                @endif
                <option value="{{ $role->role_id }}">
                  {{ ucfirst($role->role_type) }}
                </option>
              @endforeach
            </select>
          </div>
          <div class="mb-3">
            <label for="campus_id" class="form-label">Select Campus</label>
            <select name="campus_id"
                    id="campus_id"
                    class="form-select"
                    required>
              <option value="">Select Campus</option>
              @foreach ($campuses as $campus)
                <option value="{{ $campus->campus_id }}" {{ old('campus_id') == $campus->campus_id ? 'selected' : '' }}>
                  {{ $campus->campus_name }}
                </option>
              @endforeach
            </select>
          </div>
        </div><!-- /.modal-body -->
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">
            Create User
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Role Management Modals -->
@foreach ($users as $admin)
  @php $currentRole = optional($admin->roles)->first(); @endphp
  {{-- Remove the SuperAdmin restriction so all users can be changed --}}
  <div class="modal fade" id="rolesModal{{ $admin->admin_id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <form action="{{ url('/dan/admin/' . $admin->admin_id . '/role') }}" method="POST">
          @csrf @method('PUT')
          <div class="modal-header">
            <h5 class="modal-title">Manage Role for {{ $admin->first_name }} {{ $admin->last_name }}</h5>
            <button class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <div class="mb-3">
              <label class="form-label">Select Role</label>
              <select class="form-select"
                      name="role_id"
                      id="roleSelect{{ $admin->admin_id }}"
                      onchange="updatePermissionsList('{{ $admin->admin_id }}')">
                @foreach ($roles->where('status', 'active') as $role)
                  <option value="{{ $role->role_id }}"
                          data-permissions='@json($role->permissions->pluck("permission_access")->toArray())'
                          @if($currentRole && $currentRole->role_id == $role->role_id) selected @endif>
                    {{ ucfirst($role->role_type) }}
                  </option>
                @endforeach
              </select>
            </div>
            <h6>Permissions for the selected role:</h6>
            <ul id="permissionsList{{ $admin->admin_id }}">
              @php
                $selectedRole = $currentRole;
                $rolePermissions = $selectedRole ? $selectedRole->permissions : collect();
              @endphp
              @if($selectedRole && $rolePermissions->count())
                @foreach($rolePermissions as $perm)
                  <li>{{ $perm->label ?? $perm->permission_access }}</li>
                @endforeach
              @else
                <li><em>No permissions assigned.</em></li>
              @endif
            </ul>
          </div>
          <div class="modal-footer">
            <button type="submit" class="btn btn-primary">Save Role</button>
          </div>
        </form>
      </div>
    </div>
  </div>
@endforeach

<!-- Edit User Modals -->
@foreach ($users as $admin)
    @if($loggedIn && $loggedIn->hasPermission('UserAccess'))
    <div class="modal fade" id="editUserModal{{ $admin->admin_id }}" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
          <form action="{{ route('users.update', $admin->admin_id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="modal-header">
              <h5 class="modal-title">Edit User: {{ $admin->first_name }} {{ $admin->last_name }}</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
              <div class="row">
                <div class="col-md-6 mb-3">
                  <input type="text"
                         name="first_name"
                         class="form-control"
                         placeholder="First Name"
                         required
                         value="{{ $admin->first_name }}">
                </div>
                <div class="col-md-6 mb-3">
                  <input type="text"
                         name="last_name"
                         class="form-control"
                         placeholder="Last Name"
                         required
                         value="{{ $admin->last_name }}">
                </div>
              </div>
              <div class="mb-3">
                <input type="text"
                       name="middle_name"
                       class="form-control"
                       placeholder="Middle Name (optional - leave blank if none)"
                       value="{{ $admin->middle_name }}">
                <div class="form-text">You can leave this field empty if the user doesn't have a middle name</div>
              </div>
              <div class="mb-3">
                <input type="email"
                       name="email"
                       id="email_input_edit_{{ $admin->admin_id }}"
                       class="form-control"
                       placeholder="Email Address"
                       required
                       value="{{ $admin->email }}"
                       data-admin-id="{{ $admin->admin_id }}">
                <div id="email_feedback_edit_{{ $admin->admin_id }}" class="invalid-feedback" style="display: none;"></div>
                <div id="email_success_edit_{{ $admin->admin_id }}" class="valid-feedback" style="display: none;">Email is available!</div>
              </div>
              <div class="mb-3">
                <label for="campus_id_edit_{{ $admin->admin_id }}" class="form-label">Select Campus</label>
                <select name="campus_id"
                        id="campus_id_edit_{{ $admin->admin_id }}"
                        class="form-select"
                        required>
                  <option value="">Select Campus</option>
                  @foreach ($campuses as $campus)
                    <option value="{{ $campus->campus_id }}" {{ $admin->campus_id == $campus->campus_id ? 'selected' : '' }}>
                      {{ $campus->campus_name }}
                    </option>
                  @endforeach
                </select>
              </div>
              {{-- Optionally add more fields as needed --}}
            </div>
            <div class="modal-footer">
              <button type="submit" class="btn btn-warning">Save Changes</button>
            </div>
          </form>
        </div>
      </div>
    </div>
    @endif
@endforeach

  }
</script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const campusSelect = document.querySelector('select[name="campus_id"]');
    const tableBody = document.getElementById('adminTableBody');
    let debounceTimer = null;

    function fetchResults() {
        const search = searchInput.value;
        const campus_id = campusSelect ? campusSelect.value : '';
        fetch(`{{ route('dan.admin.ajaxsearch') }}?search=${encodeURIComponent(search)}&campus_id=${encodeURIComponent(campus_id)}`)
            .then(response => response.json())
            .then(function(data) {
                tableBody.innerHTML = data.html;
                // Update pagination if it exists
                const paginationContainer = document.getElementById('pagination-container');
                if (paginationContainer && data.pagination) {
                    paginationContainer.querySelector('.pagination-wrapper').innerHTML = data.pagination;
                }
            });
    }

  searchInput.addEventListener('input', function() {
    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(function() {
      // Always reset to page 1 when searching
      const url = new URL(window.location.href);
      url.searchParams.set('page', 1);
      window.history.replaceState({}, '', url);
      fetchResults();
    }, 200);
  });

  if (campusSelect) {
    campusSelect.addEventListener('change', function() {
      // Always reset to page 1 when changing campus
      const url = new URL(window.location.href);
      url.searchParams.set('page', 1);
      window.history.replaceState({}, '', url);
      fetchResults();
    });
  }
});
</script>

<script>
// Email validation for Add User Modal and Edit User Modals
document.addEventListener('DOMContentLoaded', function() {
    // Handle Add User Modal
    setupEmailValidation('email_input', 'email_feedback', 'email_success', '#addUserModal button[type="submit"]');
    
    // Handle Edit User Modals
    const editEmailInputs = document.querySelectorAll('[id^="email_input_edit_"]');
    editEmailInputs.forEach(function(input) {
        const adminId = input.getAttribute('data-admin-id');
        const feedbackId = 'email_feedback_edit_' + adminId;
        const successId = 'email_success_edit_' + adminId;
        const submitSelector = '#editUserModal' + adminId + ' button[type="submit"]';
        
        setupEmailValidation(input.id, feedbackId, successId, submitSelector, adminId);
    });

    function setupEmailValidation(inputId, feedbackId, successId, submitSelector, adminId = null) {
        const emailInput = document.getElementById(inputId);
        const emailFeedback = document.getElementById(feedbackId);
        const emailSuccess = document.getElementById(successId);
        const submitButton = document.querySelector(submitSelector);
        let emailCheckTimeout;

        if (!emailInput) return;

        emailInput.addEventListener('input', function() {
            const email = this.value.trim();
            
            // Clear previous timeout
            clearTimeout(emailCheckTimeout);
            
            // Hide feedback messages
            if (emailFeedback) {
                emailFeedback.style.display = 'none';
            }
            if (emailSuccess) {
                emailSuccess.style.display = 'none';
            }
            emailInput.classList.remove('is-invalid', 'is-valid');
            
            // If field is empty, reset state
            if (email === '') {
                if (submitButton) submitButton.disabled = false;
                return;
            }
            
            // Check if email format is valid
            if (!isValidEmail(email)) {
                // Show immediate feedback for invalid format
                emailInput.classList.add('is-invalid');
                if (emailFeedback) {
                    emailFeedback.textContent = 'Please enter a valid email format (e.g., user@example.com)';
                    emailFeedback.style.display = 'block';
                }
                if (submitButton) submitButton.disabled = true;
                return;
            }
            
            // Email format is valid, proceed with server verification
            emailCheckTimeout = setTimeout(function() {
                checkEmailAvailability(email, emailInput, emailFeedback, emailSuccess, submitButton, adminId);
            }, 500);
        });
    }

    function isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }

    function checkEmailAvailability(email, emailInput, emailFeedback, emailSuccess, submitButton, adminId = null) {
        // Show loading state
        emailInput.classList.add('is-validating', 'email-checking');
        
        const requestData = { email: email };
        if (adminId) {
            requestData.admin_id = adminId;
        }
        
        fetch('{{ route("users.check-email") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || 
                               document.querySelector('input[name="_token"]')?.value
            },
            body: JSON.stringify(requestData)
        })
        .then(response => response.json())
        .then(data => {
            emailInput.classList.remove('is-validating', 'email-checking');
            
            if (data.exists || !data.valid) {
                // Email already exists in database OR email is invalid/doesn't exist
                emailInput.classList.add('is-invalid');
                if (emailFeedback) {
                    emailFeedback.textContent = data.message;
                    emailFeedback.style.display = 'block';
                }
                if (submitButton) submitButton.disabled = true;
                
                // Show specific error icons based on the type of error
                if (data.message.includes('disposable')) {
                    emailInput.setAttribute('title', 'Disposable email addresses are not allowed');
                } else if (data.message.includes('does not exist')) {
                    emailInput.setAttribute('title', 'This email address does not exist');
                } else if (data.message.includes('already registered')) {
                    emailInput.setAttribute('title', 'This email is already registered in the system');
                }
            } else {
                // Email is available and valid
                emailInput.classList.add('is-valid');
                if (emailSuccess) {
                    emailSuccess.textContent = data.message;
                    emailSuccess.style.display = 'block';
                }
                if (submitButton) submitButton.disabled = false;
                emailInput.setAttribute('title', 'Email verified successfully');
            }
        })
        .catch(error => {
            console.error('Error checking email:', error);
            emailInput.classList.remove('is-validating', 'email-checking');
            
            // Show error state
            emailInput.classList.add('is-invalid');
            if (emailFeedback) {
                emailFeedback.textContent = 'Unable to verify email. Please check your connection and try again.';
                emailFeedback.style.display = 'block';
            }
            if (submitButton) submitButton.disabled = true;
        });
    }

    // Table sorting functionality
    function initializeTableSorting() {
        const table = document.getElementById('usersTable');
        const headers = table.querySelectorAll('th.sortable');
        
        headers.forEach(header => {
            const sortAsc = header.querySelector('.sort-asc');
            const sortDesc = header.querySelector('.sort-desc');
            const column = header.dataset.column;
            
            sortAsc.addEventListener('click', (e) => {
                e.stopPropagation();
                sortTable(column, 'asc');
                updateSortIcons(header, 'asc');
            });
            
            sortDesc.addEventListener('click', (e) => {
                e.stopPropagation();
                sortTable(column, 'desc');
                updateSortIcons(header, 'desc');
            });
        });
    }
    
    function sortTable(column, direction) {
        const table = document.getElementById('usersTable');
        const tbody = table.querySelector('tbody');
        const rows = Array.from(tbody.querySelectorAll('tr'));
        
        // Get column index
        const headers = table.querySelectorAll('th');
        let columnIndex = 0;
        headers.forEach((header, index) => {
            if (header.dataset.column === column) {
                columnIndex = index;
            }
        });
        
        // Sort rows
        rows.sort((a, b) => {
            const aValue = a.cells[columnIndex].textContent.trim();
            const bValue = b.cells[columnIndex].textContent.trim();
            
            // Handle dates specifically
            if (column === 'created' || column === 'updated') {
                const aDate = new Date(aValue);
                const bDate = new Date(bValue);
                return direction === 'asc' ? aDate - bDate : bDate - aDate;
            }
            
            // Handle numeric sorting if both values are numbers
            const aNum = parseFloat(aValue.replace(/[^\d.-]/g, ''));
            const bNum = parseFloat(bValue.replace(/[^\d.-]/g, ''));
            
            if (!isNaN(aNum) && !isNaN(bNum)) {
                return direction === 'asc' ? aNum - bNum : bNum - aNum;
            }
            
            // String comparison
            return direction === 'asc' 
                ? aValue.localeCompare(bValue, undefined, { numeric: true, sensitivity: 'base' })
                : bValue.localeCompare(aValue, undefined, { numeric: true, sensitivity: 'base' });
        });
        
        // Re-append sorted rows
        rows.forEach(row => tbody.appendChild(row));
    }
    
    function updateSortIcons(activeHeader, direction) {
        // Remove all sort classes
        document.querySelectorAll('th.sortable').forEach(header => {
            header.classList.remove('asc', 'desc');
        });
        
        // Add class to active header
        activeHeader.classList.add(direction);
    }
    
    // Initialize sorting when page loads
    initializeTableSorting();
});
</script>

<style>
.is-validating {
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%236c757d'%3e%3cpath d='M8 0a8 8 0 1 0 0 16A8 8 0 0 0 8 0zM7 3a1 1 0 0 1 2 0v4a1 1 0 0 1-2 0V3zm1 7a1 1 0 1 1 0 2 1 1 0 0 1 0-2z'/%3e%3c/svg%3e");
    background-repeat: no-repeat;
    background-position: right calc(0.375em + 0.1875rem) center;
    background-size: calc(0.75em + 0.375rem) calc(0.75em + 0.375rem);
    animation: pulse 1.5s ease-in-out infinite;
}

@keyframes pulse {
    0% { opacity: 1; }
    50% { opacity: 0.5; }
    100% { opacity: 1; }
}

.valid-feedback {
    width: 100%;
    margin-top: 0.25rem;
    font-size: 0.875em;
    color: #28a745;
}

.is-valid {
    border-color: #28a745;
    padding-right: calc(1.5em + 0.75rem);
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 8 8'%3e%3cpath fill='%2328a745' d='m2.3 6.73.94-.94a.996.996 0 1 1 1.41 1.41l-1.66 1.66a.71.71 0 0 1-1-.02l-2.37-2.37a.996.996 0 1 1 1.41-1.41l1.27 1.27z'/%3e%3c/svg%3e");
    background-repeat: no-repeat;
    background-position: right calc(0.375em + 0.1875rem) center;
    background-size: calc(0.75em + 0.375rem) calc(0.75em + 0.375rem);
}

.email-checking {
    position: relative;
}

.email-checking::after {
    content: "Verifying email existence...";
    position: absolute;
    bottom: -20px;
    left: 0;
    font-size: 0.75rem;
    color: #6c757d;
    font-style: italic;
}

/* Enhanced email validation styles */
.email-verification-container {
    position: relative;
}

.email-status-icon {
    position: absolute;
    right: 10px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 1rem;
    z-index: 10;
}

.email-status-icon.checking {
    color: #6c757d;
    animation: spin 1s linear infinite;
}

.email-status-icon.valid {
    color: #28a745;
}

.email-status-icon.invalid {
    color: #dc3545;
}

@keyframes spin {
    0% { transform: translateY(-50%) rotate(0deg); }
    100% { transform: translateY(-50%) rotate(360deg); }
}

/* Email verification progress indicator */
.email-verification-progress {
    position: absolute;
    bottom: -25px;
    left: 0;
    right: 0;
    font-size: 0.75rem;
    color: #6c757d;
    font-style: italic;
    display: none;
}

.email-verification-progress.checking {
    display: block;
    color: #007bff;
}

.email-verification-progress.valid {
    display: block;
    color: #28a745;
}

.email-verification-progress.invalid {
    display: block;
    color: #dc3545;
}

/* Enhanced feedback for different error types */
.form-control.disposable-email {
    border-color: #fd7e14;
    background-color: #fff3cd;
}

.form-control.nonexistent-email {
    border-color: #dc3545;
    background-color: #f8d7da;
}

.form-control.duplicate-email {
    border-color: #6f42c1;
    background-color: #e2e3f3;
}
</style>

<!-- Success Modal -->
@if(session('success'))
  <div class="modal fade" id="successModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Success</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">{{ session('success') }}</div>
      </div>
    </div>
  </div>
  <script>
    document.addEventListener("DOMContentLoaded", () => {
      const modal = new bootstrap.Modal(document.getElementById('successModal'));
      modal.show();
    });
  </script>
@endif

<!-- Error Modal -->
@if(session('error'))
  <div class="modal fade" id="errorModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title text-danger">Error</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">{{ session('error') }}</div>
      </div>
    </div>
  </div>
  <script>
    document.addEventListener("DOMContentLoaded", () => {
      const modal = new bootstrap.Modal(document.getElementById('errorModal'));
      modal.show();
    });
  </script>
@endif

<!-- Delete User Modals -->
@foreach ($users as $admin)
  <div class="modal fade" id="deleteUserModal{{ $admin->admin_id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <form action="{{ route('users.destroy', $admin->admin_id) }}" method="POST">
          @csrf
          @method('DELETE')
          <div class="modal-header">
            <h5 class="modal-title">Delete User</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            Are you sure you want to delete {{ $admin->first_name }} {{ $admin->last_name }}?
            <div class="mt-2 text-muted">
              <small><strong>Note:</strong> If this user has created data in the system, you'll see an error message with instructions on how to proceed.</small>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-danger">Delete</button>
          </div>
        </form>
      </div>
    </div>
  </div>
@endforeach

@endsection
