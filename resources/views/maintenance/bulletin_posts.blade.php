@extends('layouts.app')


@section('content')
<div class="container-fluid px-4 py-4">
    <div class="card shadow-sm">
        <div class="card-body">
            <!-- Title centered in maroon -->
            <h5 class="text-center fw-bold mb-4" style="color: maroon;">Bulletin Post Management</h5>

            <!-- Button aligned right -->
            <div class="d-flex justify-content-end mb-3">
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addPostModal">New Post</button>
            </div>

            <!-- Table -->
            <div class="table-responsive">
                <table class="table table-bordered table-hover text-center align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>Title</th>
                            <th>Post Date</th>
                            <th>Published</th>
                            <th>Priority</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($posts as $post)
                        <tr>
                            <td>{{ $post->title }}</td>
                            <td>{{ \Carbon\Carbon::parse($post->post_date)->format('Y-m-d') }}</td>
                            <td>{{ $post->is_published ? 'Yes' : 'No' }}</td>
                            <td>{{ $post->priority == 1 ? 'High' : 'Normal' }}</td>
                            <td class="d-flex justify-content-center gap-2">
                                <button type="button"
                                    class="btn btn-info btn-sm view-post-btn"
                                    data-bs-toggle="modal"
                                    data-bs-target="#viewPostModal"
                                    data-title="{{ $post->title }}"
                                    data-content-b64="{{ base64_encode($post->content ?? '') }}"
                                    data-post_date="{{ \Carbon\Carbon::parse($post->post_date)->format('Y-m-d') }}"
                                    data-is_published="{{ $post->is_published }}"
                                    data-priority="{{ $post->priority }}"
                                    data-file_name="{{ $post->file_name ?? '' }}"
                                    data-post-id="{{ $post->post_id }}">
                                    View
                                </button>
                                <button type="button"
                                   class="btn btn-warning btn-sm edit-post-btn"
                                   data-bs-toggle="modal"
                                   data-bs-target="#editPostModal"
                                   data-post-id="{{ $post->post_id }}"
                                   data-title="{{ $post->title }}"
                                   data-content-b64="{{ base64_encode($post->content ?? '') }}"
                                   data-post_date="{{ \Carbon\Carbon::parse($post->post_date)->format('Y-m-d') }}"
                                   data-is_published="{{ $post->is_published }}"
                                   data-priority="{{ $post->priority }}"
                                   data-file_name="{{ $post->file_name ?? '' }}">
                                    Edit
                                </button>
                                <button type="button"
                                    class="btn btn-danger btn-sm"
                                    data-bs-toggle="modal"
                                    data-bs-target="#deletePostModal"
                                    data-post-id="{{ $post->post_id }}"
                                    data-post-title="{{ $post->title }}">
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
                {{ $posts->links() }}
            </div>
        </div>
    </div>
</div>

<!-- Add Post Modal -->
<div class="modal fade" id="addPostModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form action="{{ route('bulletin.posts.store') }}" method="POST" enctype="multipart/form-data" class="modal-content">
      @csrf
      <div class="modal-header">
        <h5 class="modal-title">Bulletin Post Form</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-2">
          <label class="form-label">Title</label>
          <input type="text" name="title" class="form-control" required>
        </div>
        <div class="mb-2">
          <label class="form-label">Content</label>
          <div class="mb-2 d-flex gap-2">
            <button type="button" class="btn btn-outline-secondary btn-sm" id="insertImageBtn">
              <i class="bx bx-image"></i> Insert Image
            </button>
            <button type="button" class="btn btn-outline-secondary btn-sm" id="insertFileBtn">
              <i class="bx bx-paperclip"></i> Insert File
            </button>
            <button type="button" class="btn btn-outline-secondary btn-sm" id="insertLinkBtn">
              <i class="bx bx-link"></i> Insert Link
            </button>
            <input type="file" id="imageInput" accept="image/*" style="display:none;">
            <input type="file" id="fileInput" style="display:none;">
          </div>
          <textarea name="content" id="contentTextarea" class="form-control" rows="3" placeholder="Type your content here..."></textarea>
        </div>
        <div class="mb-2">
          <label class="form-label">Post Date</label>
          <input type="date" name="post_date" class="form-control" required value="{{ \Carbon\Carbon::now()->format('Y-m-d') }}">
        </div>
        <div class="mb-2">
          <label class="form-label">Upload File</label>
          <input type="file" name="upload_file" class="form-control" required>
        </div>
        <div class="mb-2">
          <label class="form-label">Is Published?</label>
          <select name="is_published" class="form-select" required>
            <option value="1">Yes</option>
            <option value="0">No</option>
          </select>
        </div>
        <div class="mb-2">
          <label class="form-label">Priority</label>
          <select name="priority" class="form-select" required>
            <option value="0" selected>Normal</option>
            <option value="1">High</option>
          </select>
        </div>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary">Submit</button>
      </div>
    </form>
  </div>
