@extends('layouts.app')

@section('content')
<div class="container-fluid px-4 py-4">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-warning text-dark text-center">
                    <h4 class="mb-0">
                        <i class="fas fa-search me-2"></i>
                        Page Not Found (404)
                    </h4>
                </div>
                <div class="card-body text-center p-5">
                    <div class="mb-4">
                        <i class="fas fa-question-circle text-warning" style="font-size: 4rem;"></i>
                    </div>
                    
                    <h3 class="text-warning mb-3">Page Not Found</h3>
                    
                    <p class="text-muted mb-4">
                        The page you are looking for might have been removed, had its name changed, 
                        or is temporarily unavailable.
                    </p>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-center">
                        <button class="btn btn-primary me-md-2" onclick="window.history.back()">
                            <i class="fas fa-arrow-left me-1"></i> Go Back
                        </button>
                        <a href="{{ route('admin.dashboard') ?? '/' }}" class="btn btn-outline-primary">
                            <i class="fas fa-home me-1"></i> Dashboard
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
