<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Security Headers Test</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            max-width: 1000px;
            margin: 50px auto;
            padding: 20px;
            background: #f5f5f5;
        }
        .header {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 10px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .header-name {
            font-weight: bold;
            color: #333;
            margin-bottom: 5px;
        }
        .header-value {
            color: #666;
            font-family: monospace;
            padding: 10px;
            background: #f9f9f9;
            border-radius: 4px;
        }
        .status {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
            margin-left: 10px;
        }
        .present { background: #4CAF50; color: white; }
        .missing { background: #f44336; color: white; }
        h1 { color: #333; }
        .info {
            background: #2196F3;
            color: white;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="info">
        <strong>📋 Instructions:</strong> Open DevTools (F12) → Network tab → Reload this page → Click on this HTML file → Check "Response Headers"
    </div>
    
    <h1>🔒 Security Headers Checker</h1>
    
    <div id="headers-container"></div>

    <script>
        // Expected security headers
        const expectedHeaders = [
            'X-Powered-By',
            'X-Frame-Options',
            'X-XSS-Protection',
            'X-Content-Type-Options',
            'Content-Security-Policy',
            'Strict-Transport-Security',
            'Referrer-Policy',
            'Permissions-Policy',
            'Server'
        ];

        const container = document.getElementById('headers-container');
        
        // Fetch current page to check headers
        fetch(window.location.href)
            .then(response => {
                expectedHeaders.forEach(headerName => {
                    const headerValue = response.headers.get(headerName);
                    const div = document.createElement('div');
                    div.className = 'header';
                    
                    const status = headerValue 
                        ? '<span class="status present">✓ Present</span>' 
                        : '<span class="status missing">✗ Missing</span>';
                    
                    div.innerHTML = `
                        <div class="header-name">${headerName} ${status}</div>
                        <div class="header-value">${headerValue || 'Not set'}</div>
                    `;
                    
                    container.appendChild(div);
                });

                // Add note about manual checking
                const note = document.createElement('div');
                note.style.cssText = 'margin-top: 20px; padding: 15px; background: #fff3cd; border-radius: 8px; color: #856404;';
                note.innerHTML = `
                    <strong>⚠️ Note:</strong> Some headers may not be accessible via JavaScript due to security restrictions.
                    <br>For complete verification, check the Network tab in DevTools (F12).
                `;
                container.appendChild(note);
            });
    </script>

    <div style="margin-top: 30px; padding: 20px; background: white; border-radius: 8px;">
        <h2>How to Check Headers Properly:</h2>
        <ol>
            <li>Press <strong>F12</strong> to open Developer Tools</li>
            <li>Go to the <strong>Network</strong> tab</li>
            <li>Reload this page (<strong>Ctrl + F5</strong> for hard reload)</li>
            <li>Click on the first request (this HTML file)</li>
            <li>Scroll down to <strong>Response Headers</strong></li>
            <li>Look for all the security headers listed above</li>
        </ol>
    </div>

    <?php
    // Server-side header check
    echo '<div style="margin-top: 20px; padding: 20px; background: white; border-radius: 8px;">';
    echo '<h2>Server-Side Header Check (PHP):</h2>';
    echo '<pre style="background: #f9f9f9; padding: 15px; border-radius: 4px;">';
    echo "PHP Version: " . PHP_VERSION . "\n";
    echo "expose_php: " . (ini_get('expose_php') ? 'On (should be Off)' : 'Off ✓') . "\n\n";
    echo "Headers sent (that we can see):\n";
    if (function_exists('apache_response_headers')) {
        print_r(apache_response_headers());
    } else {
        echo "apache_response_headers() not available\n";
    }
    echo '</pre>';
    echo '</div>';
    ?>
</body>
</html>