@extends('layouts.app')
@section('content')
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin List</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Custom Overrides -->
  <style>
    .bg-primary,
    .btn-primary {
      background-color: maroon !important;
      border-color: maroon !important;
    }
    .card, 
    .card-header, 
    .table, 
    .modal-content {
      border-color: #D97706 !important;
    }
    .table th, .table td {
      border-color: #D97706 !important;
    }
    .btn-secondary {
      background-color: #D97706 !important;
      border-color: #D97706 !important;
      color: #fff !important;
    }
    .btn-close {
      filter: invert(0.5) sepia(1) saturate(5) hue-rotate(10deg); 
    }
  </style>
</head>
<body>
  <div class="container-fluid px-4 py-4">
    {{-- Uncomment for debugging if needed --}}
    {{-- 
    @php
      $loggedInAdmin = auth()->guard('admin')->user();
      dd($loggedInAdmin->toArray(), $loggedInAdmin->roles->toArray());
    @endphp 
    --}}
    <div class="row justify-content-center">
      <div class="col-lg-12">
        <div class="card shadow-lg">
          <div class="card-header bg-primary text-white text-center">
            <h5 class="mb-0">Admin List</h5>
          </div>
          <div class="card-body">
            <input type="text" id="searchInput" class="form-control mb-3" placeholder="Search admins...">
            <div class="table-responsive">
              <table class="table table-striped table-hover text-center align-middle">
                <thead class="table-dark">
                  <tr>
                    <th>#</th>
                    <th>Admin ID</th>
                    <th>Username</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Current Role</th>
                    <th>Created At</th>
                    <th>Updated At</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody id="adminTableBody">
                  @foreach ($users as $admin)
                    @php
                      $currentRole = optional($admin->roles)->first();
                    @endphp
                    <tr>
                      <th>{{ $loop->iteration }}</th>
                      <td>{{ $admin->admin_id }}</td>
                      <td>{{ $admin->username }}</td>
                      <td>{{ $admin->first_name }} {{ $admin->last_name }}</td>
                      <td>{{ $admin->email }}</td>
                      <td>
                        {{ $currentRole ? ucfirst($currentRole->role_type) : 'No Role' }}
                      </td>
                      <td>{{ $admin->created_at }}</td>
                      <td>{{ $admin->updated_at }}</td>
                      <td>
                        {{-- Render "Roles" button if the logged-in admin has the RolesAccess permission --}}
                        @if(auth()->guard('admin')->check() && auth()->guard('admin')->user()->hasPermission('RolesAccess'))
                          <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#rolesModal{{ $admin->admin_id }}">
                            Roles
                          </button>
                        @endif
                      </td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div><!-- table-responsive -->
          </div><!-- card-body -->
        </div><!-- card -->
      </div><!-- col-lg-12 -->
    </div><!-- row -->
  </div><!-- container-fluid -->

  {{-- Modal for editing Roles for each admin --}}
  @foreach ($users as $admin)
    @php
      $currentRole = optional($admin->roles)->first();
    @endphp
    @if(!$currentRole || $currentRole->role_type !== 'SuperAdmin')
      <div class="modal fade" id="rolesModal{{ $admin->admin_id }}" tabindex="-1" aria-labelledby="rolesModalLabel{{ $admin->admin_id }}" aria-hidden="true">
        <div class="modal-dialog">
          <div class="modal-content">
            {{-- Form to update the admin's role --}}
            <form action="{{ url('/dan/admin/' . $admin->admin_id . '/role') }}" method="POST">
              @csrf
              @method('PUT')
              <div class="modal-header">
                <h5 class="modal-title" id="rolesModalLabel{{ $admin->admin_id }}">
                  Manage Role for {{ $admin->first_name }} {{ $admin->last_name }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <div class="mb-3">
                  <label for="roleSelect{{ $admin->admin_id }}" class="form-label">Select Role</label>
                  <select class="form-select" id="roleSelect{{ $admin->admin_id }}" name="role_id" onchange="updatePermissionsList('{{ $admin->admin_id }}')">
                    @foreach($roles as $role)
                      {{-- Hide the SuperAdmin option unless the logged-in admin is SuperAdmin --}}
                      @if($role->role_type === 'SuperAdmin' && (auth()->guard('admin')->check() && optional(auth()->guard('admin')->user()->roles->first())->role_type !== 'SuperAdmin'))
                        @continue
                      @endif
                      <option value="{{ $role->role_id }}"
                        data-permissions='@json($role->permissions->pluck("permission_access")->toArray())'
                        @if($currentRole && $currentRole->role_id == $role->role_id) selected @endif>
                        {{ ucfirst($role->role_type) }}
                      </option>
                    @endforeach
                  </select>
                </div>
                <div>
                  <h6>Permissions for the selected role:</h6>
                  <ul id="permissionsList{{ $admin->admin_id }}">
                    {{-- Permissions list populated via JavaScript --}}
                  </ul>
                </div>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Save Role</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    @endif
  @endforeach

  <!-- Success Modal (displayed when session('success') exists) -->
  <div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="successModalLabel">Success</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          {{ session('success') }}
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-primary" data-bs-dismiss="modal">OK</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  @if(session('success'))
  <script>
    document.addEventListener("DOMContentLoaded", function() {
      var successModal = new bootstrap.Modal(document.getElementById('successModal'));
      successModal.show();
    });
  </script>
  @endif

  <!-- JavaScript to update permissions list based on role selection -->
  <script>
    function updatePermissionsList(adminId) {
      var select = document.getElementById('roleSelect' + adminId);
      var permissionsList = document.getElementById('permissionsList' + adminId);
      var selectedOption = select.options[select.selectedIndex];
      var perms = selectedOption.getAttribute('data-permissions');
      try {
        var permissions = JSON.parse(perms);
      } catch (e) {
        var permissions = [];
      }
      permissionsList.innerHTML = '';
      if (permissions.length > 0) {
        permissions.forEach(function(perm) {
          var li = document.createElement('li');
          li.textContent = perm.split('_').map(word => word.charAt(0).toUpperCase() + word.slice(1).toLowerCase()).join(' ');
          permissionsList.appendChild(li);
        });
      } else {
        var li = document.createElement('li');
        li.textContent = 'No permissions';
        permissionsList.appendChild(li);
      }
    }

    document.querySelectorAll('[id^="rolesModal"]').forEach(function(modalElem) {
      modalElem.addEventListener('shown.bs.modal', function () {
        var adminId = modalElem.id.replace('rolesModal', '');
        updatePermissionsList(adminId);
      });
    });
  </script>
</body>
</html>
@endsection
