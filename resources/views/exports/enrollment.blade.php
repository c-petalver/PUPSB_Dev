<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Enrollment Data Report</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
        }
        h1 {
            color: #800000;
            text-align: center;
            margin-bottom: 20px;
        }
        .table-container {
            width: 100%;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #800000;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .chart-container {
            width: 100%;
            text-align: center;
            margin-top: 30px;
        }
        .chart-container img {
            max-width: 100%;
            height: auto;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            font-size: 12px;
            color: #666;
        }
    </style>
</head>
<body>
    <h1>Enrollment Data Report</h1>
    <p>Generated on: {{ date('F j, Y') }}</p>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    @foreach($headers as $header)
                    <th>{{ $header }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach($rows as $row)
                <tr>
                    @foreach($row as $cell)
                    <td>{{ $cell }}</td>
                    @endforeach
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if($chartImage)
    <div class="chart-container">
        <img src="data:image/jpeg;base64,{{ str_replace('data:image/jpeg;base64,', '', $chartImage) }}" alt="Chart">
    </div>
    @endif

    <div class="footer">
        <p>Report generated from {{ $dataset->file_name }}</p>
    </div>
</body>
</html>
