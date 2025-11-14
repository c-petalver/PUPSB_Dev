@extends('layouts.app')

@section('content')
<meta name="csrf-token" content="{{ csrf_token() }}">
<style>
    /* Modal backdrop and z-index management */
    .modal-backdrop {
        z-index: 1040 !important;
    }
    
    .modal {
        z-index: 1050 !important;
    }
    
    /* Ensure backdrop clicks work by not interfering with pointer events */
    .modal-backdrop.show {
        opacity: 0.6 !important; /* Slightly darker for better visibility */
        pointer-events: auto; /* Allow backdrop clicks */
        background-color: rgba(0, 0, 0, 0.6) !important; /* Ensure consistent dark background */
    }
    
    /* Ensure all modals have proper backdrop styling */
    .modal-backdrop {
        background-color: rgba(0, 0, 0, 0.5) !important;
        opacity: 1 !important;
        transition: opacity 0.15s linear; /* Smooth transition */
    }
    
    /* When backdrop is shown, ensure it's visible */
    .modal-backdrop.fade.show {
        opacity: 0.6 !important;
        background-color: rgba(0, 0, 0, 0.6) !important;
    }
    
    /* Specifically ensure success and error modals have dark backdrop */
    #successModal + .modal-backdrop,
    #errorModal + .modal-backdrop {
        background-color: rgba(0, 0, 0, 0.6) !important;
        opacity: 1 !important;
    }
    
    /* Ensure success modal is always visible with proper backdrop */
    #successModal.show + .modal-backdrop,
    #errorModal.show + .modal-backdrop {
        display: block !important;
        background-color: rgba(0, 0, 0, 0.6) !important;
        opacity: 1 !important;
    }
    
    /* Force backdrop to be visible for dynamically created modals */
    .modal.fade.show + .modal-backdrop {
        display: block !important;
        opacity: 1 !important;
        background-color: rgba(0, 0, 0, 0.6) !important;
    }
    
    /* Specific modal z-index overrides */
    #notificationModal {
        z-index: 10050 !important;
    }
    
    #errorModal, #successModal {
        z-index: 10060 !important;
    }
    
    #viewModal {
        z-index: 10055 !important;
    }
    
    #accuracyReportModal {
        z-index: 10070 !important;
    }
    
    /* Ensure backdrops for specific modals have correct z-index */
    #notificationModal + .modal-backdrop {
        z-index: 10049 !important;
    }
    
    #errorModal + .modal-backdrop,
    #successModal + .modal-backdrop {
        z-index: 10059 !important;
    }
    
    #viewModal + .modal-backdrop {
        z-index: 10054 !important;
    }
    
    #accuracyReportModal + .modal-backdrop {
        z-index: 10069 !important;
    }
    
    /* Modal sizing and positioning */
    .modal-dialog {
        z-index: inherit !important;
        position: relative;
        margin: 0.5rem auto;
    }
    
    .modal-dialog-centered {
        display: flex;
        align-items: center;
        min-height: calc(100% - 1rem);
    }
    
    /* Large modals */
    #viewModal .modal-dialog, 
    #accuracyReportModal .modal-dialog {
        max-width: 95%;
        height: calc(100vh - 1rem);
        display: flex;
        flex-direction: column;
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
    
    /* Only show alerts inside modals */
    .modal .alert,
    .modal .alert-danger,
    .modal .alert-warning,
    .modal .alert-info,
    .modal .alert-success,
    .modal div[class*="alert"] {
        display: block !important;
        opacity: 1 !important;
        visibility: visible !important;
        height: auto !important;
        overflow: visible !important;
        margin: revert !important;
        padding: revert !important;
    }
    
    .modal-content {
        height: 100%;
        display: flex;
        flex-direction: column;
    }
    .modal-body {
        flex: 1;
        overflow-y: auto;
        padding: 1rem;
    }
    .modal-header {
        padding: 1rem;
        position: sticky;
        top: 0;
        background: white;
        z-index: 1;
    }
    .modal-footer {
        position: sticky;
        bottom: 0;
        background: white;
        z-index: 1;
    }
    .card {
        margin-bottom: 2rem;
    }
    
    /* Prevent body scroll when modal is open */
    body.modal-open {
        overflow: hidden;
        padding-right: 0 !important;
    }
    
    /* Force remove stuck modal styles from body */
    body:not(.modal-open) {
        overflow: visible !important;
        padding-right: 0 !important;
    }
    
    /* Remove any stuck modal backdrops */
    body:not(.modal-open) .modal-backdrop {
        display: none !important;
        opacity: 0 !important;
        visibility: hidden !important;
    }
    
    /* Responsive adjustments */
    @media (max-width: 900px) {
        /* Force full width on mobile - highest priority */
        html, body {
            width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            overflow-x: hidden !important;
        }
        
        /* Override ALL sidebar-related margins */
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
        .filter-form {
            flex-direction: column;
            gap: 1rem;
        }
        .filter-form .col-md-4 {
            width: 100%;
        }
        .modal-dialog {
            margin: 0.25rem;
            max-width: calc(100% - 0.5rem);
        }
        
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
    }
