@extends('layouts.app')

@section('content')
<div class="container-fluid px-4 py-4">
    <!-- Instructions Card -->
    <div class="card mb-4 border-info shadow-sm">
        <div class="card-body bg-light">
            <h5 class="card-title text-info"><i class="fas fa-info-circle"></i> Template Management Instructions</h5>
            <ul class="mb-0">
                <li>View, add, edit, or delete template records using the buttons provided.</li>
                <li>Click <strong>Add Template</strong> to create a new entry. Enter the template name and description.</li>
                <li>Use the <strong>Edit</strong> button to update a template, or <strong>Delete</strong> to remove it.</li>
                <li>All changes are reflected immediately in the table below.</li>
                <li>If you need help, contact your system administrator or refer to the documentation.</li>
            </ul>
        </div>
    </div>
    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white text-center">
            <h5 class="mb-0">Template Management</h5>
        </div>
        <div class="card-body">
            <div class="d-flex justify-content-end mb-2">
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">Add Template</button>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover text-center">
                    <thead class="table-dark">
                        <tr>
                            <th>Template Name</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($templates as $template)
                        <tr>
                            <td>{{ $template->Name }}</td>
                            <td>{{ $template->Description ?? 'N/A' }}</td>
                            <td>
                                <span class="badge {{ $template->IsActive ? 'bg-success' : 'bg-danger' }}">
                                    {{ $template->IsActive ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="d-flex justify-content-center gap-2">
                                <button type="button"
                                    class="btn btn-warning btn-sm edit-btn"
                                    data-id="{{ $template->Id }}"
                                    data-name="{{ $template->Name }}"
                                    data-description="{{ $template->Description }}"
                                    data-active="{{ $template->IsActive }}">
                                    Edit
                                </button>
                                <button type="button"
                                    class="btn btn-danger btn-sm"
                                    data-bs-toggle="modal"
                                    data-bs-target="#deleteModal"
                                    data-id="{{ $template->Id }}"
                                    data-name="{{ $template->Name }}">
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
                {{ $templates->links() }}
            </div>
        </div>
    </div>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('management.templates.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">Add Template</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="template_name" class="form-label">Template Name</label>
                    <input type="text" 
                           name="name" 
                           id="template_name"
                           class="form-control" 
                           placeholder="Enter template name" 
                           required>
                </div>
                <div class="mb-3">
                    <label for="template_description" class="form-label">Description</label>
                    <textarea name="description" 
                           id="template_description"
                           class="form-control" 
                           placeholder="Enter template description"
                           rows="3"></textarea>
                </div>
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
                <h5 class="modal-title">Edit Template</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="edit_template_name" class="form-label">Template Name</label>
                    <input type="text" 
                           name="name" 
                           id="editTemplateName" 
                           class="form-control" 
                           required>
                </div>
                <div class="mb-3">
                    <label for="edit_template_description" class="form-label">Description</label>
                    <textarea name="description" 
                           id="editTemplateDescription" 
                           class="form-control"
                           rows="3"></textarea>
                </div>
                <div class="mb-3">
                    <label for="edit_template_active" class="form-label">Status</label>
                    <select name="is_active" id="editTemplateActive" class="form-control" required>
                        <option value="1">Active</option>
                        <option value="0">Inactive</option>
                    </select>
                </div>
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
                <p>Are you sure you want to delete this template?</p>
                <p><strong>Name:</strong> <span id="templateNameToDelete"></span></p>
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
    const editTemplateName = document.getElementById('editTemplateName');
    
    document.querySelectorAll('.edit-btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            const name = this.getAttribute('data-name');
            const description = this.getAttribute('data-description');
            const active = this.getAttribute('data-active');
            
            editTemplateName.value = name;
            document.getElementById('editTemplateDescription').value = description || '';
            document.getElementById('editTemplateActive').value = active;
            editForm.action = "{{ url('/management/templates') }}/" + id;
            editModal.show();
        });
    });

    // Delete modal logic
    const deleteModal = document.getElementById('deleteModal');
    const deleteForm = document.getElementById('deleteForm');
    const templateNameToDelete = document.getElementById('templateNameToDelete');
    
    deleteModal.addEventListener('show.bs.modal', function(event) {
        const button = event.relatedTarget;
        const id = button.getAttribute('data-id');
        const name = button.getAttribute('data-name');
        templateNameToDelete.textContent = name;
        deleteForm.action = "{{ url('/management/templates') }}/" + id;
    });
});
</script>
@endpush
@endsection
