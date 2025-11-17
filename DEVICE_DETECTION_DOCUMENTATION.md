# Device Detection System Documentation

## Overview
The Device Detection System enhances the security of your StatsBulletin application by monitoring and verifying login attempts from new devices. When a user logs in from an unrecognized device, the system sends an email verification link that must be approved before the device is trusted.

## Features
- 🔐 **Automatic Device Detection**: Identifies new devices based on browser fingerprinting
- 📧 **Email Verification**: Sends responsive email notifications for device verification
- ⏰ **Trusted Device Management**: Devices are trusted for 30 days (configurable)
- 🛡️ **Security Logging**: Comprehensive audit trail of device verification attempts
- 📱 **Mobile Responsive**: Works seamlessly on desktop and mobile devices
- 🔧 **Admin Management**: Admins can view and manage their trusted devices

## Installation & Setup

### 1. Database Setup
Execute the SQL file in MySQL Workbench:
```sql
-- Run this in MySQL Workbench
SOURCE /path/to/database_device_detection_tables.sql
```

### 2. Required Dependencies
All required files have been created. No additional composer packages needed.

### 3. Environment Variables
Add these optional configurations to your `.env` file:
```env
# Device Detection Settings
DEVICE_DETECTION_ENABLED=true
DEVICE_TRUST_DURATION=30
DEVICE_VERIFICATION_TOKEN_LIFETIME=60
MAX_TRUSTED_DEVICES_PER_USER=10

# Email Settings
DEVICE_VERIFICATION_EMAIL_ENABLED=true
DEVICE_VERIFICATION_FROM_NAME="StatsBulletin Security"

# Cleanup Settings
DEVICE_CLEANUP_INTERVAL=60
DEVICE_LOG_RETENTION_DAYS=90
DEVICE_AUTO_CLEANUP_TOKENS=true
```

## How It Works

### 1. Login Process
1. User enters credentials
2. System validates username/password
3. If 2FA is enabled → proceeds with 2FA
4. If 2FA is disabled → checks device trust
5. If device is trusted → login successful
6. If device is new → sends verification email

### 2. Device Verification
1. User receives email with device information
2. Email contains "This Was Me" and "This Wasn't Me" buttons
3. Clicking "This Was Me" trusts the device for 30 days
4. Clicking "This Wasn't Me" denies access and logs the incident

### 3. Device Fingerprinting
The system creates a unique fingerprint based on:
- User Agent string
- Browser type and version
- Operating system
- Accept-Language header
- Accept-Encoding header

## File Structure

```
app/
├── Console/Commands/
│   └── CleanupDeviceVerifications.php    # Cleanup command
├── Http/
│   ├── Controllers/
│   │   └── DeviceVerificationController.php  # Main controller
│   └── Middleware/
│       └── CleanupExpiredDeviceTokens.php    # Auto-cleanup middleware
├── Mail/
│   └── DeviceVerificationMail.php        # Email template class
├── Models/
│   ├── AdminTrustedDevice.php           # Trusted devices model
│   ├── DeviceVerificationLog.php        # Verification logs model
│   └── DeviceVerificationToken.php      # Verification tokens model
└── Services/
    └── DeviceDetectionService.php       # Core service logic

resources/views/
├── device/
│   ├── verification-success.blade.php   # Success page
│   └── verification-error.blade.php     # Error page
├── emails/
│   └── device-verification.blade.php    # Email template
└── admin/security/
    └── trusted-devices.blade.php        # Admin management page

config/
└── device_detection.php                 # Configuration file
```

## Usage

### For End Users
1. **Login**: Users login normally with email/password
2. **New Device Alert**: If logging in from a new device, they'll see a message to check their email
3. **Email Verification**: Click the verification link in the email
4. **Trusted Device**: Device is remembered for 30 days

### For Administrators
1. **View Trusted Devices**: Go to `/admin/security/trusted-devices`
2. **Manage Devices**: Rename or revoke trust for devices
3. **Check Current Device**: See information about the current device
4. **View Logs**: Access verification logs at `/admin/security/verification-logs`

## API Endpoints

### Device Verification
- `GET /device/verify/{token}?action=approve` - Approve device
- `GET /device/verify/{token}?action=deny` - Deny device

