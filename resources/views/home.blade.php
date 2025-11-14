
@extends('layouts.header')

@section('content')
<div class="container">
    <!-- Statistics Section -->
    <div class="row mb-5 d-flex align-items-stretch"> <!-- Add d-flex and align-items-stretch to make cards the same height -->
        <!-- Graduation Rate Card -->
        <div class="col-md-4">
            <div class="card text-center h-100"> <!-- h-100 ensures the card stretches to the same height -->
                <div class="card-body">
                    <h4 class="card-title">Graduate total</h4>
                    <p class="fs-3 fw-bold">450</p>
                    <p class="text-muted">Year: 2025</p>
                </div>
            </div>
        </div>

        <!-- Gender Distribution Card -->
        <div class="col-md-4">
            <div class="card text-center h-100"> <!-- h-100 ensures the card stretches to the same height -->
                <div class="card-body">
                    <h4 class="card-title">Gender Distribution</h4>
                    <p class="fs-3 fw-bold">Male: 52%</p>
                    <p class="fs-3 fw-bold">Female: 48%</p>
                    <p class="text-muted">Year: 2025</p>
                </div>
            </div>
        </div>

        <!-- Enrollment Rate Card -->
        <div class="col-md-4">
            <div class="card text-center h-100"> <!-- h-100 ensures the card stretches to the same height -->
                <div class="card-body">
                    <h4 class="card-title">Enrollment Rate</h4>
                    <p class="fs-3 fw-bold">10% Increase</p>
                    <p class="text-muted">Year: 2025</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Graph for Yearly Statistics -->
    <div class="row mb-5">
        <!-- Graduation Rate Yearly Graph -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Graduate (Yearly)</h4>
                    <canvas id="graduationTotalChart"></canvas> <!-- Change to canvas -->
                </div>
            </div>
        </div>

        <!-- Gender Distribution Yearly Graph -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Gender Distribution (Yearly)</h4>
                    <canvas id="genderChart"></canvas> <!-- Change to canvas -->
                </div>
            </div>
        </div>

        <!-- Enrollment Rate Yearly Graph -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Enrollment Rate (Yearly)</h4>
                    <canvas id="enrollmentChart"></canvas> <!-- Change to canvas -->
                </div>
            </div>
        </div>
    </div>

    <!-- Latest Releases or Reports Section -->
    <div class="latest-releases">
        <h3 class="mb-4">Latest Releases / Reports</h3>
        <div class="list-group">
            <a href="#" class="list-group-item list-group-item-action">
                <h5 class="mb-1">Report Title 1</h5>
                <small>Released on: January 10, 2025</small>
                <p class="mb-1">Summary of the report goes here. This is a short description of the latest release.</p>
            </a>
            <a href="#" class="list-group-item list-group-item-action">
                <h5 class="mb-1">Report Title 2</h5>
                <small>Released on: January 5, 2025</small>
                <p class="mb-1">Summary of the report goes here. This is a short description of the latest release.</p>
            </a>
            <a href="#" class="list-group-item list-group-item-action">
                <h5 class="mb-1">Report Title 3</h5>
                <small>Released on: December 30, 2024</small>
                <p class="mb-1">Summary of the report goes here. This is a short description of the latest release.</p>
            </a>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
    /* Optional: Style customization */
    .fs-3 {
        font-size: 2rem; /* Larger font size for stats */
    }

    .fw-bold {
        font-weight: bold;
    }

    .text-muted {
        color: #6c757d; /* Light gray text for year */
    }

    .list-group-item {
        padding: 1.5rem;
    }

    /* Optional: Style for the card containers */
    .card {
        box-shadow: 0 2px 8px rgba(0,0,0,.1);
        border-radius: 8px;
    }

    /* Style for canvas */
    canvas {
        width: 100%;
        height: auto; /* Make chart responsive */
    }
</style>
@endsection

@extends('layouts.header')

@section('content')
<div class="container">
    <!-- Statistics Section -->
    <div class="row mb-5 d-flex align-items-stretch">
        <!-- Graduation Rate Card -->
        <div class="col-md-4">
            <div class="card text-center h-100">
                <div class="card-body">
                    <h4 class="card-title">Graduate total</h4>
                    <p class="fs-3 fw-bold">{{ $data->graduate_total ?? 'N/A' }}</p>
                    <p class="text-muted">Year: {{ $data->school_year ?? 'N/A' }}</p>
                </div>
            </div>
        </div>

        <!-- Gender Distribution Card -->
        <div class="col-md-4">
            <div class="card text-center h-100">
                <div class="card-body">
                    <h4 class="card-title">Gender Distribution</h4>
                    <p class="fs-3 fw-bold">Male: {{ $data->male_total ?? '0' }}%</p>
                    <p class="fs-3 fw-bold">Female: {{ $data->female_total ?? '0' }}%</p>
                    <p class="text-muted">Year: {{ $data->school_year ?? 'N/A' }}</p>
                </div>
            </div>
        </div>

        <!-- Enrollment Rate Card -->
        <div class="col-md-4">
            <div class="card text-center h-100">
                <div class="card-body">
                    <h4 class="card-title">Enrollment Rate</h4>
                    <p class="fs-3 fw-bold">{{ $data->enrollment_rate ?? 'N/A' }}% Increase</p>
                    <p class="text-muted">Year: {{ $data->school_year ?? 'N/A' }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
