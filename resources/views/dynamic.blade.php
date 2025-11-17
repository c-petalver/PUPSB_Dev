<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background-color: #800000;
            color: white;
            padding: 30px 20px;
            text-align: center;
            border-radius: 8px 8px 0 0;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
        }
        .header p {
            margin: 5px 0 0 0;
            font-size: 14px;
            opacity: 0.9;
        }
        .content {
            background-color: #f9f9f9;
            padding: 30px;
            border: 1px solid #ddd;
            border-top: none;
        }
        .message-box {
            background-color: white;
            border-left: 4px solid #800000;
            padding: 20px;
            margin: 0 0 20px 0;
            border-radius: 4px;
            font-size: 16px;
            line-height: 1.8;
        }
        .info-box {
            background-color: #e8f4f8;
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        .info-box strong {
            color: #800000;
        }
        .footer {
            text-align: center;
            padding: 20px;
            background-color: #f0f0f0;
            border-radius: 0 0 8px 8px;
            color: #666;
            font-size: 13px;
        }
        .footer p {
            margin: 5px 0;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1> PUP Statistical Data</h1>
        <p>Polytechnic University of the Philippines</p>
    </div>
    
    <div class="content">
        <div class="message-box">
            {{ $data['message'] }}
        </div>
        
        <div class="info-box">
            <strong>Report Period:</strong><br>
            {{ $data['schoolYear'] }}
            @if($data['semester'] != 'All Semesters')
                - {{ $data['semester'] }}
            @endif
        </div>
    </div>
    
    <div class="footer">
        <p><strong>Polytechnic University of the Philippines</strong></p>
        <p>This is an automated notification. Please do not reply to this email.</p>
    </div>
</body>
</html>
                    <div class="summary-number">{{ $data['totalUploads'] }}</div>
                    <div class="summary-label">Total Uploads</div>
                </div>
                <div class="summary-item">
                    <div class="summary-number">{{ $data['totalApproved'] }}</div>
                    <div class="summary-label">Approved Uploads</div>
                </div>
            </div>
        </div>
        
        <h3>🏫 Campus-wise Upload Status</h3>
        <table>
            <thead>
                <tr>
                    <th>Campus</th>
                    <th style="text-align: center;">Total Uploads</th>
                    <th style="text-align: center;">Approved</th>
                    <th style="text-align: center;">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data['uploadStats'] as $stat)
                    <tr>
                        <td><strong>{{ $stat->campus_name }}</strong></td>
                        <td style="text-align: center;">{{ $stat->total_uploads }}</td>
                        <td style="text-align: center;">{{ $stat->approved_uploads }}</td>
                        <td style="text-align: center;">
                            @if($stat->total_uploads > 0)
                                @if($stat->approved_uploads == $stat->total_uploads)
                                    <span class="status-approved">✓ All Approved</span>
                                @elseif($stat->approved_uploads > 0)
                                    <span class="status-pending">⚠ Partially Approved</span>
                                @else
                                    <span class="status-pending">⏳ Pending Review</span>
                                @endif
                            @else
                                <span class="status-none">✗ No Uploads</span>
                            @endif
                        </td>
                    </tr>
                    @if($stat->upload_details)
                        <tr>
                            <td colspan="4" style="background-color: #f9f9f9;">
                                <div class="details-section">
                                    <strong>📄 Upload Details:</strong>
                                    @foreach(explode('|||', $stat->upload_details) as $detail)
                                        <div class="detail-item">• {{ $detail }}</div>
                                    @endforeach
                                </div>
                            </td>
                        </tr>
                    @endif
                @empty
                    <tr>
                        <td colspan="4" style="text-align: center; padding: 30px; color: #999;">
                            No data available for the selected period
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        
        <div style="margin-top: 30px; padding: 15px; background-color: #fff9e6; border-radius: 6px; border-left: 4px solid #ffc107;">
            <h4 style="margin-top: 0;">📝 Important Notes:</h4>
            <ul>
                <li>This report is automatically generated based on real-time data from the PUP Statistics Bulletin System.</li>
                <li>Upload status reflects the current approval state in the system.</li>
                <li>For any discrepancies or questions, please contact the system administrator.</li>
                @if($data['totalUploads'] == 0)
                    <li><strong>Action Required:</strong> No uploads have been recorded for the selected period.</li>
                @endif
            </ul>
        </div>
    </div>
    
    <div class="footer">
        <p><strong>Polytechnic University of the Philippines</strong></p>
        <p>Statistical Data Management System</p>
        <p style="font-size: 0.8em; color: #999;">This is an automated email. Please do not reply directly to this message.</p>
        <p style="font-size: 0.8em; color: #999;">Generated on {{ date('F d, Y h:i A') }}</p>
    </div>
</body>
</html>