</div>

<!-- View Post Modal -->
<div class="modal fade" id="viewPostModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Bulletin Preview</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body" id="viewPostBody">
        <!-- Content will be filled by JS -->
      </div>
    </div>
  </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deletePostModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form id="deletePostForm" method="POST" class="modal-content">
      @csrf
      @method('DELETE')
      <div class="modal-header">
        <h5 class="modal-title">Confirm Delete</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        Are you sure you want to delete post <strong id="postToDelete"></strong>?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-danger">Delete</button>
      </div>
    </form>
  </div>
</div>

<!-- Insert Link Modal -->
<div class="modal fade" id="insertLinkModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Insert Link</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-2">
          <label class="form-label">URL</label>
          <input type="url" id="insertLinkUrl" class="form-control" placeholder="https://example.com" required>
        </div>
        <div class="mb-2">
          <label class="form-label">Display Name</label>
          <input type="text" id="insertLinkName" class="form-control" placeholder="Click here" required>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" id="insertLinkConfirmBtn" class="btn btn-primary">Insert</button>
      </div>
    </div>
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

<!-- Edit Post Modal -->
<div class="modal fade" id="editPostModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form id="editPostForm" method="POST" enctype="multipart/form-data" class="modal-content">
      @csrf
      @method('PUT')
      <div class="modal-header">
        <h5 class="modal-title">Edit Bulletin Post</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="post_id" id="editPostId">
        <div class="mb-2">
          <label class="form-label">Title</label>
          <input type="text" name="title" id="editTitle" class="form-control" required>
        </div>
        <div class="mb-2">
          <label class="form-label">Content</label>
          <div class="mb-2 d-flex gap-2">
            <button type="button" class="btn btn-outline-secondary btn-sm" id="editInsertImageBtn">
              <i class="bx bx-image"></i> Insert Image
            </button>
            <button type="button" class="btn btn-outline-secondary btn-sm" id="editInsertFileBtn">
              <i class="bx bx-paperclip"></i> Insert File
            </button>
            <button type="button" class="btn btn-outline-secondary btn-sm" id="editInsertLinkBtn">
              <i class="bx bx-link"></i> Insert Link
            </button>
            <input type="file" id="editImageInput" accept="image/*" style="display:none;">
            <input type="file" id="editFileInput" style="display:none;">
          </div>
          <textarea name="content" id="editContentTextarea" class="form-control" rows="3" placeholder="Type your content here..."></textarea>
        </div>
        <div class="mb-2">
          <label class="form-label">Post Date</label>
          <input type="date" name="post_date" id="editPostDate" class="form-control" required>
        </div>
        <div class="mb-2">
          <label class="form-label">Replace File (optional)</label>
          <input type="file" name="upload_file" class="form-control">
          <div class="form-text" id="editCurrentFile"></div>
        </div>
        <div class="mb-2">
          <label class="form-label">Is Published?</label>
          <select name="is_published" id="editIsPublished" class="form-select" required>
            <option value="1">Yes</option>
            <option value="0">No</option>
          </select>
        </div>
        <div class="mb-2">
          <label class="form-label">Priority</label>
          <select name="priority" id="editPriority" class="form-select" required>
            <option value="0">Normal</option>
            <option value="1">High</option>
          </select>
        </div>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary">Update</button>
      </div>
    </form>
  </div>
</div>

