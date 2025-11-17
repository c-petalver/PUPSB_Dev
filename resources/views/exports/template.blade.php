<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            margin: 20px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 3px solid #800000;
        }
        .logo {
            width: 80px;
            height: auto;
            margin-bottom: 10px;
        }
        .title {
            font-size: 18px;
            font-weight: bold;
            margin: 10px 0;
            color: #800000;
        }
        .sub-title {
            font-size: 16px;
            font-weight: bold;
            margin: 5px 0;
            color: #800000;
        }
        .sub2-title {
            font-size: 14px;
            font-weight: bold;
            margin: 5px 0;
            color: #666;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 11px;
            margin: 20px 0;
        }
        th {
            background-color: #800000;
            color: white;
            font-weight: bold;
            padding: 8px 6px;
            text-align: center;
            border: 1px solid #666;
        }
        td {
            border: 1px solid #666;
            padding: 6px;
            text-align: center;
        }
        tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        tbody tr:hover {
            background-color: #f5f5f5;
        }
        .calculations {
            display: table;
            width: 100%;
            margin: 20px 0;
        }
        .calc-card {
            display: table-cell;
            width: 33.33%;
            background: #f8f8f8;
            border: 1px solid #800000;
            padding: 15px;
            text-align: center;
            vertical-align: middle;
        }
        .calc-label {
            font-size: 12px;
            color: #666;
            margin-bottom: 8px;
            font-weight: normal;
        }
        .calc-value {
            font-size: 16px;
            color: #800000;
            font-weight: bold;
        }
        .chart-container {
            text-align: center;
            margin: 30px 0;
            page-break-inside: avoid;
        }
        .chart-container img {
            max-width: 100%;
            height: auto;
            border: 1px solid #ddd;
        }
        @page {
            margin: 1cm;
            size: A4;
        }
    </style>
</head>
<body>
    <div class="header">
        @if(file_exists(public_path('images/puplogo.png')))
            <img src="{{ public_path('images/puplogo.png') }}" class="logo" alt="PUP Logo">
        @endif
        <div class="title">POLYTECHNIC UNIVERSITY OF THE PHILIPPINES</div>
        <div class="sub-title">OPEN STATISTICAL BULLETIN</div>
        <div class="sub2-title">{{ $dataset->file_name ?? 'DATA REPORT' }}</div>
    </div>

    @if(!empty($calculations))
    <div class="calculations">
        @foreach($calculations as $calc)
        <div class="calc-card">
            <div class="calc-label">{{ $calc['label'] }}</div>
            <div class="calc-value">{{ $calc['value'] }}</div>
        </div>
        @endforeach
    </div>
    @endif

    @if(!empty($headers) && !empty($rows))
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
    @endif

    @if(isset($chartImage) && $chartImage)
    <div class="chart-container">
        <img src="data:image/jpeg;base64,{{ str_replace('data:image/jpeg;base64,', '', $chartImage) }}" alt="Chart">
    </div>
    @endif
</body>
</html>