</style>

<div class="container-fluid">
    <h1 class="h3 mb-4">Statistics Management</h1>

    <!-- Upload Statistics Card -->
        <!-- Instructions Card -->
        <div class="card mb-4 border-info shadow-sm">
            <div class="card-body bg-light">
                <h5 class="card-title text-info"><i class="fas fa-info-circle"></i> Import Statistics Instructions</h5>
                <ul class="mb-0">
                    <li>This page allows you to import new statistics data files to the system for analysis and reporting.</li>
                    <li>Select the appropriate template, campus, school year, semester, and upload your Excel or CSV file.</li>
                    <li>After uploading, the system will process and validate your data for accuracy and completeness.</li>
                    <li>If you encounter errors, check the notification for details and correct your file as needed before re-uploading.</li>
                    <li>For help, contact your system administrator or refer to the documentation.</li>
                </ul>
            </div>
        </div>
    <div class="card">
        <div class="card-header text-white" style="background-color: maroon;">
            <h5 class="mb-0">Upload Statistics</h5>
        </div>
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <span></span>
                <button type="button" class="btn btn-info btn-sm" id="accuracyReportBtn">
                    📊 Generate Data Accuracy Report
                </button>
            </div>
            
            @if ($errors->any() || session('error') || session('success'))
                <div class="modal fade" id="notificationModal" tabindex="-1" aria-labelledby="notificationModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header {{ session('success') ? 'bg-success' : 'bg-danger' }} text-white">
                                <h5 class="modal-title" id="notificationModalLabel">
                                    @if(session('success')) Success @else Error @endif
                                </h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                @if(session('success'))
                                    {{ session('success') }}
                                @elseif(session('error'))
                                    {{ session('error') }}
                                @endif
                                @if($errors->any())
                                    <ul class="mb-0">
                                        @foreach($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                @endif
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const notificationModal = document.getElementById('notificationModal');
        if (notificationModal) {
            const modal = new bootstrap.Modal(notificationModal);
            setTimeout(() => {
                modal.show();
            }, 200); // slight delay to ensure DOM is ready
            setTimeout(() => modal.hide(), 4000); // show for 4 seconds
        }
    });
