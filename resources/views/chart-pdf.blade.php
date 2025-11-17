@extends('layouts.app')

@section('title', 'Gender Distribution Chart PDF')

@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gender Distribution Chart</title>
    <style>
        /* Style for PDF */
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
            margin: 0;
        }

        h1 {
            text-align: center;
        }

        .chart-container {
            text-align: center;
            margin-top: 30px;
        }

        /* Add custom styles as needed */
    </style>
</head>
<body>
    <h1>Gender Distribution Chart</h1>

    <!-- Chart Image or Generated Chart -->
    <div class="chart-container">
        <img src="{{ asset('images/gender_distribution_chart.png') }}" alt="Gender Distribution Chart">
    </div>

</body>
</html>
@endsection
