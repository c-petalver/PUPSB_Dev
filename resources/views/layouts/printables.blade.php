@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <h1>Welcome to Printables</h1>
    <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chart.js Image Export</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <h1>Gender Distribution Chart</h1>
    <canvas id="myChart" width="400" height="400"></canvas>
    <button id="downloadBtn">Download Chart as Image</button>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const ctx = document.getElementById('myChart').getContext('2d');

            fetch("{{ url('/api/gender-distribution') }}")
                .then(response => response.json())
                .then(data => {
                    const genderData = {
                        labels: ['Male', 'Female'],
                        datasets: [{
                            label: 'Gender Distribution',
                            data: [data.male, data.female],
                            backgroundColor: ['#3e95cd', '#ff4c4c'],
                            borderWidth: 1
                        }]
                    };

                    const myChart = new Chart(ctx, {
                        type: 'pie',
                        data: genderData,
                        options: {
                            responsive: true,
                            maintainAspectRatio: false
                        }
                    });

                    document.getElementById('downloadBtn').addEventListener('click', () => {
                        const imageUrl = myChart.toBase64Image();
                        const link = document.createElement('a');
                        link.href = imageUrl;
                        link.download = 'gender_distribution_chart.png';
                        link.click();
                    });
                })
                .catch(error => console.error('Error fetching gender data:', error));
        });
    </script>
</body>
</html>

@endsection
