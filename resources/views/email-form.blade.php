@extends('layouts.app')

@section('content')
<style>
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
        
        .sidebar {
            display: none !important;
        }
        
        .min-vh-100 {
            padding-top: 20px !important;
            padding-left: 15px !important;
            padding-right: 15px !important;
            padding-bottom: 120px !important; /* Extra space for mobile bottom nav */
        }
    }
    
    @media (max-width: 768px) {
        .min-vh-100 {
            padding: 10px !important;
            padding-bottom: 120px !important;
        }
        
        .card {
            max-width: 100% !important;
            margin: 0 !important;
            border-radius: 10px !important;
        }
        
        .card h3 {
            font-size: 1.25rem;
        }
        
        .form-label {
            font-size: 14px;
        }
        
        .btn {
            font-size: 14px;
            padding: 8px 16px;
        }
        
        .modal-dialog {
            margin: 10px;
            max-width: calc(100% - 20px);
        }
    }
    
    @media (max-width: 480px) {
        .min-vh-100 {
            padding: 5px !important;
            padding-bottom: 120px !important;
        }
        
        .card {
            padding: 15px !important;
        }
        
        .card h3 {
            font-size: 1.1rem;
            margin-bottom: 20px !important;
        }
        
        .btn {
            font-size: 12px;
            padding: 6px 12px;
        }
        
        .modal-dialog {
            margin: 5px;
            max-width: calc(100% - 10px);
        }
    }
</style>

<div class="min-vh-100 d-flex align-items-start justify-content-center pt-5" style="background-color: var(--bg-color);">

    <div class="card shadow-lg p-4" style="max-width: 800px; width: 100%; border-radius: 15px;">
        <h3 class="text-center mb-4 text-white p-2 rounded" style="background-color:#800000;">PUP Accomplishment Report</h3>
        
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('email.send') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-bold">Recipient Emails</label>
                <select name="emails[]" id="emails" class="form-select" multiple="multiple" style="width:100%;">
                    @foreach(App\Models\Admin::whereNull('deleted_at')->pluck('email') as $email)
                        <option value="{{ $email }}">{{ $email }}</option>
                    @endforeach
                </select>
                <small class="text-muted">Select one or more emails to send the report. You can search and select multiple.</small>
                @error('emails')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label for="message" class="form-label fw-bold">Message Report</label>
                <select name="message" id="message" class="form-select">
                    <option selected disabled>Choose a message</option>
                    <option value="Congratulations! You just Accomplished submitting PUP Data complete on-time!">
                        Congratulations! You just Accomplished submitting PUP Data complete on-time!
                    </option>
                    <option value="Hello. We Regret to inform you that the submitted data is incomplete. Please kindly double-check or contact this number:0000000 for service. Thank you">
                        Incomplete data – please review and resubmit.
                    </option>
                    <option value="Hello. We Regret to inform you that you have not submitted the PUP Data. We humbly request you to send it on or before the deadline to avoid any convinience. Thank you.">
                        Missing data – kindly submit before the deadline.
                    </option>
                </select>
                @error('message')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="d-flex justify-content-center">
                <button type="submit" class="btn rounded-pill text-white"
                    style="background-color:#800000; border:none; padding:6px 16px; font-size:1rem; min-width:120px; height:40px;">
                    Send Email
                </button>
            </div>

            <!-- Success/Fail Modal -->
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
            <script>
            document.addEventListener('DOMContentLoaded', function() {
                var modal = new bootstrap.Modal(document.getElementById('notificationModal'));
                modal.show();
            });
            </script>
            @endif
        </form>
    </div>
</div>
    <!-- jQuery (required for Select2) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Select2 CSS & JS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            // Initialize Select2 for emails multi-select
            $('#emails').select2({
                placeholder: 'Select recipient emails',
                allowClear: true,
                width: 'resolve'
            });
        });
    </script>
@endsection
