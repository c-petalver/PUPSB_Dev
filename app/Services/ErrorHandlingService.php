<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class ErrorHandlingService
{
    /**
     * Handle and format exceptions for user display
     */
    public static function handleException(\Throwable $e, Request $request = null, string $context = 'general')
    {
        // Log the detailed error
        self::logError($e, $request, $context);
        
        // Return user-friendly message
        return self::getUserFriendlyMessage($e, $context);
    }
    
    /**
     * Log detailed error information
     */
    public static function logError(\Throwable $e, Request $request = null, string $context = 'general')
    {
        $request = $request ?? request();
        
        $logData = [
            'context' => $context,
            'exception' => get_class($e),
            'message' => $e->getMessage(),
            'file' => $e->getFile(),
            'line' => $e->getLine(),
            'trace' => $e->getTraceAsString(),
        ];
        
        if ($request) {
            $logData = array_merge($logData, [
                'url' => $request->fullUrl(),
                'method' => $request->method(),
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'user_id' => optional(Auth::guard('admin')->user())->admin_id ?? 
                            optional(Auth::user())->id ?? 'guest',
                'request_data' => $request->except(['password', 'password_confirmation', '_token']),
            ]);
        }
        
        Log::error("Application Error [{$context}]", $logData);
    }
    
    /**
     * Get user-friendly error message based on exception type and context
     */
    public static function getUserFriendlyMessage(\Throwable $e, string $context = 'general'): string
    {
        // Don't expose internal details in production
        if (!config('app.debug')) {
            return self::getContextualErrorMessage($context);
        }
        
        // In debug mode, provide more specific information
        $message = $e->getMessage();
        
        // Clean up common technical messages
        $userFriendlyMessages = [
            'SQLSTATE' => 'Database error occurred',
            'Connection refused' => 'Unable to connect to the database',
            'Class not found' => 'System configuration error',
            'Method not found' => 'System functionality error',
            'Permission denied' => 'File access permission error',
            'Memory exhausted' => 'System resource limitation reached',
            'Maximum execution time' => 'Operation took too long to complete',
        ];
        
        foreach ($userFriendlyMessages as $technical => $friendly) {
            if (stripos($message, $technical) !== false) {
                return $friendly . '. Please try again or contact support.';
            }
        }
        
        return $message;
    }
    
    /**
     * Get contextual error messages
     */
    private static function getContextualErrorMessage(string $context): string
    {
        $contextMessages = [
            'upload' => 'An error occurred while uploading your file. Please check the file format and try again.',
            'database' => 'A database error occurred. Please try again later.',
            'validation' => 'The submitted data is invalid. Please check your input and try again.',
            'authentication' => 'Authentication failed. Please log in again.',
            'authorization' => 'You do not have permission to perform this action.',
            'email' => 'An error occurred while sending email. Please try again later.',
            'export' => 'An error occurred while generating the export. Please try again.',
            'import' => 'An error occurred while importing data. Please check the file format.',
            'chart' => 'An error occurred while generating the chart. Please try again.',
            'general' => 'An unexpected error occurred. Please try again later.',
        ];
        
        return $contextMessages[$context] ?? $contextMessages['general'];
    }
    
    /**
     * Format validation errors for user display
     */
    public static function formatValidationErrors(array $errors): string
    {
        $formatted = [];
        foreach ($errors as $field => $messages) {
            $fieldName = ucfirst(str_replace('_', ' ', $field));
            foreach ($messages as $message) {
                $formatted[] = "{$fieldName}: {$message}";
            }
        }
        
        return implode('<br>', $formatted);
    }
    
    /**
     * Create standardized error response for AJAX requests
     */
    public static function createAjaxErrorResponse(\Throwable $e, string $context = 'general', int $statusCode = 500): array
    {
        self::logError($e, null, $context);
        
        return [
            'success' => false,
            'message' => self::getUserFriendlyMessage($e, $context),
            'error_type' => get_class($e),
            'context' => $context,
            'timestamp' => now()->toISOString(),
        ];
    }
    
    /**
     * Create standardized error response for web requests
     */
    public static function createWebErrorResponse(\Throwable $e, string $context = 'general'): array
    {
        self::logError($e, null, $context);
        
        return [
            'error' => self::getUserFriendlyMessage($e, $context),
            'error_context' => $context,
            'timestamp' => now()->toISOString(),
        ];
    }
}
