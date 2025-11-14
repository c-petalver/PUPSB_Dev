<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Services\EmailVerificationService;

class EmailVerificationUnitTest extends TestCase
{
    protected $emailVerificationService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->emailVerificationService = new EmailVerificationService();
    }

    public function test_validates_proper_email_format()
    {
        $result = $this->emailVerificationService->verifyEmail('test@gmail.com');
        
        // In testing environment, SMTP verification is disabled
        // so this should pass basic validation for a real domain
        $this->assertTrue($result['valid']);
    }

    public function test_rejects_invalid_email_format()
    {
        $result = $this->emailVerificationService->verifyEmail('invalid-email');
        
        $this->assertFalse($result['valid']);
        $this->assertStringContainsString('Invalid email format', $result['message']);
    }

    public function test_rejects_disposable_email_addresses()
    {
        // Test with a known disposable email domain
        $result = $this->emailVerificationService->verifyEmail('test@10minutemail.com');
        
        $this->assertFalse($result['valid']);
        $this->assertStringContainsString('Disposable email addresses are not allowed', $result['message']);
    }

    public function test_email_verification_can_be_disabled_via_config()
    {
        // Temporarily disable email verification
        config(['email_verification.enabled' => false]);
        
        $result = $this->emailVerificationService->verifyEmail('test@nonexistentdomain12345.com');
        
        $this->assertTrue($result['valid']);
        $this->assertStringContainsString('Email verification is disabled', $result['message']);
    }
}
