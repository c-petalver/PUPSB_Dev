@extends('layouts.app')

@section('content')
<style>
    /* Modal styling for notifications */
    .modal-backdrop {
        z-index: 100004 !important;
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
        
        .card-header h5 {
            font-size: 1rem;
        }
    }
    
    /* Completely hide ALL alert boxes except those in modals */
    .alert,
    .alert-danger,
    .alert-warning,
    .alert-info,
    .alert-success,
    div[class*="alert"] {
        display: none !important;
        opacity: 0 !important;
        visibility: hidden !important;
        height: 0 !important;
        overflow: hidden !important;
        margin: 0 !important;
        padding: 0 !important;
    }
    
    /* Only show alerts inside our notification modal */
    #notificationModal .alert,
    #notificationModal .alert-danger,
    #notificationModal .alert-warning,
    #notificationModal .alert-info,
    #notificationModal .alert-success,
    #notificationModal div[class*="alert"] {
        display: block !important;
        opacity: 1 !important;
        visibility: visible !important;
        height: auto !important;
        overflow: visible !important;
        margin: revert !important;
        padding: revert !important;
    }
</style>

{{-- Force clear Laravel error handling completely --}}
@php
    // Completely disable any error display - we only want modal errors
    $errors = new \Illuminate\Support\MessageBag();
    // Clear any Laravel validation errors completely
    if(session()->has('errors')) {
        session()->forget('errors');
    }
    // Only show modal if we have session-based messages (not validation errors)
    // Also check for URL parameter success message
    $urlSuccess = request()->get('success');
    $showModal = session('success') || session('error') || $urlSuccess;
@endphp

@if($showModal)
    <div class="modal fade" id="notificationModal" tabindex="-1" aria-labelledby="notificationModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header {{ (session('success') || $urlSuccess) ? 'bg-success' : 'bg-danger' }} text-white">
                    <h5 class="modal-title" id="notificationModalLabel">
                        @if(session('success') || $urlSuccess) Success @else Error @endif
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    @if(session('success'))
                        {!! nl2br(e(session('success'))) !!}
                    @elseif($urlSuccess)
                        {!! nl2br(e($urlSuccess)) !!}
                    @elseif(session('error'))
                        {!! session('error') !!}
                    @endif
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
@endif

