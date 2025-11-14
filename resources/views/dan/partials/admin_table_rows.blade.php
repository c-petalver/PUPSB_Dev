{{-- filepath: c:\Users\jbilo\Documents\Laravel\StatsBulletin\StatsBulletin\resources\views\dan\partials\admin_table_rows.blade.php --}}
@foreach ($users as $admin)
    @php $currentRole = optional($admin->roles)->first(); @endphp
    <tr>
        <td style="width: 15%;">{{ $admin->first_name }} {{ $admin->last_name }}</td>
        <td style="width: 15%;">{{ $admin->email }}</td>
        <td style="width: 10%;">{{ $currentRole ? ucfirst($currentRole->role_type) : 'No Role' }}</td>
        <td style="width: 15%;">{{ optional($admin->campus)->campus_name }}</td>
        <td style="width: 12%;">{{ $admin->created_at }}</td>
        <td style="width: 12%;">{{ $admin->updated_at }}</td>
        <td style="width: 21%;" class="d-flex justify-content-center gap-2">
            @if(auth()->guard('admin')->user() && auth()->guard('admin')->user()->hasPermission('RolesAccess'))
                <button type="button"
                        class="btn btn-sm btn-primary"
                        data-bs-toggle="modal"
                        data-bs-target="#rolesModal{{ $admin->admin_id }}">
                    Roles
                </button>
            @endif

            @if(auth()->guard('admin')->user() && auth()->guard('admin')->user()->hasPermission('UserAccess'))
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