</script>
@endpush
            <form action="{{ route('admin.upload.process') }}" method="POST" enctype="multipart/form-data" id="uploadForm">
                @csrf
                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="template_id" class="form-label">Template <span class="text-danger">*</span></label>
                        <select class="form-select" name="template_id" id="template_id" required>
                            <option value="">--Select--</option>
                            @foreach($templates as $template)
                                <option value="{{ $template->Id }}">{{ $template->Name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label for="campus" class="form-label">Campus <span class="text-danger">*</span></label>
                        <select class="form-select" name="campus_id" id="campus" required>
                            <option value="">--Select--</option>
                            @foreach($campuses as $campus)
                                <option value="{{ $campus->campus_id }}">{{ $campus->campus_name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label for="school_year" class="form-label">School Year <span class="text-danger">*</span></label>
                        <select class="form-select" name="school_year_id" id="school_year" required>
                            <option value="">--Select--</option>
                            @foreach($schoolYears as $year)
                                <option value="{{ $year->school_year_id }}">{{ $year->school_year }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label for="semester" class="form-label">Semester <span class="text-danger">*</span></label>
                        <select class="form-select" name="semester_id" id="semester" required>
                            <option value="">--Select--</option>
                            @foreach($semesters as $sem)
                                <option value="{{ $sem->semester_id }}">{{ $sem->semester_type }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12">
                        <label for="excel_file" class="form-label">Excel File <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="file" class="form-control d-none" name="excel_file" id="excel_file" accept=".xlsx,.xls" required>
                            <button type="button" class="btn" onclick="document.getElementById('excel_file').click()" style="background-color: #6c757d; color: white; border: 1px solid #6c757d; border-radius: 0.375rem 0 0 0.375rem;">
                                Choose File
                            </button>
                            <input type="text" class="form-control" id="file-name-display" placeholder="No file chosen" readonly style="border: 1px solid #ced4da; border-radius: 0 0.375rem 0.375rem 0;">
                        </div>
                    </div>

                    <div class="col-12">
                        <button type="submit" class="btn px-4 py-2" style="background-color: maroon; color: white; border: none; border-radius: 4px; font-weight: 500;">Upload</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- View Modal -->
<div class="modal fade" id="viewModal" tabindex="-1" aria-labelledby="viewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="viewModalLabel">File Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="viewContent">
            </div>
        </div>
    </div>
</div>

<!-- Accuracy Report Modal -->
<div class="modal fade" id="accuracyReportModal" tabindex="-1" aria-labelledby="accuracyReportModalLabel" aria-hidden="true" style="z-index: 100010 !important;">
    <div class="modal-dialog modal-xl" style="z-index: 100011 !important;">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="accuracyReportModalLabel">📊 Data Accuracy Report</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="accuracyReportContent">
                <div class="text-center">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Generating report...</span>
                    </div>
                    <p class="mt-2">Analyzing data accuracy across all uploads...</p>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initial cleanup of any stuck modal states
    function initialCleanup() {
        // Remove any stuck modal backdrops
        const stuckBackdrops = document.querySelectorAll('.modal-backdrop');
        stuckBackdrops.forEach(backdrop => backdrop.remove());
        
        // Reset body classes and styles
        document.body.classList.remove('modal-open');
        document.body.style.overflow = '';
        document.body.style.paddingRight = '';
        
        // Hide any visible modals that shouldn't be open
        const visibleModals = document.querySelectorAll('.modal.show');
        visibleModals.forEach(modal => {
            if (!modal.id.includes('notification')) { // Keep notification modal if it should be shown
                modal.classList.remove('show');
                modal.style.display = 'none';
            }
        });
    }
    
    // Run initial cleanup
    initialCleanup();
    
    // Override window.alert to prevent any JavaScript alerts
    window.alert = function(message) {
        console.log('Alert suppressed:', message);
        return false;
    };
    
    // Function to clean up stuck modal backdrops
    function cleanupModalBackdrops() {
        const backdrops = document.querySelectorAll('.modal-backdrop');
        const visibleModals = document.querySelectorAll('.modal.show');
        
        // If no visible modals, remove all backdrops
        if (visibleModals.length === 0) {
            backdrops.forEach(backdrop => backdrop.remove());
            document.body.classList.remove('modal-open');
            document.body.style.overflow = '';
            document.body.style.paddingRight = '';
        } else if (backdrops.length > visibleModals.length) {
            // Remove excess backdrops
            const excessBackdrops = Array.from(backdrops).slice(visibleModals.length);
            excessBackdrops.forEach(backdrop => backdrop.remove());
        }
    }
    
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
            const alerts = document.querySelectorAll(selector + ':not(.modal *)');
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
        const form = document.getElementById('uploadForm');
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
    
    // Additional safety - keep checking for and removing alerts every 50ms
    setInterval(eliminateAlertBoxes, 50);
    
    // Clean up stuck backdrops periodically (less frequent to avoid interference)
    setInterval(cleanupModalBackdrops, 5000); // Every 5 seconds instead of 1 second
    
    // Emergency cleanup with Escape key (fallback for users)
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            // Force cleanup after a short delay to let Bootstrap handle it first
            setTimeout(() => {
                cleanupModalBackdrops();
            }, 300);
        }
    });
    
    // Note: Removed general click cleanup handler to allow backdrop clicks to work properly
    
    // Show session-based notification modal
    const notificationModal = document.getElementById('notificationModal');
    if (notificationModal) {
        const modal = new bootstrap.Modal(notificationModal, {
            backdrop: true, // Allow backdrop click to close
            keyboard: true
        });
        
        // Add proper cleanup when modal is hidden
        notificationModal.addEventListener('hidden.bs.modal', function () {
            cleanupModalBackdrops();
        });
        
        setTimeout(() => {
            modal.show();
        }, 200); // slight delay to ensure DOM is ready
        
        // Only auto-hide success messages
        @if(session('success') && !session('error'))
            setTimeout(() => {
                modal.hide();
            }, 4000);
        @endif
    }

    const form = document.getElementById('uploadForm');
    
    // Only run this code if we're on the statistics-management page (has template_id field)
    const templateField = document.getElementById('template_id');
    if (!templateField) {
        console.log('Not on statistics-management page, skipping error container creation');
        return;
    }
    
    // Remove dynamic alert container creation - use modal instead
    // const errorContainer = document.createElement('div');
    // errorContainer.className = 'alert alert-danger d-none';
    // form.insertBefore(errorContainer, form.firstChild);

    // File input change handler - only for statistics-management page
    const fileNameDisplay = document.getElementById('file-name-display');
    if (fileNameDisplay) {
        document.getElementById('excel_file').addEventListener('change', function(e) {
            if (e.target.files.length > 0) {
                fileNameDisplay.value = e.target.files[0].name;
            } else {
                fileNameDisplay.value = 'No file chosen';
            }
        });
    }

    // Use modal instead of alert boxes for errors
    function showError(message, errors = null) {
        // First cleanup any existing error modals and backdrops
        const existingErrorModal = document.getElementById('errorModal');
        if (existingErrorModal) {
            existingErrorModal.remove();
        }
        cleanupModalBackdrops();
        
        let errorHtml = `<p>${message}</p>`;
        if (errors) {
            errorHtml += '<ul class="mb-0">';
            Object.values(errors).forEach(error => {
                errorHtml += `<li>${error}</li>`;
            });
            errorHtml += '</ul>';
        }
        
        // Show error in modal instead of alert box
        const modal = document.createElement('div');
        modal.className = 'modal fade';
        modal.id = 'errorModal';
        modal.style.zIndex = '10060'; // Higher than bootstrap default
        modal.innerHTML = `
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-danger text-white">
                        <h5 class="modal-title">Upload Error</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">${errorHtml}</div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        `;
        document.body.appendChild(modal);
        
        const modalInstance = new bootstrap.Modal(modal, {
            backdrop: true, // Allow backdrop click to close
            keyboard: true,
            focus: true // Ensure modal gets focus
        });
        
        // Ensure backdrop is visible by forcing Bootstrap to show it
        modal.addEventListener('show.bs.modal', function() {
            // Ensure backdrop is created and visible
            setTimeout(() => {
                const backdrop = document.querySelector('.modal-backdrop');
                if (backdrop) {
                    backdrop.style.backgroundColor = 'rgba(0, 0, 0, 0.6)';
                    backdrop.style.opacity = '1';
                }
            }, 50);
        });
        
        // Proper cleanup when modal is hidden
        modal.addEventListener('hidden.bs.modal', function() {
            modal.remove();
            cleanupModalBackdrops();
        });
        
        modalInstance.show();
    }

    function hideError() {
        // Clean up any error modals
        const errorModal = document.getElementById('errorModal');
        if (errorModal) {
            const modalInstance = bootstrap.Modal.getInstance(errorModal);
            if (modalInstance) {
                modalInstance.hide();
            } else {
                errorModal.remove();
            }
        }
        cleanupModalBackdrops();
    }

    function showSuccess(message) {
        // First cleanup any existing success modals and backdrops
        const existingSuccessModal = document.getElementById('successModal');
        if (existingSuccessModal) {
            existingSuccessModal.remove();
        }
        cleanupModalBackdrops();
        
        // Use modal instead of alert for success messages too
        const modal = document.createElement('div');
        modal.className = 'modal fade';
        modal.id = 'successModal';
        modal.style.zIndex = '10060'; // Higher than bootstrap default
        modal.innerHTML = `
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-success text-white">
                        <h5 class="modal-title">Success</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">${message}</div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        `;
        document.body.appendChild(modal);
        
        const modalInstance = new bootstrap.Modal(modal, {
            backdrop: true, // Allow backdrop click to close
            keyboard: true,
            focus: true // Ensure modal gets focus
        });
        
        // Ensure backdrop is visible by forcing Bootstrap to show it
        modal.addEventListener('show.bs.modal', function() {
            // Ensure backdrop is created and visible
            setTimeout(() => {
                const backdrop = document.querySelector('.modal-backdrop');
                if (backdrop) {
                    backdrop.style.backgroundColor = 'rgba(0, 0, 0, 0.6)';
                    backdrop.style.opacity = '1';
                }
            }, 50);
        });
        
        // Proper cleanup when modal is hidden
        modal.addEventListener('hidden.bs.modal', function() {
            modal.remove();
            cleanupModalBackdrops();
        });
        
        modalInstance.show();
        
        // Auto-hide success modal after 3 seconds
        setTimeout(() => {
            if (modal && document.body.contains(modal)) {
                modalInstance.hide();
            }
        }, 3000);
    }

    form.addEventListener('submit', function(e) {
        console.log('Form submit event triggered');
        e.preventDefault();
        hideError();
        
        // Check if all required fields are filled
        const requiredFields = ['template_id', 'campus_id', 'school_year_id', 'semester_id', 'excel_file'];
        const formData = new FormData(this);
        
        for (const field of requiredFields) {
            const value = field === 'excel_file' ? formData.get(field) : this.querySelector(`[name="${field}"]`).value;
            console.log(`Field ${field}:`, value);
            if (!value || (field === 'excel_file' && value.name === '')) {
                console.error(`Missing required field: ${field}`);
                showError(`Please fill in the ${field.replace('_', ' ')} field.`);
                return;
            }
        }
        
        console.log('All validation passed, submitting form');
        
        const submitBtn = form.querySelector('button[type="submit"]');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Uploading...';
        submitBtn.style.backgroundColor = '#6c757d'; // Gray color when disabled
        submitBtn.style.borderRadius = '4px'; // Maintain square style

        console.log('Sending fetch request to:', this.action);
        
        fetch(this.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(async response => {
            const contentType = response.headers.get('content-type');
            if (contentType && contentType.includes('application/json')) {
                const data = await response.json();
                if (!response.ok) {
                    throw { status: response.status, data };
                }
                return data;
            }
            throw new Error('Unexpected response from server');
        })
        .then(data => {
            console.log('Response data:', data);
            if (data.success) {
                showSuccess(data.message || 'File uploaded successfully!');
                form.reset();
            } else {
                showError(data.message || 'Upload failed. Please try again.');
            }
        })
        .catch(error => {
            console.error('Upload error:', error);
            if (error.status === 422 && error.data?.errors) {
                showError('Validation failed', error.data.errors);
            } else {
                showError(error.data?.message || 'An error occurred while uploading the file. Please try again.');
            }
        })
        .finally(() => {
            submitBtn.disabled = false;
            submitBtn.innerHTML = 'Upload';
            submitBtn.style.backgroundColor = 'maroon'; // Restore maroon color
            submitBtn.style.borderRadius = '4px'; // Maintain square style
        });
    });

    // Handle view button clicks
    document.querySelectorAll('[data-view-url]').forEach(button => {
        button.addEventListener('click', function() {
            const viewModal = document.getElementById('viewModal');
            
            // Add cleanup listener before showing
            viewModal.addEventListener('hidden.bs.modal', function() {
                cleanupModalBackdrops();
            }, { once: true });
            
            fetch(this.dataset.viewUrl)
                .then(response => response.text())
                .then(html => {
                    document.getElementById('viewContent').innerHTML = html;
                    const modalInstance = new bootstrap.Modal(viewModal, {
                        backdrop: true, // Allow backdrop click to close
                        keyboard: true
                    });
                    modalInstance.show();
                })
                .catch(error => {
                    console.error('Error:', error);
                    showError('Error loading file details. Please try again.');
                });
        });
    });

    // Handle accuracy report button
    const accuracyBtn = document.getElementById('accuracyReportBtn');
    if (accuracyBtn) {
        accuracyBtn.addEventListener('click', function() {
            const modal = document.getElementById('accuracyReportModal');
            const content = document.getElementById('accuracyReportContent');
            
            // Add cleanup listener before showing
            modal.addEventListener('hidden.bs.modal', function() {
                cleanupModalBackdrops();
            }, { once: true });
            
            // Show loading state
            content.innerHTML = `
                <div class="text-center">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Generating report...</span>
                    </div>
                    <p class="mt-2">Analyzing data accuracy across all uploads...</p>
                </div>
            `;
            
            const modalInstance = new bootstrap.Modal(modal, {
                backdrop: true, // Allow backdrop click to close
                keyboard: true
            });
            modalInstance.show();

            fetch('{{ route("admin.validate.report") }}', {
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin'
            })
            .then(res => res.json())
            .then(data => {
                let html = '<div class="row">';
                
                // Summary section
                html += '<div class="col-12 mb-4">';
                html += '<h6 class="text-primary">📈 Data Summary</h6>';
                html += '<div class="row">';
                html += `<div class="col-md-3"><div class="card bg-light"><div class="card-body text-center"><h5>${data.summary.total_uploads}</h5><small>Total Uploads</small></div></div></div>`;
                html += `<div class="col-md-3"><div class="card bg-light"><div class="card-body text-center"><h5>${data.summary.total_enrollment_records}</h5><small>Enrollment Records</small></div></div></div>`;
                html += `<div class="col-md-3"><div class="card bg-light"><div class="card-body text-center"><h5>${data.summary.total_graduation_records}</h5><small>Graduation Records</small></div></div></div>`;
                html += `<div class="col-md-3"><div class="card bg-light"><div class="card-body text-center"><h5>${data.summary.total_gender_records}</h5><small>Gender Records</small></div></div></div>`;
                html += '</div></div>';
                
                // Program matching section
                html += '<div class="col-md-6 mb-4">';
                html += '<h6 class="text-primary">🎯 Program Matching</h6>';
                html += `<p><strong>Total Programs:</strong> ${data.program_matching.total_programs}</p>`;
                html += `<p><strong>Programs with Data:</strong> ${data.program_matching.programs_with_enrollment}</p>`;
                html += `<p><strong>Unmatched Records:</strong> ${data.program_matching.unmatched_records}</p>`;
                
                if (data.program_matching.unmatched_records > 0) {
                    html += '<div class="alert alert-warning">Some records have unmatched program references.</div>';
                } else {
                    html += '<div class="alert alert-success">All records have valid program matches.</div>';
                }
                html += '</div>';
                
                // Data integrity section
                html += '<div class="col-md-6 mb-4">';
                html += '<h6 class="text-primary">🔍 Data Integrity</h6>';
                
                if (data.data_integrity.length > 0) {
                    html += '<div class="alert alert-warning"><strong>Issues Found:</strong><ul class="mb-0">';
                    data.data_integrity.forEach(issue => {
                        html += `<li>${issue}</li>`;
                    });
                    html += '</ul></div>';
                } else {
                    html += '<div class="alert alert-success">No data integrity issues detected.</div>';
                }
                html += '</div>';
                
                // Recommendations section
                html += '<div class="col-12">';
                html += '<h6 class="text-primary">💡 Recommendations</h6>';
                html += '<ul>';
                Object.values(data.recommendations).forEach(rec => {
                    html += `<li>${rec}</li>`;
                });
                html += '</ul>';
                html += '</div>';
                
                html += '</div>';
                
                content.innerHTML = html;
            })
            .catch(error => {
                console.error('Report error:', error);
                content.innerHTML = `
                    <div class="alert alert-danger">
                        <strong>Error:</strong> Unable to generate accuracy report. Please try again.
                        <br><small>${error.message || 'Unknown error occurred'}</small>
                    </div>
                `;
            });
        });
    }
});
</script>
@endpush
@endsection