### Admin Management
- `GET /admin/security/trusted-devices` - View trusted devices
- `GET /admin/device/check-current` - Check current device status
- `POST /admin/device/{id}/manage` - Manage device (rename/revoke)

## Configuration Options

### Basic Settings
```php
// In config/device_detection.php
'enabled' => true,                          // Enable/disable system
'trust_duration_days' => 30,               // How long to trust devices
'verification_token_lifetime_minutes' => 60, // Token expiry time
'max_trusted_devices_per_user' => 10,      // Max devices per user
```

### Security Settings
```php
'security' => [
    'block_login_on_verification_failure' => false,
    'max_verification_attempts_per_hour' => 5,
    'require_admin_approval' => false,
],
```

## Maintenance

### Automatic Cleanup
The system includes automatic cleanup of:
- Expired verification tokens
- Old verification logs (90+ days)
- Expired trusted devices

### Manual Cleanup
Run the cleanup command manually:
```bash
php artisan device:cleanup
```

### Scheduled Cleanup
Add to your Laravel scheduler in `app/Console/Kernel.php`:
```php
protected function schedule(Schedule $schedule)
{
    $schedule->command('device:cleanup')->hourly();
}
```

## Security Considerations

### Best Practices
1. **Email Security**: Ensure your email system is secure and uses HTTPS
2. **Token Security**: Verification tokens are 64-character random strings
3. **Rate Limiting**: Implement rate limiting on verification endpoints
4. **HTTPS Only**: Always use HTTPS in production
5. **Log Monitoring**: Monitor verification logs for suspicious activity

### Privacy Notes
- Device fingerprints are hashed and cannot be reversed
- No personally identifiable information is stored in fingerprints
- IP addresses are logged for security purposes
- Users can revoke device trust at any time

## Troubleshooting

### Common Issues

**1. Verification emails not sending**
- Check email configuration in `.env`
- Verify mail queue is running
- Check Laravel logs for email errors

**2. Device always shows as new**
- Check if cookies are enabled
- Verify JavaScript is enabled
- Clear browser cache and try again

**3. Verification links not working**
- Check URL rewriting is working
- Verify token hasn't expired (60 minutes default)
- Check for special characters in email

### Debug Mode
Enable debug logging by setting:
```env
LOG_LEVEL=debug
```

## Customization

### Email Template
Modify `resources/views/emails/device-verification.blade.php` to customize:
- Styling and colors
- Company branding
- Text content
- Button styling

### Device Fingerprinting
Modify `DeviceDetectionService::generateDeviceFingerprint()` to:
- Add more fingerprinting components
- Adjust sensitivity
- Add custom device detection logic

### Verification Flow
Modify the verification controller to:
- Add custom validation logic
- Integrate with external services
- Add additional security checks

## Production Deployment

### Hostinger Specific
1. **Database**: Ensure MySQL tables are created
2. **Email**: Configure SMTP settings for reliable delivery
3. **Caching**: Enable Redis/Memcached for better performance
4. **Queue**: Set up queue workers for email processing
5. **SSL**: Ensure HTTPS is properly configured

### Performance Optimization
1. **Indexing**: Database indexes are included in the SQL
2. **Caching**: Device verification status is cached
3. **Queue**: Email sending is queued by default
4. **Cleanup**: Automatic cleanup prevents database bloat

## Integration with Existing Features

### 2FA Integration
- Device verification works alongside 2FA
- If 2FA is enabled, device verification happens after 2FA
- Can be configured to skip device verification for 2FA users

### Audit Logging
- All device verification events are logged
- Integrates with existing audit system
- Provides comprehensive security trail

## Support & Maintenance

### Regular Tasks
1. **Monitor Logs**: Check verification logs weekly
2. **Update Fingerprinting**: Review fingerprinting effectiveness monthly
3. **Clean Database**: Automatic cleanup keeps database clean
4. **Security Review**: Review security settings quarterly

### Updates
The system is designed to be easily updated:
- Configuration changes don't require code changes
- Database migrations can be added as needed
- Email templates can be updated without downtime

## Contact & Support
For issues related to this device detection system, check:
1. Laravel logs in `storage/logs/`
2. Database verification logs
3. Email delivery logs
4. Browser console for JavaScript errors

---
*This device detection system provides enterprise-grade security while maintaining user-friendly operation. It's designed specifically for your StatsBulletin application and Hostinger deployment environment.*
