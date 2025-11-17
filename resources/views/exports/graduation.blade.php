<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Graduation Data Report</title>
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
        .calculation-cards {
            display: flex;
            justify-content: space-around;
            margin: 20px 0;
        }
        .calculation-card {
            background-color: #f8f8f8;
            border: 2px solid #ddd;
            border-radius: 8px;
            padding: 15px;
            text-align: center;
            min-width: 150px;
        }
        .calculation-card h4 {
            margin: 0 0 10px 0;
            color: #800000;
        }
        .calculation-card .value {
            font-size: 24px;
            font-weight: bold;
            color: #333;
        }
    </style>
</head>
<body>
    <h1>OPEN STATISTICAL BULLETIN - GRADUATION REPORT</h1>
    
    @if(!empty($calculations))
        <div class="calculation-cards">
            @foreach($calculations as $calc)
                <div class="calculation-card">
                    <h4>{{ $calc['label'] }}</h4>
                    <div class="value">{{ $calc['value'] }}</div>
                </div>
            @endforeach
        </div>
    @endif
    
    @if($viewType === 'table' && !empty($headers) && !empty($rows))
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
    @endif
    
    @if($viewType === 'chart' && !empty($chartImage))
        <div class="chart-container">
            <h3>Graduation Data Chart</h3>
            <img src="{{ $chartImage }}" alt="Graduation Data Chart">
        </div>
    @endif
    
    <div style="margin-top: 30px; text-align: center; font-size: 12px; color: #666;">
        Generated on {{ date('F j, Y \a\t g:i A') }}
        <br>
        Dataset: {{ $dataset->file_name ?? 'Unknown' }}
        @if($dataset->campus)
            | Campus: {{ $dataset->campus->campus_name }}
        @endif
        @if($dataset->schoolYear)
            | School Year: {{ $dataset->schoolYear->school_year }}
        @endif
    </div>
</body>
</html>
