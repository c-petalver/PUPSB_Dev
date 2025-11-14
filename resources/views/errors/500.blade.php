@extends('layouts.app')

@section('content')
<div class="container-fluid px-4 py-4">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-danger text-white text-center">
                    <h4 class="mb-0">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        Server Error (500)
                    </h4>
                </div>
                <div class="card-body text-center p-5">
                    <div class="mb-4">
                        <i class="fas fa-server text-danger" style="font-size: 4rem;"></i>
                    </div>
                    
                    <h3 class="text-danger mb-3">Oops! Something went wrong</h3>
                    
                    <p class="text-muted mb-4">
                        We encountered an unexpected error while processing your request. 
                        This issue has been automatically logged and our technical team has been notified.
                    </p>

                    @if(config('app.debug') && isset($exception))
                        <div class="alert alert-warning text-start">
                            <h6>Debug Information:</h6>
                            <strong>Error:</strong> {{ $exception->getMessage() }}<br>
                            <strong>File:</strong> {{ $exception->getFile() }}<br>
                            <strong>Line:</strong> {{ $exception->getLine() }}
                        </div>
                    @endif

                    <div class="d-grid gap-2 d-md-flex justify-content-md-center">
                        <button class="btn btn-primary me-md-2" onclick="window.history.back()">
                            <i class="fas fa-arrow-left me-1"></i> Go Back
                        </button>
                        <a href="{{ route('admin.dashboard') ?? '/' }}" class="btn btn-outline-primary">
                            <i class="fas fa-home me-1"></i> Dashboard
                        </a>
                    </div>

                    <div class="mt-4">
                        <small class="text-muted">
                            Error ID: {{ Str::random(8) }} | Time: {{ now()->format('Y-m-d H:i:s') }}
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Auto-refresh after 30 seconds if error persists
setTimeout(() => {
    if (confirm('Would you like to try refreshing the page?')) {
        window.location.reload();
    }
}, 30000);
</script>
@endsection
