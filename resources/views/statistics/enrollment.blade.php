@extends('layouts.webhead')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h2 class="text-2xl font-bold mb-4">Statistics Overview</h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- Card: Graduation Statistics -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-xl font-semibold mb-2">🎓 Graduation Statistics</h3>
            <p class="text-gray-700 mb-4">View detailed graduation statistics by degree, program, and campus.</p>
            <a href="{{ route('statistics.graduation') }}" class="text-maroon font-bold hover:underline">View Graduation Stats →</a>
        </div>

        <!-- Card: Gender Distribution -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-xl font-semibold mb-2">🚻 Gender Distribution</h3>
            <p class="text-gray-700 mb-4">Explore gender distribution among graduates and enrollees.</p>
            <a href="{{ route('statistics.gender') }}" class="text-maroon font-bold hover:underline">View Gender Stats →</a>
        </div>

        <!-- Card: Enrollment Statistics -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-xl font-semibold mb-2">📈 Enrollment Statistics</h3>
            <p class="text-gray-700 mb-4">Analyze enrollment trends across different programs and campuses.</p>
            <a href="{{ route('statistics.enrollment') }}" class="text-maroon font-bold hover:underline">View Enrollment Stats →</a>
        </div>
    </div>

    <!-- Yearly Comparison Charts (Placeholder) -->
    <div class="mt-8">
        <h3 class="text-lg font-semibold mb-4">Yearly Comparison</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Chart: Graduation Trends -->
            <div class="bg-white rounded-lg shadow-md p-4">
                <h4 class="font-semibold mb-2">Graduation Trends</h4>
                <!-- Placeholder for Chart.js or other chart library -->
                <canvas id="graduationTrendsChart"></canvas>
            </div>

            <!-- Chart: Enrollment Trends -->
            <div class="bg-white rounded-lg shadow-md p-4">
                <h4 class="font-semibold mb-2">Enrollment Trends</h4>
                <!-- Placeholder for Chart.js or other chart library -->
                <canvas id="enrollmentTrendsChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Scripts for Charts (e.g., Chart.js) -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Sample data for charts
        const graduationData = {
            labels: ['2019', '2020', '2021', '2022', '2023'],
            datasets: [{
                label: 'Graduates',
                data: [120, 150, 170, 200, 230],
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                borderColor: 'rgba(75, 192, 192, 1)',
                borderWidth: 1
            }]
        };

        const enrollmentData = {
            labels: ['2019', '2020', '2021', '2022', '2023'],
            datasets: [{
                label: 'Enrollees',
                data: [300, 350, 400, 450, 500],
                backgroundColor: 'rgba(153, 102, 255, 0.2)',
                borderColor: 'rgba(153, 102, 255, 1)',
                borderWidth: 1
            }]
        };

        // Config for Graduation Trends chart
        const graduationConfig = {
            type: 'line',
            data: graduationData,
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    title: {
                        display: true,
                        text: 'Graduation Trends Over the Years'
                    }
                }
            },
        };

        // Config for Enrollment Trends chart
        const enrollmentConfig = {
            type: 'line',
            data: enrollmentData,
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    title: {
                        display: true,
                        text: 'Enrollment Trends Over the Years'
                    }
                }
            },
        };

        // Render Graduation Trends chart
        const graduationCtx = document.getElementById('graduationTrendsChart').getContext('2d');
        new Chart(graduationCtx, graduationConfig);

        // Render Enrollment Trends chart
        const enrollmentCtx = document.getElementById('enrollmentTrendsChart').getContext('2d');
        new Chart(enrollmentCtx, enrollmentConfig);
    });
</script>
@endsection