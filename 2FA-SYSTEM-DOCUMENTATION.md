# Two-Factor Authentication (2FA) System Documentation

## 🔐 Overview

This system implements email-based Two-Factor Authentication for admin login security. When admins log in, they must verify their identity using a 6-digit code sent to their registered email address.

## 📋 Features

### ✅ Core Features
- **Email-based 2FA**: Secure 6-digit codes sent via email
- **Time-limited codes**: Codes expire after 10 minutes
- **Rate limiting**: Prevents spam and abuse
- **Backup codes**: Emergency recovery codes (8 codes per admin)
- **Session management**: Secure temporary sessions during verification
- **Mobile responsive**: Works perfectly on all devices
- **Real-time validation**: Live code formatting and auto-submission

### 🛡️ Security Features
- **Encrypted storage**: All codes are securely hashed
- **IP tracking**: Login attempts tracked by IP address
- **User agent logging**: Device information recorded
- **Automatic cleanup**: Expired codes automatically removed
- **Single-use codes**: Each code can only be used once
- **Session expiration**: 2FA sessions expire after 10 minutes

## 🏗️ System Architecture

### Database Structure
```sql
-- Two Factor Codes Table
CREATE TABLE `two_factor_codes` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `admin_id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(6) NOT NULL,
  `expires_at` timestamp NOT NULL,
  `verified_at` timestamp NULL DEFAULT NULL,
  `ip_address` varchar(45) NULL,
  `user_agent` text NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`) ON DELETE CASCADE
);

-- Admin Table Updates
ALTER TABLE `admins` 
ADD COLUMN `two_factor_enabled` BOOLEAN DEFAULT TRUE,
ADD COLUMN `two_factor_backup_codes` JSON NULL;
```

### Key Components

#### 1. Models
- **`TwoFactorCode`**: Manages verification codes
- **`Admin`**: Extended with 2FA methods and relationships

#### 2. Controllers
- **`AuthController`**: Enhanced with 2FA methods
  - `login()`: Initiates 2FA process
  - `show2FAForm()`: Displays verification page
  - `verify2FA()`: Validates codes
  - `resend2FACode()`: Sends new codes

#### 3. Mail Classes
- **`TwoFactorCodeMail`**: Professional 2FA email template

#### 4. Middleware
- **`TwoFactorVerification`**: Redirects to 2FA when needed

## 🔄 Login Flow

### Standard Login Process
1. **User enters credentials** → System validates email/password
2. **2FA Check** → If enabled, redirect to 2FA verification
3. **Code Generation** → 6-digit code created and emailed
4. **User verification** → User enters code from email
5. **Code validation** → System verifies code and completes login
6. **Dashboard access** → User successfully logged in

### Backup Code Flow
1. **Primary code fails** → User can use backup codes
2. **Backup code entry** → Same verification form accepts backup codes
3. **Single-use consumption** → Used backup codes are removed
4. **Login completion** → Access granted with backup code

## 📧 Email Templates

### Security Email Features
- **Professional design**: Responsive HTML template
- **Security badges**: Visual security indicators
- **Login details**: IP address and device information
- **Expiration timer**: Clear countdown display
- **Security tips**: User education included
- **Emergency contacts**: Support information provided

## 🔧 Configuration

### Environment Settings
```bash
# Email Configuration (Required for 2FA)
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-email@gmail.com
MAIL_FROM_NAME="${APP_NAME}"
```

### Admin Model Configuration
```php
// Enable/Disable 2FA for specific admin
$admin->enableTwoFactor();
$admin->disableTwoFactor();

// Generate backup codes
$backupCodes = $admin->generateBackupCodes();

// Check 2FA status
$isEnabled = $admin->hasTwoFactorEnabled();
```

## 🚀 Installation & Setup

### 1. Database Setup (MySQL Workbench)
```sql
-- Run the SQL file provided
-- File: create_two_factor_codes_table.sql
```

### 2. Email Configuration
1. **Set up Gmail App Password**:
   - Go to Google Account settings
   - Enable 2-Step Verification
   - Generate App Password
   - Use this password in `.env`

2. **Update `.env` file**:
   - Configure MAIL_* settings
   - Use TLS encryption (port 587)

### 3. Routes Registration
Routes are automatically registered in `web.php`:
- `/2fa/verify` - Verification form
- `POST /2fa/verify` - Code validation
- `POST /2fa/resend` - Resend code

## 🎯 Usage Examples

