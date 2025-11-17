@extends('layouts.error')

@section('title', 'Unauthorized')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-danger">
                <div class="card-header bg-danger text-white">Access Denied</div>
                <div class="card-body text-center">
                    <h1 class="display-4"><i class="bi bi-shield-lock"></i> 403</h1>
                    <p class="lead">Sorry, you do not have permission to access this page.</p>
                    <a href="{{ url()->previous() }}" class="btn btn-secondary mt-3">Go Back</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
