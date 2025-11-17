document.addEventListener('DOMContentLoaded', function() {
    // Live AJAX search
    const searchInput = document.getElementById('programSearch');
    const clearBtn = document.getElementById('clearSearch');
    let tableBody = document.getElementById('programsTableBody');
    if (!tableBody) {
        // fallback to first tbody
        tableBody = document.querySelector('table tbody');
    }
    let searchTimeout;

    function renderPrograms(programs) {
        let html = '';
        if (!programs || programs.length === 0) {
            html = '<tr><td colspan="4">No programs found.</td></tr>';
        } else {
            programs.forEach(program => {
                html += `<tr>
                    <td>${program.Name}</td>
                    <td>${program.Description ? program.Description : 'N/A'}</td>
                    <td><span class="badge ${program.IsActive ? 'bg-success' : 'bg-danger'}">${program.IsActive ? 'Active' : 'Inactive'}</span></td>
                    <td class="d-flex justify-content-center gap-2">
                        <button type="button" class="btn btn-warning btn-sm edit-btn" data-id="${program.Id}" data-name="${program.Name}" data-description="${program.Description}" data-active="${program.IsActive}">Edit</button>
                        <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteModal" data-id="${program.Id}" data-name="${program.Name}">Delete</button>
                    </td>
                </tr>`;
            });
        }
        tableBody.innerHTML = html;
    }

    function renderPagination(pagination) {
        const paginationDiv = document.getElementById('programsPagination');
        if (!paginationDiv) return;
        paginationDiv.innerHTML = '';
        if (!pagination || !pagination.links) return;
        let html = '<nav><ul class="pagination">';
        pagination.links.forEach(link => {
            // Detect prev/next arrows
            let rel = '';
            if (link.label.includes('«')) rel = 'prev';
            if (link.label.includes('»')) rel = 'next';
            if (link.url) {
                html += `<li class="page-item${link.active ? ' active' : ''}">
                    <a class="page-link" href="#" data-page="${getPageNumber(link.url)}"${rel ? ` rel=\"${rel}\"` : ''}>${link.label.replace(/&laquo;|&raquo;/g, rel ? '<span></span>' : '')}</a>
                </li>`;
            } else {
                html += `<li class="page-item disabled">
                    <span class="page-link"${rel ? ` rel=\"${rel}\"` : ''}>${link.label.replace(/&laquo;|&raquo;/g, rel ? '<span></span>' : '')}</span>
                </li>`;
            }
        });
        html += '</ul></nav>';
        paginationDiv.innerHTML = html;

        // Add click handlers
        paginationDiv.querySelectorAll('a.page-link').forEach(a => {
            a.addEventListener('click', function(e) {
                e.preventDefault();
                const page = this.getAttribute('data-page');
                searchPrograms(page);
            });
        });
    }

    function getPageNumber(url) {
        const match = url.match(/page=(\d+)/);
        return match ? match[1] : 1;
    }

    function togglePagination(isSearch) {
        const bladePag = document.getElementById('bladePagination');
        const ajaxPag = document.getElementById('programsPagination');
        if (isSearch) {
            if (bladePag) bladePag.style.display = 'none';
            if (ajaxPag) ajaxPag.style.display = '';
        } else {
            if (bladePag) bladePag.style.display = '';
            if (ajaxPag) ajaxPag.style.display = 'none';
        }
    }

    function searchPrograms(page = 1) {
        const query = searchInput.value.trim();
        const isSearch = query.length > 0;
        togglePagination(isSearch);
        if (!isSearch) return; // Don't do AJAX if not searching
        let url = `/management/programs/search?q=${encodeURIComponent(query)}&page=${page}`;
        fetch(url)
            .then(response => response.json())
            .then(data => {
                renderPrograms(data.programs.data || data.programs);
                renderPagination(data.programs);
            });
    }

    if (searchInput) {
        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            const query = searchInput.value.trim();
            if (query.length === 0) {
                togglePagination(false);
                location.reload(); // Reload to restore full list and pagination
                return;
            }
            searchTimeout = setTimeout(() => searchPrograms(1), 300);
        });
    }

    if (clearBtn) {
        clearBtn.addEventListener('click', function() {
            searchInput.value = '';
            togglePagination(false);
            location.reload();
            searchInput.focus();
        });
    }

    // Add modal elements
    const addModal = new bootstrap.Modal(document.getElementById('addModal'));
    const addForm = document.getElementById('addForm');
    const programNameInput = document.getElementById('program_name');
    const programDescriptionInput = document.getElementById('program_description');
    const duplicateWarning = document.getElementById('duplicateWarning');
    const addSubmitBtn = document.getElementById('addSubmitBtn');
    const addErrorAlert = document.getElementById('addErrorAlert');
    const addErrorList = document.getElementById('addErrorList');

    let duplicateCheckTimeout;

    // Real-time duplicate checking function
    function checkForDuplicate(name) {
        if (!name || name.trim().length < 2) {
            duplicateWarning.style.display = 'none';
            addSubmitBtn.disabled = false;
            programNameInput.classList.remove('is-invalid', 'is-valid');
            return;
        }

        // Add loading state
        addSubmitBtn.disabled = true;
        addSubmitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status"></span>Checking...';

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

        fetch('/management/programs/check-duplicate', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({ name: name.trim() })
        })
        .then(response => response.json())
        .then(data => {
            if (data.exists) {
                duplicateWarning.style.display = 'block';
                addSubmitBtn.disabled = true;
                addSubmitBtn.innerHTML = 'Add';
                programNameInput.classList.add('is-invalid');
                programNameInput.classList.remove('is-valid');
            } else {
                duplicateWarning.style.display = 'none';
                addSubmitBtn.disabled = false;
                addSubmitBtn.innerHTML = 'Add';
                programNameInput.classList.remove('is-invalid');
                programNameInput.classList.add('is-valid');
            }
        })
        .catch(error => {
            console.error('Error checking duplicate:', error);
            // In case of error, allow submission
            duplicateWarning.style.display = 'none';
            addSubmitBtn.disabled = false;
            addSubmitBtn.innerHTML = 'Add';
            programNameInput.classList.remove('is-invalid', 'is-valid');
        });
    }

    // Real-time duplicate checking on input
    programNameInput.addEventListener('input', function() {
        clearTimeout(duplicateCheckTimeout);
        duplicateCheckTimeout = setTimeout(() => {
            checkForDuplicate(this.value);
        }, 500); // Wait 500ms after user stops typing
    });

    // Clear validation errors when modal opens
    document.getElementById('addModal').addEventListener('show.bs.modal', function() {
        // Reset form
        addForm.reset();
        // Clear validation states
        programNameInput.classList.remove('is-invalid', 'is-valid');
        programDescriptionInput.classList.remove('is-invalid', 'is-valid');
        // Hide duplicate warning
        duplicateWarning.style.display = 'none';
        // Enable submit button
        addSubmitBtn.disabled = false;
        // Hide error alert
        addErrorAlert.classList.add('d-none');
        // Focus on name input
        setTimeout(() => programNameInput.focus(), 100);
    });

    // Show notification modal if there's a success or error message
    if (document.getElementById('notificationModal')) {
        new bootstrap.Modal(document.getElementById('notificationModal')).show();
    }

    // Check for validation errors and show add modal if there are errors
    if (addErrorAlert && addErrorList && addModal && window.validationData && window.validationData.hasErrors) {
        addModal.show();
        addErrorList.innerHTML = '';
        window.validationData.errors.forEach(error => {
            const li = document.createElement('li');
            li.textContent = error;
            addErrorList.appendChild(li);
        });
        addErrorAlert.classList.remove('d-none');
        
        if (window.validationData.nameError) {
            programNameInput.classList.add('is-invalid');
            document.getElementById('programNameFeedback').textContent = window.validationData.nameError;
        }
        
        if (window.validationData.descriptionError) {
            programDescriptionInput.classList.add('is-invalid');
            document.getElementById('programDescriptionFeedback').textContent = window.validationData.descriptionError;
        }
        
        if (window.validationData.oldName) {
            programNameInput.value = window.validationData.oldName;
        }
        
        if (window.validationData.oldDescription) {
            programDescriptionInput.value = window.validationData.oldDescription;
        }
    }

    const editModal = new bootstrap.Modal(document.getElementById('editModal'));
    const editForm = document.getElementById('editForm');
    const editProgramName = document.getElementById('editProgramName');
    const editDuplicateWarning = document.getElementById('editDuplicateWarning');
    const editSubmitBtn = document.getElementById('editSubmitBtn');
    let editDuplicateCheckTimeout;
    let currentEditId = null;

    // Function to check for duplicate in edit mode
    function checkForEditDuplicate(name, excludeId) {
        if (!name || name.trim().length < 2) {
            editDuplicateWarning.style.display = 'none';
            editSubmitBtn.disabled = false;
            editProgramName.classList.remove('is-invalid', 'is-valid');
            return;
        }

        // Add loading state
        editSubmitBtn.disabled = true;
        editSubmitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status"></span>Checking...';

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

        fetch('/management/programs/check-duplicate', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({ 
                name: name.trim(),
                id: excludeId 
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.exists) {
                editDuplicateWarning.style.display = 'block';
                editSubmitBtn.disabled = true;
                editSubmitBtn.innerHTML = 'Save Changes';
                editProgramName.classList.add('is-invalid');
                editProgramName.classList.remove('is-valid');
            } else {
                editDuplicateWarning.style.display = 'none';
                editSubmitBtn.disabled = false;
                editSubmitBtn.innerHTML = 'Save Changes';
                editProgramName.classList.remove('is-invalid');
                editProgramName.classList.add('is-valid');
            }
        })
        .catch(error => {
            console.error('Error checking duplicate:', error);
            // In case of error, allow submission
            editDuplicateWarning.style.display = 'none';
            editSubmitBtn.disabled = false;
            editSubmitBtn.innerHTML = 'Save Changes';
            editProgramName.classList.remove('is-invalid', 'is-valid');
        });
    }

    // Real-time duplicate checking for edit modal
    editProgramName.addEventListener('input', function() {
        clearTimeout(editDuplicateCheckTimeout);
        editDuplicateCheckTimeout = setTimeout(() => {
            checkForEditDuplicate(this.value, currentEditId);
        }, 500);
    });

    // Event delegation for edit buttons (since they might be dynamically created)
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('edit-btn')) {
            const btn = e.target;
            const id = btn.getAttribute('data-id');
            const name = btn.getAttribute('data-name');
            const description = btn.getAttribute('data-description');
            const active = btn.getAttribute('data-active');
            
            // Store current edit ID for duplicate checking
            currentEditId = id;
            
            // Reset validation states
            editProgramName.classList.remove('is-invalid', 'is-valid');
            document.getElementById('editProgramDescription').classList.remove('is-invalid', 'is-valid');
            editDuplicateWarning.style.display = 'none';
            editSubmitBtn.disabled = false;
            
            // Populate form
            editProgramName.value = name;
            document.getElementById('editProgramDescription').value = description || '';
            document.getElementById('editProgramActive').value = active;
            editForm.action = window.location.origin + "/management/programs/" + id;
            editModal.show();
        }
    });

    // Delete modal logic
    const deleteModal = document.getElementById('deleteModal');
    const deleteForm = document.getElementById('deleteForm');
    const programNameToDelete = document.getElementById('programNameToDelete');
    
    deleteModal.addEventListener('show.bs.modal', function(event) {
        const button = event.relatedTarget;
        const id = button.getAttribute('data-id');
        const name = button.getAttribute('data-name');
        
        console.log('Delete modal opened for:', { id, name }); // Debug log
        
        programNameToDelete.textContent = name;
        deleteForm.action = window.location.origin + "/management/programs/" + id;
        
        console.log('Form action set to:', deleteForm.action); // Debug log
    });
});