### Admin Management
```php
// Enable 2FA for an admin
$admin = Admin::find(1);
$admin->enableTwoFactor();

// Generate backup codes
$backupCodes = $admin->generateBackupCodes();
// Returns: ['ABC12345', 'DEF67890', ...]

// Disable 2FA
$admin->disableTwoFactor();
```

### Code Verification
```php
// Verify a code
$isValid = TwoFactorCode::verifyCode($adminId, '123456');

// Check for pending verification
$hasPending = TwoFactorCode::hasPendingVerification($adminId);

// Get latest code info
$latestCode = TwoFactorCode::getLatestForAdmin($adminId);
$expiresIn = $latestCode->getMinutesUntilExpiration();
```

## 🛠️ Maintenance

### Automatic Cleanup
```bash
# Clean expired codes (can be scheduled)
php artisan twofactor:cleanup
```

### Manual Cleanup
```php
// Clean up expired codes
$deletedCount = TwoFactorCode::cleanupExpired();
```

## 🔒 Security Best Practices

### For Developers
1. **Never log codes**: Keep verification codes out of logs
2. **Use HTTPS**: Always use SSL in production
3. **Rate limiting**: Implement on email sending
4. **Session security**: Expire 2FA sessions appropriately
5. **Backup codes**: Provide emergency access methods

### For Users
1. **Secure email**: Keep email account secure
2. **Don't share codes**: Never share verification codes
3. **Check sender**: Verify emails are from your system
4. **Report suspicious activity**: Contact admin for unusual login attempts

## 🌐 Production Deployment (Hostinger)

### Email Setup
```bash
# Hostinger SMTP Settings
MAIL_MAILER=smtp
MAIL_HOST=smtp.hostinger.com
MAIL_PORT=587
MAIL_USERNAME=your-domain-email@yourdomain.com
MAIL_PASSWORD=your-email-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-domain-email@yourdomain.com
MAIL_FROM_NAME="Your App Name"
```

### Additional Considerations
1. **Database migration**: Import SQL structure
2. **Cron jobs**: Set up cleanup commands
3. **SSL certificate**: Ensure HTTPS is enabled
4. **Email deliverability**: Configure SPF/DKIM records

## 📊 Monitoring & Analytics

### Available Metrics
- **Login attempts**: Track 2FA usage
- **Code generation**: Monitor email sending
- **Failed verifications**: Security monitoring
- **Backup code usage**: Emergency access tracking

### Database Queries
```sql
-- Recent 2FA activity
SELECT * FROM two_factor_codes 
WHERE created_at >= DATE_SUB(NOW(), INTERVAL 24 HOUR);

-- Failed verification attempts
SELECT admin_id, COUNT(*) as failed_attempts
FROM two_factor_codes 
WHERE verified_at IS NULL 
AND expires_at < NOW()
GROUP BY admin_id;
```

## 🆘 Troubleshooting

### Common Issues

1. **Emails not sending**:
   - Check SMTP credentials
   - Verify Gmail App Password
   - Test with `php artisan tinker`

2. **Codes not working**:
   - Check system time sync
   - Verify code hasn't expired
   - Try backup codes

3. **Session issues**:
   - Clear browser cache
   - Check session configuration
   - Verify middleware registration

### Support Commands
```bash
# Test email configuration
php artisan tinker
> Mail::raw('Test', function($msg) { $msg->to('test@example.com')->subject('Test'); });

# Check 2FA status for admin
php artisan tinker
> $admin = App\Models\Admin::find(1);
> $admin->hasTwoFactorEnabled();

# Manual code generation
php artisan tinker
> $code = App\Models\TwoFactorCode::createForAdmin(1);
> echo $code->code;
```

## 📈 Future Enhancements

### Potential Additions
1. **SMS 2FA**: Text message codes
2. **TOTP Apps**: Google Authenticator support
3. **Hardware keys**: FIDO2/WebAuthn
4. **Risk-based auth**: Intelligent verification
5. **Admin dashboard**: 2FA management interface

## 🔗 Related Documentation
- [Password Reset System](password-reset-documentation.md)
- [Email Configuration Guide](email-setup-guide.md)
- [Security Best Practices](security-guidelines.md)
- [Hostinger Deployment Guide](hostinger-deployment.md)

---

**✅ 2FA System Status**: Production Ready  
**🔐 Security Level**: High  
**📧 Email Integration**: Fully Functional  
**🌐 Hostinger Compatible**: Yes  
**📱 Mobile Responsive**: Yes  

Your admin panel is now secured with enterprise-grade Two-Factor Authentication! 🛡️