<div class="container-fluid px-4 py-4">
    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white text-center">
            <h5 class="mb-0">Upload Statistics Data</h5>
        </div>
        <div class="card-body">
            <form action="/admin/upload/simple" method="POST" enctype="multipart/form-data" id="simpleUploadForm">
                @csrf
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="excel_file" class="form-label">Select Excel File <span class="text-danger">*</span></label>
                        <input type="file" name="excel_file" id="excel_file" class="form-control" required accept=".xlsx,.xls,.csv" />
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="template_id" class="form-label">Template <span class="text-danger">*</span></label>
                        <select name="template_id" id="template_id" class="form-select" required>
                            <option value="">Select Template</option>
                            @foreach($templates as $template)
                                <option value="{{ $template->Id }}">{{ $template->Name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="campus_id" class="form-label">Campus <span class="text-danger">*</span></label>
                        <select name="campus_id" id="campus_id" class="form-select" required>
                            <option value="">Select Campus</option>
                            @foreach(\App\Models\Campus::all() as $campus)
                                <option value="{{ $campus->campus_id }}">{{ $campus->campus_name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="school_year_id" class="form-label">School Year <span class="text-danger">*</span></label>
                        <select name="school_year_id" id="school_year_id" class="form-select" required>
                            <option value="">Select School Year</option>
                            @foreach(\App\Models\SchoolYear::all() as $sy)
                                <option value="{{ $sy->school_year_id }}">{{ $sy->school_year }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="semester_id" class="form-label">Semester <span class="text-danger">*</span></label>
                        <select name="semester_id" id="semester_id" class="form-select" required>
                            <option value="">Select Semester</option>
                            @foreach($semesters as $semester)
                                <option value="{{ $semester->semester_id }}">{{ $semester->semester_type }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-12 mt-3 text-center">
                    <button type="submit" class="btn btn-primary" id="submitButton">Upload Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Custom Modal for Client-Side Validation -->
<div class="modal fade" id="clientValidationModal" tabindex="-1" aria-labelledby="clientValidationModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="clientValidationModalLabel">Validation Error</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="clientValidationBody">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Override window.alert to prevent any JavaScript alerts
    window.alert = function(message) {
        console.log('Alert suppressed:', message);
        return false;
    };
    
    document.addEventListener('DOMContentLoaded', function() {
        console.log('DOM loaded, checking for notification modal...');
        
        // Function to aggressively hide all alert boxes
        function eliminateAlertBoxes() {
            // Target all possible alert combinations
            const alertSelectors = [
                '.alert',
                '.alert-danger',
                '.alert-warning', 
                '.alert-info',
                '.alert-success',
                'div[class*="alert"]',
                '[class*="alert-"]'
            ];
            
            alertSelectors.forEach(selector => {
                const alerts = document.querySelectorAll(selector + ':not(#notificationModal *)');
                alerts.forEach(alert => {
                    console.log('Eliminating alert:', alert);
                    alert.style.display = 'none !important';
                    alert.style.visibility = 'hidden !important';
                    alert.style.opacity = '0 !important';
                    alert.style.height = '0 !important';
                    alert.remove(); // Completely remove from DOM
                });
            });
            
            // Specifically target the form and its children
            const form = document.getElementById('simpleUploadForm');
            if (form) {
                const formAlerts = form.querySelectorAll('*[class*="alert"]');
                formAlerts.forEach(alert => {
                    console.log('Removing form alert:', alert);
                    alert.remove();
                });
            }
        }
        
        // Run immediately and continuously
        eliminateAlertBoxes();
        
        // Enhanced mutation observer to catch all possible alert insertions
        const observer = new MutationObserver(function(mutations) {
            mutations.forEach(function(mutation) {
                if (mutation.type === 'childList') {
                    mutation.addedNodes.forEach(function(node) {
                        if (node.nodeType === 1) { // Element node
                            // Check if node itself is an alert
                            if (node.classList && (
                                node.classList.contains('alert') || 
                                node.className.includes('alert') ||
                                Array.from(node.classList).some(cls => cls.startsWith('alert-'))
                            )) {
                                console.log('Dynamic alert detected and removed:', node);
                                node.remove();
                                return;
                            }
                            
                            // Check for alerts inside the added node
                            if (node.querySelectorAll) {
                                const childAlerts = node.querySelectorAll('.alert, div[class*="alert"], [class*="alert-"]');
                                if (childAlerts.length > 0) {
                                    childAlerts.forEach(alert => {
                                        console.log('Child alert detected and removed:', alert);
                                        alert.remove();
                                    });
                                }
                            }
                        }
                    });
                }
                
                // Also check for attribute changes that might make alerts visible
                if (mutation.type === 'attributes') {
                    const target = mutation.target;
                    if (target.classList && (
                        target.classList.contains('alert') || 
                        target.className.includes('alert')
                    )) {
                        console.log('Alert attribute changed, removing:', target);
                        target.remove();
                    }
                }
            });
        });
        
        observer.observe(document.body, {
            childList: true,
            subtree: true,
            attributes: true,
            attributeFilter: ['class', 'style']
        });
        
        const notificationModal = document.getElementById('notificationModal');
        console.log('Modal element:', notificationModal);
        
        if (notificationModal) {
            console.log('Modal found, creating Bootstrap modal instance...');
            const modal = new bootstrap.Modal(notificationModal, {
                backdrop: 'static',
                keyboard: true
            });
            setTimeout(() => {
                console.log('Showing modal...');
                modal.show();
            }, 200);
            
            // Only auto-hide success messages
            @if((session('success') || request()->get('success')) && !session('error'))
                setTimeout(() => modal.hide(), 4000);
            @endif
        } else {
            console.log('No notification modal found!');
        }
        
        // Additional safety - keep checking for and removing alerts every 50ms
        setInterval(eliminateAlertBoxes, 50);
        
        // Also override any potential Laravel-generated alert functions
        if (window.Laravel && window.Laravel.showAlert) {
            window.Laravel.showAlert = function() { console.log('Laravel alert suppressed'); };
        }
        
        // Function to check for existing uploads with same combination
            const checkForDuplicates = async (schoolYearId, campusId, semesterId, templateId) => {
                if (!schoolYearId || !campusId || !semesterId || !templateId) {
                    return { hasDuplicate: false, existingFiles: [] };
                }
                try {
                    const response = await fetch('/admin/check-duplicate-upload', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: JSON.stringify({
                            school_year_id: schoolYearId,
                            campus_id: campusId,
                            semester_id: semesterId,
                            template_id: templateId
                        })
                    });
                    if (response.ok) {
                        return await response.json();
                    } else {
                        console.error('Duplicate check failed:', response.status);
                        return { hasDuplicate: false, existingFiles: [] };
                    }
                } catch (error) {
                    console.error('Error checking for duplicates:', error);
                    return { hasDuplicate: false, existingFiles: [] };
                }
            };

        // Add real-time duplicate checking when dropdowns change
        const templateSelect = document.getElementById('template_id');
        const campusSelect = document.getElementById('campus_id');
        const schoolYearSelect = document.getElementById('school_year_id');
        const semesterSelect = document.getElementById('semester_id');
        
        const duplicateWarning = document.createElement('div');
        duplicateWarning.id = 'duplicateWarning';
        duplicateWarning.className = 'alert alert-warning mt-2';
        duplicateWarning.style.display = 'none';
        duplicateWarning.innerHTML = '<i class="fas fa-exclamation-triangle"></i> <strong>Warning:</strong> <span id="duplicateMessage"></span>';
        
        // Insert warning after the semester field
        semesterSelect.closest('.col-md-6').appendChild(duplicateWarning);
        
        const checkDuplicatesRealTime = async () => {
            const schoolYearId = schoolYearSelect.value;
            const campusId = campusSelect.value;
            const semesterId = semesterSelect.value;
            const templateId = templateSelect.value;
            if (schoolYearId && campusId && semesterId && templateId) {
                const result = await checkForDuplicates(schoolYearId, campusId, semesterId, templateId);
                if (result.hasDuplicate && result.existingFiles.length > 0) {
                    const messageSpan = document.getElementById('duplicateMessage');
                    const fileList = result.existingFiles.map(file => 
                        `<br>• ${file.file_name} (${file.template_name}) - Uploaded: ${file.upload_date}`
                    ).join('');
                    messageSpan.innerHTML = `Files already exist for this School Year, Campus, Semester, and Template combination:${fileList}<br><br>Uploading will add another file to this combination. Consider if this is intended.`;
                    duplicateWarning.style.display = 'block';
                } else {
                    duplicateWarning.style.display = 'none';
                }
            } else {
                duplicateWarning.style.display = 'none';
            }
        };
        
        // Add event listeners for real-time checking
        schoolYearSelect.addEventListener('change', checkDuplicatesRealTime);
        campusSelect.addEventListener('change', checkDuplicatesRealTime);
        semesterSelect.addEventListener('change', checkDuplicatesRealTime);
    templateSelect.addEventListener('change', checkDuplicatesRealTime);

        // Intercept form submission for client-side validation
        const form = document.getElementById('simpleUploadForm');
        const clientModal = new bootstrap.Modal(document.getElementById('clientValidationModal'));
        
        form.addEventListener('submit', function(e) {
            console.log('Form submit event triggered');
            console.log('Form action:', form.action);
            console.log('Form ID:', form.id);
            e.preventDefault(); // Always prevent default first
            e.stopPropagation(); // Stop any other handlers
            
            // Client-side validation
            const errors = [];
            const fileInput = document.getElementById('excel_file');
            const templateId = document.getElementById('template_id').value;
            const campusId = document.getElementById('campus_id').value;
            const schoolYearId = document.getElementById('school_year_id').value;
            const semesterId = document.getElementById('semester_id').value;
            
            console.log('Form values:', { fileInput: fileInput.files.length, templateId, campusId, schoolYearId, semesterId });
            
            if (!fileInput.files.length) {
                errors.push('Please select an Excel file');
            }
            if (!templateId) {
                errors.push('Please select a template');
            }
            if (!campusId) {
                errors.push('Please select a campus');
            }
            if (!schoolYearId) {
                errors.push('Please select a school year');
            }
            if (!semesterId) {
                errors.push('Please select a semester');
            }
            
            console.log('Validation errors:', errors);
            
            if (errors.length > 0) {
                console.log('Showing client validation modal');
                // Show client-side validation modal
                document.getElementById('clientValidationBody').innerHTML = 
                    'Please fix the following issues:<br><ul><li>' + errors.join('</li><li>') + '</li></ul>';
                clientModal.show();
                return false;
            }
            
            console.log('Client validation passed, submitting via AJAX to:', form.action);
            console.log('Expected URL should be: /admin/upload/simple');
            // If validation passes, submit via AJAX to avoid page reload and alert boxes
            const formData = new FormData(form);
            const submitBtn = document.getElementById('submitButton');
            
            submitBtn.disabled = true;
            submitBtn.textContent = 'Uploading...';
            
            console.log('Making fetch request to:', form.action);
            fetch('/admin/upload/simple', { // Hard-code the correct URL with admin prefix
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => {
                console.log('Response status:', response.status);
                return response.json().then(data => ({ status: response.status, data }));
            })
            .then(({ status, data }) => {
                if (data.success) {
                    // Show success message in modal
                    document.getElementById('clientValidationBody').innerHTML = data.message;
                    document.querySelector('#clientValidationModal .modal-header').className = 'modal-header bg-success text-white';
                    document.querySelector('#clientValidationModal .modal-title').textContent = 'Success';
                    clientModal.show();
                    // Reset form after successful upload
                    form.reset();
                    // Hide any duplicate warnings
                    duplicateWarning.style.display = 'none';
                } else if (data.requiresConfirmation && status === 409) {
                    // Handle duplicate confirmation
                    handleDuplicateConfirmation(data, formData, submitBtn, clientModal);
                } else {
                    // Show error in modal
                    document.querySelector('#clientValidationModal .modal-header').className = 'modal-header bg-danger text-white';
                    document.querySelector('#clientValidationModal .modal-title').textContent = 'Validation Error';
                    document.getElementById('clientValidationBody').innerHTML = data.message;
                    clientModal.show();
                }
            })
            .catch(error => {
                console.error('Upload error:', error);
                document.getElementById('clientValidationBody').innerHTML = 'An error occurred while uploading. Please try again.';
                document.querySelector('#clientValidationModal .modal-header').className = 'modal-header bg-danger text-white';
                document.querySelector('#clientValidationModal .modal-title').textContent = 'Error';
                clientModal.show();
            })
            .finally(() => {
                submitBtn.disabled = false;
                submitBtn.textContent = 'Upload Data';
            });
        });
        
        // Handle duplicate confirmation
        function handleDuplicateConfirmation(data, formData, submitBtn, clientModal) {
            // Create confirmation modal content
            const confirmationHtml = `
                <div class="alert alert-warning">
                    <h6><i class="fas fa-exclamation-triangle"></i> Duplicate Upload Detected</h6>
                    ${data.message}
                </div>
                <div class="text-center mt-3">
                    <p><strong>Do you want to proceed with this upload?</strong></p>
                    <button type="button" class="btn btn-danger me-2" onclick="cancelDuplicateUpload()">
                        <i class="fas fa-times"></i> Cancel Upload
                    </button>
                    <button type="button" class="btn btn-warning" onclick="confirmDuplicateUpload()">
                        <i class="fas fa-check"></i> Yes, Upload Anyway
                    </button>
                </div>
            `;
            
            document.getElementById('clientValidationBody').innerHTML = confirmationHtml;
            document.querySelector('#clientValidationModal .modal-header').className = 'modal-header bg-warning text-white';
            document.querySelector('#clientValidationModal .modal-title').textContent = 'Duplicate Upload Warning';
            clientModal.show();
            
            // Store the form data for potential retry
            window.pendingUploadData = { formData, submitBtn, clientModal };
        }
        
        // Cancel duplicate upload
        window.cancelDuplicateUpload = function() {
            const modal = new bootstrap.Modal(document.getElementById('clientValidationModal'));
            modal.hide();
            document.getElementById('submitButton').disabled = false;
            document.getElementById('submitButton').textContent = 'Upload Data';
            delete window.pendingUploadData;
        };
        
        // Confirm duplicate upload
        window.confirmDuplicateUpload = function() {
            if (!window.pendingUploadData) return;
            
            const { formData, submitBtn, clientModal } = window.pendingUploadData;
            
            // Add confirmation flag to form data
            formData.append('confirm_duplicate', '1');
            
            submitBtn.disabled = true;
            submitBtn.textContent = 'Uploading...';
            
            // Show processing message
            document.getElementById('clientValidationBody').innerHTML = 
                '<div class="text-center"><i class="fas fa-spinner fa-spin"></i> Processing upload...</div>';
            
            fetch('/admin/upload/simple', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Show success message
                    document.getElementById('clientValidationBody').innerHTML = data.message;
                    document.querySelector('#clientValidationModal .modal-header').className = 'modal-header bg-success text-white';
                    document.querySelector('#clientValidationModal .modal-title').textContent = 'Upload Successful';
                    // Reset form after successful upload
                    document.getElementById('simpleUploadForm').reset();
                    // Hide any duplicate warnings
                    document.getElementById('duplicateWarning').style.display = 'none';
                } else {
                    // Show error
                    document.querySelector('#clientValidationModal .modal-header').className = 'modal-header bg-danger text-white';
                    document.querySelector('#clientValidationModal .modal-title').textContent = 'Upload Failed';
                    document.getElementById('clientValidationBody').innerHTML = data.message;
                }
            })
            .catch(error => {
                console.error('Confirmed upload error:', error);
                document.getElementById('clientValidationBody').innerHTML = 'An error occurred during upload. Please try again.';
                document.querySelector('#clientValidationModal .modal-header').className = 'modal-header bg-danger text-white';
                document.querySelector('#clientValidationModal .modal-title').textContent = 'Upload Error';
            })
            .finally(() => {
                submitBtn.disabled = false;
                submitBtn.textContent = 'Upload Data';
                delete window.pendingUploadData;
            });
        };
        });
    });
</script>
@endpush
@endsection
