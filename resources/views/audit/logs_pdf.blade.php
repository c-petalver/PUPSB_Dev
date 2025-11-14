<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Audit Logs Report</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 10px;
            margin: 15px;
            line-height: 1.3;
        }
        
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        
        .header h1 {
            margin: 0;
            color: #333;
            font-size: 18px;
        }
        
        .header p {
            margin: 3px 0;
            color: #666;
            font-size: 10px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            font-size: 9px;
        }
        
        th, td {
            border: 1px solid #ddd;
            padding: 4px;
            text-align: left;
            vertical-align: top;
            word-wrap: break-word;
        }
        
        th {
            background-color: #f5f5f5;
            font-weight: bold;
            color: #333;
            font-size: 9px;
        }
        
        .user-column {
            width: 12%;
        }
        
        .action-column {
            width: 40%;
        }
        
        .date-column {
            width: 18%;
        }
        
        .campus-column {
            width: 15%;
        }
        
        .operation-column {
            width: 15%;
        }
        
        .operation-badge {
            padding: 1px 4px;
            border-radius: 2px;
            font-size: 8px;
            font-weight: bold;
            color: white;
            display: inline-block;
        }
        
        .badge-create { background-color: #28a745; }
        .badge-insert { background-color: #28a745; }
        .badge-update { background-color: #007bff; }
        .badge-delete { background-color: #dc3545; }
        .badge-login { background-color: #17a2b8; }
        .badge-logout { background-color: #6c757d; }
        .badge-view { background-color: #ffc107; color: #000; }
        .badge-download { background-color: #20c997; }
        .badge-default { background-color: #6c757d; }
        
        .footer {
            margin-top: 20px;
            text-align: center;
            font-size: 8px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
        
        .no-logs {
            text-align: center;
            padding: 30px;
            color: #666;
            font-style: italic;
        }
        
        .break-word {
            word-break: break-word;
            max-width: 200px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Audit Logs Report</h1>
        <p>Generated on {{ \Carbon\Carbon::now()->format('F d, Y \a\t g:i A') }}</p>
        <p>Total Records: {{ is_countable($logs) ? count($logs) : 0 }}</p>
    </div>

    @if(isset($logs) && is_countable($logs) && count($logs) > 0)
        <table>
            <thead>
                <tr>
                    <th class="user-column">User</th>
                    <th class="operation-column">Operation</th>
                    <th class="action-column">Action Description</th>
                    <th class="date-column">Date & Time</th>
                    <th class="campus-column">Campus</th>
                </tr>
            </thead>
            <tbody>
                @foreach($logs as $log)
                <tr>
                    <td class="user-column">
                        {{ $log->user_name ?? (isset($log->admin) ? trim(($log->admin->first_name ?? '') . ' ' . ($log->admin->last_name ?? '')) : 'Unknown') }}
                    </td>
                    <td class="operation-column">
                        <span class="operation-badge 
                            @switch($log->operation_type ?? '')
                                @case('CREATE')
                                @case('INSERT')
                                    badge-create
                                    @break
                                @case('UPDATE')
                                    badge-update
                                    @break
                                @case('DELETE')
                                    badge-delete
                                    @break
                                @case('LOGIN')
                                    badge-login
                                    @break
                                @case('LOGOUT')
                                    badge-logout
                                    @break
                                @case('VIEW')
                                    badge-view
                                    @break
                                @case('DOWNLOAD')
                                    badge-download
                                    @break
                                @default
                                    badge-default
                            @endswitch">
                            {{ $log->operation_type ?? 'UNKNOWN' }}
                        </span>
                    </td>
                    <td class="action-column break-word">
                        @if(!empty($log->action_description))
                            {{ $log->action_description }}
                        @else
                            @switch($log->operation_type ?? '')
                                @case('LOGIN')
                                    {{ $log->user_name ?? 'User' }} logged in
                                    @break
                                @case('LOGOUT')
                                    {{ $log->user_name ?? 'User' }} logged out
                                    @break
                                @case('VIEW')
                                    Viewed {{ str_replace('_', ' ', $log->table_name ?? 'unknown') }}
                                    @break
                                @case('CREATE')
                                @case('INSERT')
                                    Created {{ str_replace('_', ' ', $log->table_name ?? 'unknown') }}
                                    @break
                                @case('UPDATE')
                                    Updated {{ str_replace('_', ' ', $log->table_name ?? 'unknown') }}
                                    @break
                                @case('DELETE')
                                    Deleted {{ str_replace('_', ' ', $log->table_name ?? 'unknown') }}
                                    @break
                                @default
                                    {{ $log->operation_type ?? 'Unknown' }} operation on {{ str_replace('_', ' ', $log->table_name ?? 'unknown') }}
                            @endswitch
                        @endif
                    </td>
                    <td class="date-column">
                        @if(empty($log->change_date))
                            -
                        @elseif(is_string($log->change_date))
                            {{ $log->change_date }}
                        @else
                            {{ $log->change_date->format('M d, Y H:i:s') }}
                        @endif
                    </td>
                    <td class="campus-column">
                        {{ $log->campus_name ?? '-' }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="no-logs">
            No audit logs found for the specified criteria.
        </div>
    @endif

    <div class="footer">
        <p>This report contains {{ isset($logs) && is_countable($logs) ? count($logs) : 0 }} audit log entries.</p>
        <p>Report generated by Statistics Bulletin System</p>
    </div>
</body>
</html>
