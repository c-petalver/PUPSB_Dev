<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Send Email</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        :root {
            --maroon: #800000;
            --maroon-light: #a03030;
        }
        .table-responsive {
            max-height: 400px;
            overflow-y: auto;
        }
        .status-badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.85rem;
            font-weight: 500;
        }
        .status-approved {
            background-color: #d4edda;
            color: #155724;
        }
        .status-pending {
            background-color: #fff3cd;
            color: #856404;
        }
        .status-none {
            background-color: #f8d7da;
            color: #721c24;
        }
        .campus-details {
            font-size: 0.9rem;
            color: #666;
        }
        .filter-section {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .stats-summary {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            margin-top: 15px;
        }
        .stat-card {
            background: white;
            padding: 15px;
            border-radius: 8px;
            border-left: 4px solid var(--maroon);
            flex: 1;
            min-width: 200px;
        }
        .stat-number {
            font-size: 2rem;
            font-weight: bold;
            color: var(--maroon);
        }
        .stat-label {
            color: #666;
            font-size: 0.9rem;
        }
        
        /* Message Card Styles */
        .message-card {
            cursor: pointer;
            transition: all 0.3s ease;
            border-width: 2px;
        }
        .message-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .message-card.selected {
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
            border-width: 3px;
        }
        .recipient-count {
            font-size: 1.1rem;
            font-weight: 600;
        }
        .send-btn {
            font-weight: 600;
            padding: 10px;
        }
        #recipientPreview {
            animation: slideDown 0.3s ease;
        }
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body>
<div class="container mt-5">
    <h2 class="text-center mb-4">
        <i class="fas fa-envelope" style="color: var(--maroon);"></i> 
        PUP Accomplishment Report
    </h2>
    
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle"></i>
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    
    <!-- Email Composition Form -->
    <div class="card">
        <div class="card-header" style="background-color: var(--maroon-light); color: white;">
            <h5 class="mb-0"><i class="fas fa-paper-plane"></i> Send Notifications</h5>
        </div>
        <div class="card-body">
            <div class="alert alert-info mb-4">
                <i class="fas fa-info-circle"></i> <strong>Quick Send:</strong> Select a message type below and click send. The system will automatically send to the appropriate recipients.
                @if($selectedSchoolYear)
                    <br><small class="text-muted">Showing data for: 
                    {{ $schoolYears->firstWhere('school_year_id', $selectedSchoolYear)->school_year ?? 'Current School Year' }}
                    @if($selectedSemester)
                        - {{ $semesters->firstWhere('semester_id', $selectedSemester)->semester_type ?? '' }}
                    @endif
                    </small>
                @endif
                <br><small class="text-muted">
                    Total recipients: {{ $uploadStats->count() }} | 
                    With uploads: {{ $uploadStats->where('total_uploads', '>', 0)->count() }} | 
                    Without uploads: {{ $uploadStats->where('total_uploads', '==', 0)->count() }}
                </small>
            </div>
            
            <form action="{{ route('email.send') }}" method="POST" id="emailForm">
                @csrf
                <input type="hidden" name="school_year_id" value="{{ $selectedSchoolYear }}">
                <input type="hidden" name="semester_id" value="{{ $selectedSemester }}">
                <input type="hidden" name="recipient_type" id="recipient_type" value="">
                
                <div class="mb-4">
                    <label class="form-label fw-bold"><i class="fas fa-envelope"></i> Select Message Type</label>
                    <div class="row g-3">
                        <!-- Success Message Card -->
                        <div class="col-md-6">
                            <div class="card message-card h-100 border-success" data-type="success">
                                <div class="card-body text-center">
                                    <div class="mb-3">
                                        <i class="fas fa-check-circle fa-3x text-success"></i>
                                    </div>
                                    <h5 class="card-title text-success">Success Notification</h5>
                                    <p class="card-text text-muted small mb-3">
                                        For campus admins who have successfully uploaded their data
                                    </p>
                                    <div class="alert alert-light small text-start">
                                        <i class="fas fa-quote-left"></i>
                                        <em>Congratulations! You have successfully submitted PUP Data complete and on-time!</em>
                                        <i class="fas fa-quote-right"></i>
                                    </div>
                                    <div class="recipient-count mb-3">
                                        <span class="badge bg-success" id="successCount">0</span> recipients with uploads
                                    </div>
                                    <button type="button" class="btn btn-success w-100 send-btn" data-type="success">
                                        <i class="fas fa-paper-plane"></i> Send to Successful Uploads
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Reminder Message Card -->
                        <div class="col-md-6">
                            <div class="card message-card h-100 border-warning" data-type="reminder">
                                <div class="card-body text-center">
                                    <div class="mb-3">
                                        <i class="fas fa-exclamation-triangle fa-3x text-warning"></i>
                                    </div>
                                    <h5 class="card-title text-warning">Reminder Notification</h5>
                                    <p class="card-text text-muted small mb-3">
                                        For campus admins who have not yet uploaded their data
                                    </p>
                                    <div class="alert alert-light small text-start">
                                        <i class="fas fa-quote-left"></i>
                                        <em>Reminder: You have not submitted the PUP Data yet. Please submit before the deadline to avoid any inconvenience.</em>
                                        <i class="fas fa-quote-right"></i>
                                    </div>
                                    <div class="recipient-count mb-3">
                                        <span class="badge bg-warning text-dark" id="reminderCount">0</span> recipients without uploads
                                    </div>
                                    <button type="button" class="btn btn-warning w-100 send-btn" data-type="reminder">
                                        <i class="fas fa-paper-plane"></i> Send to Non-Uploaders
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Preview Recipients (initially hidden) -->
                <div id="recipientPreview" class="card bg-light mb-3" style="display: none;">
                    <div class="card-body">
                        <h6 class="card-title"><i class="fas fa-users"></i> Recipients Preview</h6>
                        <div id="recipientList" class="small"></div>
                        <div class="mt-3">
                            <button type="submit" class="btn btn-primary me-2">
                                <i class="fas fa-check"></i> Confirm & Send
                            </button>
                            <button type="button" class="btn btn-secondary" id="cancelSend">
                                <i class="fas fa-times"></i> Cancel
                            </button>
                        </div>
                    </div>
                </div>
            </form>
            
            <hr class="my-4">
            
            <!-- Advanced Mode Toggle -->
            <div class="text-center">
                <button class="btn btn-link text-muted" type="button" data-bs-toggle="collapse" data-bs-target="#advancedMode">
                    <i class="fas fa-cog"></i> Advanced Mode (Custom Recipients)
                </button>
            </div>
            
            <!-- Advanced Mode (Collapsed by default) -->
            <div class="collapse" id="advancedMode">
                <div class="card mt-3">
                    <div class="card-body">
                        <form action="{{ route('email.send') }}" method="POST">
                            @csrf
                            <input type="hidden" name="school_year_id" value="{{ $selectedSchoolYear }}">
                            <input type="hidden" name="semester_id" value="{{ $selectedSemester }}">
                            <input type="hidden" name="recipient_type" value="custom">
                            
                                                        <div class="mb-3">
                                <label for="custom_emails_input" class="form-label fw-bold">
                                    <i class="fas fa-users"></i> Custom Recipients
                                </label>
                                <textarea name="emails" id="custom_emails_input" class="form-control" rows="3" 
                                          placeholder="Enter email addresses (comma-separated)" required></textarea>
                                <small class="text-muted">Enter email addresses separated by commas</small>
                            </div>
                            
                            <div class="mb-3">
                                <label for="custom_message" class="form-label fw-bold">
                                    <i class="fas fa-comment"></i> Custom Message
                                </label>
                                <textarea name="message" id="custom_message" class="form-control" rows="4" 
                                          placeholder="Enter your custom message here..." required></textarea>
                            </div>
                            
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-paper-plane"></i> Send Custom Email
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const sendBtns = document.querySelectorAll('.send-btn');
    const recipientPreview = document.getElementById('recipientPreview');
    const recipientList = document.getElementById('recipientList');
    const emailForm = document.getElementById('emailForm');
    const recipientTypeInput = document.getElementById('recipient_type');
    const cancelSendBtn = document.getElementById('cancelSend');
    
    // Store campus data
    let campusData = @json($uploadStats);
    
    // Update recipient counts on page load
    updateRecipientCounts();
    
    // Handle send button clicks
    sendBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const type = this.dataset.type;
            recipientTypeInput.value = type;
            
            // Get recipients based on type
            const recipients = getRecipientsByType(type);
            
            if (recipients.length === 0) {
                alert(type === 'success' 
                    ? 'No recipients have uploaded data yet.' 
                    : 'All recipients have already uploaded data.');
                return;
            }
            
            // Show preview
            showRecipientPreview(recipients, type);
        });
    });
    
    // Cancel send
    cancelSendBtn.addEventListener('click', function() {
        recipientPreview.style.display = 'none';
        recipientTypeInput.value = '';
    });
    
    // Form submission - add emails as hidden input
    emailForm.addEventListener('submit', function(e) {
        const type = recipientTypeInput.value;
        if (!type) {
            e.preventDefault();
            alert('Please select a message type');
            return;
        }
        
        const recipients = getRecipientsByType(type);
        const emails = recipients.map(r => r.email).join(',');
        
        // Create hidden input for emails
        const emailInput = document.createElement('input');
        emailInput.type = 'hidden';
        emailInput.name = 'emails';
        emailInput.value = emails;
        this.appendChild(emailInput);
        
        // Create hidden input for message
        const messageInput = document.createElement('input');
        messageInput.type = 'hidden';
        messageInput.name = 'message';
        messageInput.value = type === 'success' 
            ? 'Congratulations! You have successfully submitted PUP Data complete and on-time!'
            : 'Reminder: You have not submitted the PUP Data yet. Please submit before the deadline to avoid any inconvenience.';
        this.appendChild(messageInput);
    });
    
    // Helper functions
    function getRecipientsByType(type) {
        return campusData
            .filter(campus => {
                if (type === 'success') {
                    return campus.campus_email && campus.total_uploads > 0;
                } else {
                    return campus.campus_email && campus.total_uploads == 0;
                }
            })
            .map(campus => ({
                name: campus.campus_name,
                email: campus.campus_email,
                uploads: campus.total_uploads
            }));
    }
    
    function showRecipientPreview(recipients, type) {
        const typeLabel = type === 'success' ? 'Success Notification' : 'Reminder Notification';
        const typeColor = type === 'success' ? 'success' : 'warning';
        
        let html = `
            <div class="mb-2">
                <span class="badge bg-${typeColor} me-2">${typeLabel}</span>
                <strong>${recipients.length}</strong> recipient(s)
            </div>
            <div class="table-responsive" style="max-height: 200px;">
                <table class="table table-sm table-bordered">
                    <thead>
                        <tr>
                            <th>Campus</th>
                            <th>Email</th>
                            <th>Uploads</th>
                        </tr>
                    </thead>
                    <tbody>
        `;
        
        recipients.forEach(r => {
            html += `
                <tr>
                    <td>${r.name}</td>
                    <td><small>${r.email}</small></td>
                    <td><span class="badge bg-info">${r.uploads}</span></td>
                </tr>
            `;
        });
        
        html += `
                    </tbody>
                </table>
            </div>
        `;
        
        recipientList.innerHTML = html;
        recipientPreview.style.display = 'block';
        recipientPreview.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }
    
    function updateRecipientCounts() {
        const successRecipients = campusData.filter(c => c.campus_email && c.total_uploads > 0).length;
        const reminderRecipients = campusData.filter(c => c.campus_email && c.total_uploads == 0).length;
        
        document.getElementById('successCount').textContent = successRecipients;
        document.getElementById('reminderCount').textContent = reminderRecipients;
    }
});
</script>
</body>
</html>