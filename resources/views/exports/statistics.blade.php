<!DOCTYPE html>
<html>
<head>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            margin: 20px;
        }
        .header {
            text-align: center;
            position: relative;
            margin-bottom: 20px;
        }
        .logo {
            width: 70px;
            position: absolute;
            left: 20px;
            top: 0;
        }
        .title {
            font-size: 16px;
            font-weight: bold;
            margin-top: 10px;
        }
        .sub-title {
            font-size: 14px;
            font-weight: bold;
            margin-top: 5px;
        }
        .sub2-title {
            font-size: 13px;
            font-weight: bold;
            margin-top: 5px;
        }
        
        .line {
            border-top: 3px solid #000;
            margin: 10px 0 20px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }
        th, td {
            border: 1px solid #000;
            padding: 6px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="header">
        <img src="{{ public_path('images/pup-logo.png') }}" class="logo">
        <div class="title">POLYTECHNIC UNIVERSITY OF THE PHILIPPINES</div>
        <div class="sub-title">OPEN STATISTICAL BULLETIN</div>
        <div class="sub2-title">{{ strtoupper($dataset->data_type) }} REPORT</div>
    </div>

    <div class="line"></div>

    <table>
        <thead>
            <tr>
                <th>Program</th>
                <th>Campus</th>
                <th>School Year</th>
                @if($dataset->data_type === 'enrollment')
                    <th>Enrollment Count</th>
                    <th>Enrollment %</th>
                @elseif($dataset->data_type === 'graduation')
                    <th>Graduate Count</th>
                    <th>Graduate %</th>
                @elseif($dataset->data_type === 'gender')
                    <th>Male Count</th>
                    <th>Male %</th>
                    <th>Female Count</th>
                    <th>Female %</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @foreach($statistics as $stat)
            <tr>
                <td>{{ optional($stat->program)->program_type ?? 'N/A' }}</td>
                <td>{{ optional($stat->campus)->campus_name ?? 'N/A' }}</td>
                <td>{{ optional($stat->schoolYear)->school_year ?? 'N/A' }}</td>
                @if($dataset->data_type === 'enrollment')
                    <td>{{ $stat->enrollment_count ?? 0 }}</td>
                    <td>{{ $stat->enrollment_percentage ?? '0.00' }}%</td>
                @elseif($dataset->data_type === 'graduation')
                    <td>{{ $stat->graduate_count ?? 0 }}</td>
                    <td>{{ $stat->graduate_percentage ?? '0.00' }}%</td>
                @elseif($dataset->data_type === 'gender')
                    <td>{{ $stat->male_count ?? 0 }}</td>
                    <td>{{ $stat->male_percentage ?? '0.00' }}%</td>
                    <td>{{ $stat->female_count ?? 0 }}</td>
                    <td>{{ $stat->female_percentage ?? '0.00' }}%</td>
                @endif
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
