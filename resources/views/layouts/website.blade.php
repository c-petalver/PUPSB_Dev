@extends('layouts.webhead')

@section('content')
<div class="container">
    <!-- Top Row: Clickable Stat Cards -->
    <div class="row text-center mb-4">
        <!-- Graduate Total Card -->
        <div class="col-md-4 mb-3">
            <div class="card p-3">
                <a href="{{ route('graduationdata.page') }}" class="stat-link">
                    <h5>Graduate Total</h5>
                    <h3 id="graduateTotal">--</h3>
                    <small id="graduateYear">Year: ----</small>
                </a>
            </div>
        </div>
        <!-- Gender Distribution Card -->
        <div class="col-md-4 mb-3">
            <div class="card p-3">
                <a href="{{ route('gender.page') }}" class="stat-link">
                    <h5>Gender Distribution</h5>
                    <h3>
                        Male: <span id="malePercentage">--</span>% <br>
                        Female: <span id="femalePercentage">--</span>%
                    </h3>
                    <small id="genderYear">Year: ----</small>
                </a>
            </div>
        </div>
        <!-- Enrollment Rate Card -->
        <div class="col-md-4 mb-3">
            <div class="card p-3">
                <a href="{{ route('enrollment.page') }}" class="stat-link">
                    <h5>Enrollment Rate</h5>
                    <h3 id="enrollmentRate">--% Increase</h3>
                    <small id="enrollmentYear">Year: ----</small>
                </a>
            </div>
        </div>
    </div>

    <!-- Second Row: Charts (Side by Side) -->
    <div class="row">
        <!-- Graduation Chart -->
        <div class="col-md-4 mb-3">
            <div class="chart-container" style="height:300px; border:1px solid #ccc; border-radius:4px; padding:10px;">
                <h5 class="text-center">Graduation Data</h5>
                <canvas id="graduationChart"></canvas>
            </div>
        </div>
        <!-- Gender Distribution Chart -->
        <div class="col-md-4 mb-3">
            <div class="chart-container" style="height:300px; border:1px solid #ccc; border-radius:4px; padding:10px;">
                <h5 class="text-center">Gender Distribution</h5>
                <canvas id="genderChart"></canvas>
            </div>
        </div>
        <!-- Enrollment Chart -->
        <div class="col-md-4 mb-3">
            <div class="chart-container" style="height:300px; border:1px solid #ccc; border-radius:4px; padding:10px;">
                <h5 class="text-center">Enrollment Data</h5>
                <canvas id="enrollmentChart"></canvas>
            </div>
        </div>
    </div>
    
    <!-- Optional: Latest Releases / Reports Section -->
    <div class="row mt-4">
        <div class="col-12">
            <h3>Latest Releases / Reports</h3>
            <ul>
                <li><strong>Report Title 1:</strong> Brief description here.</li>
                <li><strong>Report Title 2:</strong> Brief description here.</li>
                <li><strong>Report Title 3:</strong> Brief description here.</li>
            </ul>
        </div>
    </div>
</div>

<!-- Optional: Custom CSS for the charts -->
<style>
    .chart-container canvas {
        width: 100% !important;
        height: 100% !important;
    }
    .stat-link {
        text-decoration: none;
        color: inherit;
        display: block;
    }
    .stat-link h5, .stat-link h3, .stat-link small {
        margin: 0;
        padding: 0;
    }
</style>

<!-- Include Bootstrap CSS if not already included in your layout -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css">

<!-- Include Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', () => {
    // Fetch Graduation Data and render Graduation Chart
    fetch("{{ url('/api/graduation-data') }}")
        .then(response => response.json())
        .then(data => {
            const totalGraduates = data.graduates ? data.graduates.reduce((sum, val) => sum + val, 0) : 0;
            document.getElementById('graduateTotal').textContent = totalGraduates;
            document.getElementById('graduateYear').textContent = "Year: " + (data.labels[data.labels.length - 1] || 'N/A');
            
            const ctxGrad = document.getElementById('graduationChart').getContext('2d');
            new Chart(ctxGrad, {
                type: 'line',
                data: {
                    labels: data.labels,
                    datasets: [{
                        label: 'Graduates',
                        data: data.graduates,
                        borderColor: '#4caf50',
                        backgroundColor: 'rgba(76,175,80,0.2)',
                        borderWidth: 2,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false
                }
            });
        })
        .catch(error => console.error("Graduation data error:", error));

    // Fetch Gender Distribution Data and render Gender Chart
    fetch("{{ url('/api/gender-distribution') }}")
        .then(response => response.json())
        .then(data => {
            const total = data.male + data.female;
            const malePerc = total ? ((data.male / total) * 100).toFixed(1) : 0;
            const femalePerc = total ? ((data.female / total) * 100).toFixed(1) : 0;
            document.getElementById('malePercentage').textContent = malePerc;
            document.getElementById('femalePercentage').textContent = femalePerc;
            document.getElementById('genderYear').textContent = "Year: 2025"; // example
            
            const ctxGender = document.getElementById('genderChart').getContext('2d');
            new Chart(ctxGender, {
                type: 'pie',
                data: {
                    labels: ['Male', 'Female'],
                    datasets: [{
                        data: [data.male, data.female],
                        backgroundColor: ['#3e95cd', '#ff4c4c'],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false
                }
            });
        })
        .catch(error => console.error("Gender data error:", error));

    // Fetch Enrollment Data and render Enrollment Chart
    fetch("{{ url('/api/enrollment-data') }}")
        .then(response => response.json())
        .then(data => {
            const lastRate = data.enrollmentRates ? data.enrollmentRates[data.enrollmentRates.length - 1] : 0;
            document.getElementById('enrollmentRate').textContent = lastRate.toFixed(1) + "% Increase";
            document.getElementById('enrollmentYear').textContent = "Year: " + (data.labels[data.labels.length - 1] || 'N/A');
            
            const ctxEnroll = document.getElementById('enrollmentChart').getContext('2d');
            new Chart(ctxEnroll, {
                type: 'line',
                data: {
                    labels: data.labels,
                    datasets: [{
                        label: 'Enrollment Rate (%)',
                        data: data.enrollmentRates,
                        borderColor: '#ff9800',
                        backgroundColor: 'rgba(255,152,0,0.2)',
                        borderWidth: 2,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false
                }
            });
        })
        .catch(error => console.error("Enrollment data error:", error));
});
</script>
@endsection