<style>
    /* Modal stacking fixes */
    .modal {
        z-index: 1050 !important;
    }
    .modal-backdrop {
        z-index: 1040 !important;
    }
    /* Insert Link Modal should always be on top */
    #insertLinkModal {
        z-index: 1060 !important;
    }
    #insertLinkModal + .modal-backdrop {
        z-index: 1055 !important;
    }
</style>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Show notification modal if there's a success or error message
    @if(session('success') || session('error'))
      new bootstrap.Modal(document.getElementById('notificationModal')).show();
    @endif

    // Delete confirmation modal logic
    var deleteModal = document.getElementById('deletePostModal');
    var deleteForm = document.getElementById('deletePostForm');
    var postToDelete = document.getElementById('postToDelete');
    var deleteButtons = document.querySelectorAll('button[data-bs-target="#deletePostModal"]');

    deleteButtons.forEach(function(btn) {
        btn.addEventListener('click', function() {
            var postId = btn.getAttribute('data-post-id');
            var postTitle = btn.getAttribute('data-post-title');
            postToDelete.textContent = postTitle;
            deleteForm.action = "{{ route('bulletin.posts.destroy', 0) }}".replace('/0', '/' + postId);
        });
    });

    // View modal logic
    var viewModal = new bootstrap.Modal(document.getElementById('viewPostModal'));
    var viewPostBody = document.getElementById('viewPostBody');
    document.querySelectorAll('.view-post-btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var title = btn.dataset.title;
            var content = "";
            if (btn.dataset.contentB64) {
                try {
                    content = atob(btn.dataset.contentB64);
                } catch (e) {
                    content = '';
                }
            }
            var post_date = btn.dataset.post_date;
            var is_published = btn.dataset.is_published == "1" ? "Yes" : "No";
            var priority = btn.dataset.priority == "1" ? "High" : "Normal";
            var file_name = btn.dataset.file_name || "";

            // If file_name exists and is a PDF, show as images (pages)
            let fileImagesHtml = '';
            if (file_name && /\.(pdf)$/i.test(file_name)) {
                // The backend should provide an endpoint to get images for each page
                // For demo, assume /bulletin/posts/file-images/{post_id}
                // We'll fetch an array of image URLs and display them
                fetch(`/bulletin/posts/file-images/${btn.getAttribute('data-post-id')}`)
                    .then(res => res.json())
                    .then(data => {
                        if (Array.isArray(data.images) && data.images.length > 0) {
                            fileImagesHtml = data.images.map(url =>
                                `<img src="${url}" alt="Page Image" style="max-width:100%;margin-bottom:1rem;display:block;">`
                            ).join('');
                        } else {
                            fileImagesHtml = '<div class="text-danger">No preview available.</div>';
                        }
                        viewPostBody.innerHTML = `
                            <h4>${title}</h4>
                            <div>${content}</div>
                            <div>${fileImagesHtml}</div>
                            <hr>
                            <div><strong>Post Date:</strong> ${post_date}</div>
                            <div><strong>Published:</strong> ${is_published}</div>
                            <div><strong>Priority:</strong> ${priority}</div>
                            <div><strong>Uploaded File:</strong> ${file_name}</div>
                        `;
                    });
                // Show loading state until images are loaded
                viewPostBody.innerHTML = `
                    <h4>${title}</h4>
                    <div>${content}</div>
                    <div class="text-muted">Loading file preview...</div>
                    <hr>
                    <div><strong>Post Date:</strong> ${post_date}</div>
                    <div><strong>Published:</strong> ${is_published}</div>
                    <div><strong>Priority:</strong> ${priority}</div>
                    <div><strong>Uploaded File:</strong> ${file_name}</div>
                `;
            } else {
                // No file or not a PDF, just show content
                viewPostBody.innerHTML = `
                    <h4>${title}</h4>
                    <div>${content}</div>
                    <hr>
                    <div><strong>Post Date:</strong> ${post_date}</div>
                    <div><strong>Published:</strong> ${is_published}</div>
                    <div><strong>Priority:</strong> ${priority}</div>
                    <div><strong>Uploaded File:</strong> ${file_name}</div>
                `;
            }
        });
    });

    // Remove contentFileInput logic since file option is gone
    // Insert Image/File logic
    const insertImageBtn = document.getElementById('insertImageBtn');
    const insertFileBtn = document.getElementById('insertFileBtn');
    const insertLinkBtn = document.getElementById('insertLinkBtn');
    const imageInput = document.getElementById('imageInput');
    const fileInput = document.getElementById('fileInput');
    const contentTextarea = document.getElementById('contentTextarea');

    insertImageBtn.addEventListener('click', function() {
        imageInput.click();
    });

    insertFileBtn.addEventListener('click', function() {
        fileInput.click();
    });

    // Insert Link Modal logic
    const insertLinkModal = new bootstrap.Modal(document.getElementById('insertLinkModal'));
    const insertLinkUrl = document.getElementById('insertLinkUrl');
    const insertLinkName = document.getElementById('insertLinkName');
    const insertLinkConfirmBtn = document.getElementById('insertLinkConfirmBtn');

    insertLinkBtn.addEventListener('click', function() {
        insertLinkUrl.value = '';
        insertLinkName.value = '';
        insertLinkModal.show();
    });

    insertLinkConfirmBtn.addEventListener('click', function() {
        const url = insertLinkUrl.value.trim();
        const name = insertLinkName.value.trim() || 'Click here';
        if (!url) {
            insertLinkUrl.focus();
            return;
        }
        // Ensure URL has protocol
        const fullUrl = url.match(/^https?:\/\//) ? url : 'https://' + url;
        const safeUrl = fullUrl.replace(/"/g, '&quot;');
        const safeName = name.replace(/</g, '&lt;').replace(/>/g, '&gt;');
        const linkTag = `<a href="${safeUrl}" target="_blank" rel="noopener noreferrer" style="color:blue;text-decoration:underline;">${safeName}</a>\n`;
        insertAtCursor(contentTextarea, linkTag);
        insertLinkModal.hide();
    });

    imageInput.addEventListener('change', function() {
        if (this.files && this.files[0]) {
            const file = this.files[0];
            const reader = new FileReader();
            reader.onload = function(e) {
                // Insert image as base64 (for demo, for production use upload and insert URL)
                const imgTag = `<img src="${e.target.result}" alt="Inserted Image" style="max-width:100%;"/>\n`;
                insertAtCursor(contentTextarea, imgTag);
            };
            reader.readAsDataURL(file);
        }
        this.value = '';
    });

    fileInput.addEventListener('change', function() {
        if (this.files && this.files[0]) {
            const file = this.files[0];
            // Upload file via AJAX
            const formData = new FormData();
            formData.append('file', file);
            formData.append('_token', '{{ csrf_token() }}');
            fetch('{{ url("/bulletin/upload-attachment") }}', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.url) {
                    // Always insert as clickable download link
                    const fileTag = `<a href="${data.url}" download target="_blank" style="color:blue;text-decoration:underline;">${file.name}</a>\n`;
                    insertAtCursor(contentTextarea, fileTag);
                } else {
                    // Fallback: just show file name
                    const fileTag = `<a href="#" onclick="return false;" style="color:blue;text-decoration:underline;">${file.name}</a>\n`;
                    insertAtCursor(contentTextarea, fileTag);
                }
            })
            .catch(() => {
                // Fallback: just show file name
                const fileTag = `<a href="#" onclick="return false;" style="color:blue;text-decoration:underline;">${file.name}</a>\n`;
                insertAtCursor(contentTextarea, fileTag);
            });
        }
        this.value = '';
    });

    // Edit modal logic
    document.querySelectorAll('.edit-post-btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
            const postId = btn.getAttribute('data-post-id');
            const title = btn.getAttribute('data-title');
            let content = "";
            if (btn.getAttribute('data-content-b64')) {
                try {
                    content = atob(btn.getAttribute('data-content-b64'));
                } catch (e) {
                    content = '';
                }
            }
            const post_date = btn.getAttribute('data-post_date');
            const is_published = btn.getAttribute('data-is_published');
            const priority = btn.getAttribute('data-priority');
            const file_name = btn.getAttribute('data-file_name') || "";

            // Set form action
            const form = document.getElementById('editPostForm');
            form.action = "{{ route('bulletin.posts.update', 0) }}".replace('/0', '/' + postId);

            // Set values
            document.getElementById('editPostId').value = postId;
            document.getElementById('editTitle').value = title;
            document.getElementById('editContentTextarea').value = content;
            document.getElementById('editPostDate').value = post_date;
            document.getElementById('editIsPublished').value = is_published;
            document.getElementById('editPriority').value = priority;
            document.getElementById('editCurrentFile').innerHTML = file_name ? 'Current file: <strong>' + file_name + '</strong>' : '';
        });
    });

    // Insert Image/File/Link logic for Edit Modal
    const editInsertImageBtn = document.getElementById('editInsertImageBtn');
    const editInsertFileBtn = document.getElementById('editInsertFileBtn');
    const editInsertLinkBtn = document.getElementById('editInsertLinkBtn');
    const editImageInput = document.getElementById('editImageInput');
    const editFileInput = document.getElementById('editFileInput');
    const editContentTextarea = document.getElementById('editContentTextarea');

    editInsertImageBtn.addEventListener('click', function() {
        editImageInput.click();
    });

    editInsertFileBtn.addEventListener('click', function() {
        editFileInput.click();
    });

    // Use the same Insert Link Modal for both add/edit
    editInsertLinkBtn.addEventListener('click', function() {
        // Set a flag so we know which textarea to insert into
        window._insertLinkTarget = editContentTextarea;
        insertLinkUrl.value = '';
        insertLinkName.value = '';
        insertLinkModal.show();
    });

    editImageInput.addEventListener('change', function() {
        if (this.files && this.files[0]) {
            const file = this.files[0];
            const reader = new FileReader();
            reader.onload = function(e) {
                const imgTag = `<img src="${e.target.result}" alt="Inserted Image" style="max-width:100%;"/>\n`;
                insertAtCursor(editContentTextarea, imgTag);
            };
            reader.readAsDataURL(file);
        }
        this.value = '';
    });

    editFileInput.addEventListener('change', function() {
        if (this.files && this.files[0]) {
            const file = this.files[0];
            const formData = new FormData();
            formData.append('file', file);
            formData.append('_token', '{{ csrf_token() }}');
            fetch('{{ url("/bulletin/upload-attachment") }}', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.url) {
                    const fileTag = `<a href="${data.url}" download target="_blank" style="color:blue;text-decoration:underline;">${file.name}</a>\n`;
                    insertAtCursor(editContentTextarea, fileTag);
                } else {
                    const fileTag = `<a href="#" onclick="return false;" style="color:blue;text-decoration:underline;">${file.name}</a>\n`;
                    insertAtCursor(editContentTextarea, fileTag);
                }
            })
            .catch(() => {
                const fileTag = `<a href="#" onclick="return false;" style="color:blue;text-decoration:underline;">${file.name}</a>\n`;
                insertAtCursor(editContentTextarea, fileTag);
            });
        }
        this.value = '';
    });

    // Insert Link Modal logic (shared for add/edit)
    insertLinkConfirmBtn.addEventListener('click', function() {
        const url = insertLinkUrl.value.trim();
        const name = insertLinkName.value.trim() || 'Click here';
        if (!url) {
            insertLinkUrl.focus();
            return;
        }
        // Ensure URL has protocol
        const fullUrl = url.match(/^https?:\/\//) ? url : 'https://' + url;
        const safeUrl = fullUrl.replace(/"/g, '&quot;');
        const safeName = name.replace(/</g, '&lt;').replace(/>/g, '&gt;');
        const linkTag = `<a href="${safeUrl}" target="_blank" rel="noopener noreferrer" style="color:blue;text-decoration:underline;">${safeName}</a>\n`;
        // Insert into correct textarea
        if (window._insertLinkTarget) {
            insertAtCursor(window._insertLinkTarget, linkTag);
            window._insertLinkTarget = null;
        } else {
            insertAtCursor(contentTextarea, linkTag);
        }
        insertLinkModal.hide();
    });

    function insertAtCursor(textarea, text) {
        const start = textarea.selectionStart;
        const end = textarea.selectionEnd;
        const before = textarea.value.substring(0, start);
        const after  = textarea.value.substring(end, textarea.value.length);
        textarea.value = before + text + after;
        textarea.selectionStart = textarea.selectionEnd = start + text.length;
        textarea.focus();
    }
});
</script>
@endpush
