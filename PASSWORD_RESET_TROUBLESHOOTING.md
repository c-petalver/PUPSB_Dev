# 🔧 Password Reset Troubleshooting Guide

## Common Issues and Solutions

### 1. **Email Not Sending**

#### Check Mail Configuration
```bash
# Verify mail settings in .env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-email@gmail.com
MAIL_FROM_NAME="StatsBulletin"
```

#### Test Mail Configuration
```bash
php artisan tinker
Mail::raw('Test email', function($msg) { $msg->to('test@example.com')->subject('Test'); });
```

#### Solutions:
- Verify Gmail app password (not regular password)
- Check firewall/antivirus blocking ports
- Ensure 2FA is enabled and app password generated
- Try different SMTP settings (port 465 with ssl)

### 2. **Rate Limiting Issues**

#### Symptoms:
- "Too many attempts" message appearing too quickly
- Users blocked unnecessarily

#### Solutions:
```php
// Adjust rate limiting in PasswordResetThrottle.php
$maxAttempts = 5; // Increase from 3
$decayMinutes = 30; // Reduce from 60
```

#### Clear Rate Limits:
```bash
php artisan cache:clear
```

### 3. **Token Validation Errors**

#### Symptoms:
- "Invalid token" errors
- Expired token messages

#### Check Token Storage:
```sql
SELECT * FROM password_resets WHERE email = 'user@example.com';
```

#### Solutions:
- Verify token hashing consistency
- Check timezone settings
- Ensure proper token cleanup

### 4. **Form Validation Issues**

#### Password Requirements Not Working:
- Check JavaScript console for errors
- Verify Bootstrap CSS/JS loading
- Test password regex pattern

#### Email Validation Failing:
- Check email format regex
- Verify database email exists

### 5. **Routes Not Working**

#### Check Route Registration:
```bash
php artisan route:list | grep password
```

#### Clear Route Cache:
```bash
php artisan route:clear
php artisan config:clear
```

### 6. **Middleware Issues**

#### Verify Middleware Registration:
Check `app/Http/Kernel.php` for:
```php
'password.reset.throttle' => \App\Http\Middleware\PasswordResetThrottle::class,
```

#### Test Without Middleware:
Temporarily remove middleware from route to test functionality.

### 7. **Database Issues**

#### Verify Table Structure:
```sql
DESCRIBE password_resets;
```

#### Expected Structure:
```sql
CREATE TABLE `password_resets` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  KEY `email` (`email`)
);
```

### 8. **Frontend JavaScript Errors**

#### Check Browser Console:
- Look for JavaScript errors
- Verify jQuery/Bootstrap loading
- Check for conflicting scripts

#### Common Fixes:
- Ensure FontAwesome icons loading
- Verify Bootstrap version compatibility
- Check for missing dependencies

### 9. **Session/CSRF Issues**

#### Symptoms:
- 419 errors on form submission
- Token mismatch errors

#### Solutions:
```php
// Check session configuration
SESSION_DRIVER=file
SESSION_LIFETIME=120
```

#### Clear Sessions:
```bash
php artisan session:table
php artisan migrate
```

### 10. **Performance Issues**

#### Slow Email Sending:
- Enable queue processing
- Use database queue driver
- Implement email job queuing

#### Database Cleanup:
```bash
# Regular cleanup of expired tokens
php artisan auth:cleanup-password-resets
```

## Debug Commands

### Check Application Status:
```bash
php artisan about
php artisan config:show mail
php artisan route:list
```

### View Logs:
```bash
tail -f storage/logs/laravel.log
```

### Test Database Connection:
```bash
php artisan migrate:status
```

### Clear All Caches:
```bash
php artisan optimize:clear
```

## Environment-Specific Issues

### Development Environment:
- Use `MAIL_MAILER=log` to log emails instead of sending
- Check `storage/logs/laravel.log` for email content

### Production Environment:
- Verify SSL certificates
- Check server firewall settings
- Monitor email delivery rates
- Set up proper logging

## Security Checklist

✅ Rate limiting enabled  
✅ CSRF protection active  
✅ Input validation working  
✅ Token expiration configured  
✅ Audit logging enabled  
✅ Email verification active  

## Performance Monitoring

### Key Metrics to Monitor:
- Password reset success rate
- Email delivery rate
- Rate limiting effectiveness
- Token cleanup efficiency
- User completion rate

### Recommended Monitoring:
```php
// Add to AuthController for monitoring
Log::info('Password reset requested', [
    'email' => $request->email,
    'ip' => $request->ip(),
    'user_agent' => $request->userAgent()
]);
```

## Emergency Procedures

### If System Completely Broken:
1. Disable password reset routes temporarily
2. Check error logs for specific issues
3. Test with minimal configuration
4. Restore from backup if necessary

### If Emails Not Sending:
1. Switch to log driver temporarily
2. Test with different SMTP provider
3. Check DNS/firewall settings
4. Verify email provider status

### If Database Issues:
1. Check connection settings
2. Verify table structure
3. Test with fresh migration
4. Check disk space and permissions

---

**Remember**: Always test changes in development environment first! 🛡️
