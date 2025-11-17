<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JWT Token Info - StatsBulletin</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        .card {
            background: white;
            border-radius: 12px;
            padding: 30px;
            margin-bottom: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        h1 {
            color: #333;
            margin-bottom: 10px;
            font-size: 28px;
        }
        h2 {
            color: #555;
            margin-bottom: 15px;
            font-size: 20px;
            border-bottom: 2px solid #667eea;
            padding-bottom: 10px;
        }
        .status {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 14px;
            margin-bottom: 20px;
        }
        .status.success { background: #4CAF50; color: white; }
        .status.error { background: #f44336; color: white; }
        .status.warning { background: #ff9800; color: white; }
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 15px;
            margin: 20px 0;
        }
        .info-item {
            background: #f5f5f5;
            padding: 15px;
            border-radius: 8px;
            border-left: 4px solid #667eea;
        }
        .info-label {
            font-size: 12px;
            color: #666;
            text-transform: uppercase;
            margin-bottom: 5px;
            font-weight: 600;
        }
        .info-value {
            font-size: 16px;
            color: #333;
            word-break: break-all;
        }
        .token-box {
            background: #2c3e50;
            color: #ecf0f1;
            padding: 20px;
            border-radius: 8px;
            font-family: 'Courier New', monospace;
            font-size: 13px;
            word-break: break-all;
            position: relative;
            margin: 15px 0;
        }
        .copy-btn {
            position: absolute;
            top: 10px;
            right: 10px;
            background: #667eea;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 12px;
            transition: all 0.3s;
        }
        .copy-btn:hover {
            background: #5568d3;
        }
        .copy-btn.copied {
            background: #4CAF50;
        }
        .button-group {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }
        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }
        .btn-primary {
            background: #667eea;
            color: white;
        }
        .btn-primary:hover {
            background: #5568d3;
        }
        .btn-success {
            background: #4CAF50;
            color: white;
        }
        .btn-success:hover {
            background: #45a049;
        }
        .btn-danger {
            background: #f44336;
            color: white;
        }
        .btn-danger:hover {
            background: #da190b;
        }
        .usage-example {
            background: #f9f9f9;
            border-left: 4px solid #667eea;
            padding: 15px;
            margin: 10px 0;
            border-radius: 4px;
        }
        .usage-example code {
            background: #e8e8e8;
            padding: 2px 6px;
            border-radius: 3px;
            font-family: 'Courier New', monospace;
        }
        .loading {
            text-align: center;
            padding: 40px;
            color: #666;
        }
        .spinner {
            border: 4px solid #f3f3f3;
            border-top: 4px solid #667eea;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 1s linear infinite;
            margin: 0 auto 20px;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <h1>🔐 JWT Token Dashboard</h1>
            <p style="color: #666; margin-bottom: 20px;">View and manage your JSON Web Token for API authentication</p>
            
            <div id="loading" class="loading">
                <div class="spinner"></div>
                <p>Loading token information...</p>
            </div>

            <div id="content" style="display: none;"></div>
        </div>
    </div>

    <script>
        // Fetch token information
        async function fetchTokenInfo() {
            try {
                const response = await fetch('/api/auth/token', {
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                });
                
                const data = await response.json();
                
                document.getElementById('loading').style.display = 'none';
                document.getElementById('content').style.display = 'block';
                
                if (data.success) {
                    displayTokenInfo(data);
                } else {
                    displayError(data);
                }
            } catch (error) {
                document.getElementById('loading').style.display = 'none';
                document.getElementById('content').style.display = 'block';
                document.getElementById('content').innerHTML = `
                    <span class="status error">❌ Error</span>
                    <h2>Failed to Load Token</h2>
                    <p style="color: #666; margin: 15px 0;">${error.message}</p>
                    <div class="button-group">
                        <a href="/admin" class="btn btn-primary">Go to Dashboard</a>
                        <button onclick="location.reload()" class="btn btn-success">Retry</button>
                    </div>
                `;
            }
        }

        function displayTokenInfo(data) {
            const content = document.getElementById('content');
            content.innerHTML = `
                <span class="status success">✓ Active Token</span>
                
                <h2>Token Information</h2>
                <div class="info-grid">
                    <div class="info-item">
                        <div class="info-label">Token ID</div>
                        <div class="info-value">${data.token.token_id || 'N/A'}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Token Type</div>
                        <div class="info-value">${data.token.type}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Issued At</div>
                        <div class="info-value">${data.token.issued_at}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Expires At</div>
                        <div class="info-value">${data.token.expires_at}</div>
                    </div>
                </div>

                <h2>User Information</h2>
                <div class="info-grid">
                    <div class="info-item">
                        <div class="info-label">User ID</div>
                        <div class="info-value">${data.user.id}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Email</div>
                        <div class="info-value">${data.user.email}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Role</div>
                        <div class="info-value">${data.user.role}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Type</div>
                        <div class="info-value">${data.user.type}</div>
                    </div>
                </div>

                <h2>Your JWT Token</h2>
                <div class="token-box">
                    <button class="copy-btn" onclick="copyToken('${data.token.jwt}')">📋 Copy</button>
                    ${data.token.jwt}
                </div>

                <h2>How to Use</h2>
                <div class="usage-example">
                    <strong>Authorization Header:</strong><br>
                    <code>${data.usage.header}</code>
                </div>
                <div class="usage-example">
                    <strong>cURL Example:</strong><br>
                    <code>curl -H "Authorization: Bearer ${data.token.jwt.substring(0, 20)}..." ${data.usage.api_base_url}/endpoint</code>
                </div>
                <div class="usage-example">
                    <strong>JavaScript Fetch:</strong><br>
                    <code>fetch('${data.usage.api_base_url}/endpoint', { headers: { 'Authorization': 'Bearer YOUR_TOKEN' } })</code>
                </div>

                <div class="button-group">
                    <button onclick="refreshToken()" class="btn btn-success">🔄 Refresh Token</button>
                    <a href="/admin" class="btn btn-primary">← Back to Dashboard</a>
                    <a href="/security-test.php" class="btn btn-primary" target="_blank">🔒 Test Security Headers</a>
                </div>
            `;
        }

        function displayError(data) {
            const content = document.getElementById('content');
            content.innerHTML = `
                <span class="status error">❌ ${data.error}</span>
                <h2>${data.error}</h2>
                <p style="color: #666; margin: 15px 0;">${data.message}</p>
                <div class="button-group">
                    <a href="/logout" class="btn btn-danger">Logout & Login Again</a>
                    <a href="/admin" class="btn btn-primary">Go to Dashboard</a>
                </div>
            `;
        }

        function copyToken(token) {
            navigator.clipboard.writeText(token).then(() => {
                const btn = event.target;
                const originalText = btn.textContent;
                btn.textContent = '✓ Copied!';
                btn.classList.add('copied');
                setTimeout(() => {
                    btn.textContent = originalText;
                    btn.classList.remove('copied');
                }, 2000);
            });
        }

        async function refreshToken() {
            if (!confirm('Are you sure you want to refresh your token? The old token will be revoked.')) {
                return;
            }

            try {
                const response = await fetch('/api/auth/token/refresh', {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                });
                
                const data = await response.json();
                
                if (data.success) {
                    alert('Token refreshed successfully!');
                    location.reload();
                } else {
                    alert('Failed to refresh token: ' + data.message);
                }
            } catch (error) {
                alert('Error refreshing token: ' + error.message);
            }
        }

        // Load token info on page load
        fetchTokenInfo();
    </script>
</body>
</html>