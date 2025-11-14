<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SecurityManagementController;

// Enhanced Security Management Routes for Admin Panel
Route::middleware(['auth:admin'])->prefix('admin/security')->name('admin.security.')->group(function () {
    
    // Security Dashboard
    Route::get('/', [SecurityManagementController::class, 'dashboard'])->name('dashboard');
    
    // Trusted Devices Management
    Route::get('/trusted-devices', [SecurityManagementController::class, 'trustedDevices'])->name('trusted-devices');
    Route::delete('/trusted-devices/{deviceId}', [SecurityManagementController::class, 'revokeDevice'])->name('revoke-device');
    Route::post('/trusted-devices/bulk-action', [SecurityManagementController::class, 'bulkDeviceAction'])->name('bulk-device-action');
    Route::get('/trusted-devices/{deviceId}/analytics', [SecurityManagementController::class, 'deviceAnalytics'])->name('device-analytics');
    
    // Risk Assessments
    Route::get('/risk-assessments', [SecurityManagementController::class, 'riskAssessments'])->name('risk-assessments');
    
    // Security Events
    Route::get('/events', [SecurityManagementController::class, 'securityEvents'])->name('events');
    Route::post('/events/{eventId}/investigate', [SecurityManagementController::class, 'investigateEvent'])->name('investigate-event');
    Route::post('/events/{eventId}/false-positive', [SecurityManagementController::class, 'markFalsePositive'])->name('mark-false-positive');
    
    // Backup Authentication Methods
    Route::get('/backup-methods', [SecurityManagementController::class, 'backupMethods'])->name('backup-methods');
    Route::post('/backup-methods/generate-codes', [SecurityManagementController::class, 'generateBackupCodes'])->name('generate-backup-codes');
    Route::post('/backup-methods/trusted-contact', [SecurityManagementController::class, 'setupTrustedContact'])->name('setup-trusted-contact');
    Route::post('/backup-methods/security-questions', [SecurityManagementController::class, 'setupSecurityQuestions'])->name('setup-security-questions');
    
    // Security Preferences
    Route::post('/preferences', [SecurityManagementController::class, 'updatePreferences'])->name('update-preferences');
    
    // Security Utilities
    Route::post('/re-authenticate', [SecurityManagementController::class, 'reAuthenticate'])->name('re-authenticate');
    Route::post('/test-alert', [SecurityManagementController::class, 'testAlert'])->name('test-alert');
    Route::get('/export-report', [SecurityManagementController::class, 'exportSecurityReport'])->name('export-report');
    
});

// Add these routes to your main web.php file or include this file in your RouteServiceProvider
