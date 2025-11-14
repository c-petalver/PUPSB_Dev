<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Export Test</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Statistics Report</h1>
        <p>{{ $dataset->file_name ?? 'Data Export' }}</p>
    </div>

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

    @if(!empty($calculations))
    <div style="margin-top: 20px;">
        <h3>Summary</h3>
        @foreach($calculations as $calc)
        <p><strong>{{ $calc['label'] }}:</strong> {{ $calc['value'] }}</p>
        @endforeach
    </div>
    @endif
</body>
</html>
