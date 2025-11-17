# Device Detection System - Troubleshooting Guide

## Common Issues and Solutions

### 1. **Database Issues**

#### Error: "Table doesn't exist"
**Solution:**
```sql
-- Make sure you've run the database creation script
-- In MySQL Workbench, execute:
SOURCE /path/to/database_device_detection_tables.sql;

-- Or copy and paste the contents directly
```

#### Error: "Column not found"
**Solution:**
```sql
-- Check if tables were created properly
SHOW TABLES LIKE '%device%';
DESCRIBE admin_trusted_devices;
DESCRIBE device_verification_logs;
DESCRIBE device_verification_tokens;
```

### 2. **Email Issues**

#### Error: "Failed to send device verification email"
**Possible causes:**
1. SMTP settings not configured
2. Email queue not running
3. Mail driver issues

**Solutions:**
```bash
# Test email configuration
php artisan tinker
Mail::raw('Test email', function($msg) { $msg->to('your@email.com')->subject('Test'); });

# Check email queue
php artisan queue:work

# Check logs
tail -f storage/logs/laravel.log
```

#### Email template not loading
```bash
# Clear view cache
php artisan view:clear

# Check if template exists
ls -la resources/views/emails/device-verification.blade.php
```

### 3. **Route Issues**

#### Error: "Route not found"
**Check routes are properly registered:**
```bash
php artisan route:list | grep device
```

**Expected routes:**
- GET `/device/verify/{token}`
- GET `/admin/security/trusted-devices`
- POST `/admin/device/{deviceId}/manage`
- GET `/admin/device/check-current`

### 4. **JavaScript/Bootstrap Issues**

#### Error: "bootstrap is not defined"
**Check if Bootstrap is loaded in layout:**
```html
<!-- Should be in your layout file -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
```

#### Modal not working
**Fallback solution added to JavaScript:**
```javascript
// The code now includes fallbacks for when Bootstrap isn't available
if (typeof bootstrap !== 'undefined') {
    // Use Bootstrap modals
} else {
    // Use basic display show/hide
}
```

### 5. **Session Issues**

#### Error: "Please log in first"
**Check session configuration:**
```php
// In .env file
SESSION_DRIVER=database  # or redis, file
SESSION_LIFETIME=120
```

#### Device fingerprinting not working
**Check request data:**
```php
// Add to DeviceDetectionService for debugging
Log::info('Device fingerprint data', [
    'user_agent' => $request->userAgent(),
    'ip' => $request->ip(),
    'headers' => $request->headers->all()
]);
```

### 6. **Permission Issues**

#### Error: "Unauthorized"
**Check middleware:**
```php
// Ensure user is authenticated
Auth::guard('admin')->check()
```

#### Admin not found
**Check admin model relationships:**
```php
// In AdminTrustedDevice model
public function admin()
{
    return $this->belongsTo(Admin::class, 'admin_id', 'admin_id');
}
```

## Testing Checklist

### Before Production
- [ ] Database tables created
- [ ] Email delivery working
- [ ] All routes accessible
- [ ] Device fingerprinting generating unique hashes
- [ ] Verification emails being sent
- [ ] Verification links working
- [ ] Admin interface accessible
- [ ] Mobile responsiveness tested
- [ ] Cross-browser compatibility tested

### Functional Tests
```bash
# Test device detection flow
1. Login from Chrome -> Should work normally if device trusted
2. Login from Firefox -> Should trigger verification email
3. Click verification link -> Should show success page
4. Login from Firefox again -> Should work normally now
5. Access admin panel -> Trusted devices should show both browsers
```

## Debug Mode

### Enable Detailed Logging
```php
// Add to .env
LOG_LEVEL=debug

// Add to DeviceDetectionService for testing
Log::debug('Device fingerprint generated', [
    'fingerprint' => $fingerprint,
    'components' => $components,
    'admin_id' => $adminId
]);
```

### Database Debugging
```sql
-- Check device registrations
SELECT * FROM admin_trusted_devices ORDER BY created_at DESC LIMIT 10;

-- Check verification attempts
SELECT * FROM device_verification_logs ORDER BY created_at DESC LIMIT 10;

-- Check active tokens
SELECT * FROM device_verification_tokens WHERE expires_at > NOW();
```

### Test Email Templates
```bash
# Generate test email
php artisan tinker
$admin = App\Models\Admin::first();
$device = new App\Models\AdminTrustedDevice();
$token = new App\Models\DeviceVerificationToken();
$request = request();
$mail = new App\Mail\DeviceVerificationMail($admin, $device, $token, $request);
echo $mail->render();
```

## Performance Issues

### Slow Device Detection
```php
// Add database indexes if missing
CREATE INDEX idx_device_fingerprint ON admin_trusted_devices(device_fingerprint);
CREATE INDEX idx_admin_device ON admin_trusted_devices(admin_id, device_fingerprint);
```

### Email Queue Backup
```bash
# Check queue status
php artisan queue:work --once

# Clear failed jobs
php artisan queue:flush
```

## Security Checks

### Verify Token Security
```sql
-- Tokens should be random and unique
SELECT token, COUNT(*) FROM device_verification_tokens GROUP BY token HAVING COUNT(*) > 1;

-- Old tokens should be cleaned up
SELECT COUNT(*) FROM device_verification_tokens WHERE expires_at < NOW();
```

### Check Device Fingerprint Uniqueness
```sql
-- Same user shouldn't have duplicate fingerprints
SELECT admin_id, device_fingerprint, COUNT(*) 
FROM admin_trusted_devices 
GROUP BY admin_id, device_fingerprint 
HAVING COUNT(*) > 1;
```

## Emergency Procedures

### Disable Device Detection Temporarily
```php
// In config/device_detection.php
'enabled' => false,

// Or in .env
DEVICE_DETECTION_ENABLED=false
```

### Manual Device Trust
```sql
-- Manually trust a device for a user
INSERT INTO admin_trusted_devices (admin_id, device_fingerprint, is_trusted, verified_at, created_at, updated_at)
VALUES (1, 'temp_fingerprint', 1, NOW(), NOW(), NOW());
```

### Clean Reset
```sql
-- Remove all device data (DANGER: Will require re-verification for all users)
DELETE FROM admin_trusted_devices;
DELETE FROM device_verification_logs;
DELETE FROM device_verification_tokens;
```

## Support Contacts

### For Technical Issues
1. Check Laravel logs: `storage/logs/laravel.log`
2. Check web server logs
3. Check database connectivity
4. Verify email service status

### For User Issues
1. Provide verification link alternative
2. Manual device approval option
3. Temporary device detection bypass

---

*Keep this troubleshooting guide handy during initial deployment and testing phases.*
