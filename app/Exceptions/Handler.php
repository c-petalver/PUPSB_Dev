<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * A list of exception types with their corresponding custom log levels.
     *
     * @var array<class-string<\Throwable>, \Psr\Log\LogLevel::*>
     */
    protected $levels = [
        //
    ];

    /**
     * A list of the exception types that are not reported.
     *
     * @var array<int, class-string<\Throwable>>
     */
    protected $dontReport = [
        //
    ];

    /**
     * A list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     */
    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            // Enhanced logging for better error tracking
            Log::error('Application Exception: ' . $e->getMessage(), [
                'exception' => get_class($e),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
                'url' => request()->fullUrl(),
                'user_id' => optional(Auth::guard('admin')->user())->admin_id ?? optional(Auth::user())->id ?? 'guest',
                'user_agent' => request()->userAgent(),
                'ip' => request()->ip(),
            ]);
        });
    }

    /**
     * Render an exception into an HTTP response.
     */
    public function render($request, Throwable $e)
    {
        // Handle AJAX requests with JSON response
        if ($request->expectsJson() || $request->ajax()) {
            return $this->handleAjaxException($request, $e);
        }

        // Handle web requests
        return $this->handleWebException($request, $e);
    }

    /**
     * Handle AJAX exceptions with JSON responses
     */
    private function handleAjaxException(Request $request, Throwable $e)
    {
        $status = 500;
        $message = 'An error occurred while processing your request.';

        if ($e instanceof ValidationException) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);
        }

        if ($e instanceof HttpException) {
            $status = $e->getStatusCode();
            $message = $e->getMessage() ?: 'An error occurred.';
        }

        // In production, don't expose detailed error messages
        if (config('app.debug')) {
            $message = $e->getMessage();
        }

        return response()->json([
            'success' => false,
            'message' => $message,
            'error_type' => get_class($e),
        ], $status);
    }

    /**
     * Handle web exceptions with user-friendly error pages
     */
    private function handleWebException(Request $request, Throwable $e)
    {
        // Handle validation exceptions
        if ($e instanceof ValidationException) {
            return redirect()->back()
                ->withErrors($e->errors())
                ->withInput();
        }

        // Handle HTTP exceptions
        if ($e instanceof HttpException) {
            $status = $e->getStatusCode();
            
            // Return custom error pages for common HTTP errors
            if (view()->exists("errors.{$status}")) {
                return response()->view("errors.{$status}", [
                    'exception' => $e,
                    'message' => $e->getMessage()
                ], $status);
            }
        }

        // For other exceptions in production, show generic error page
        if (!config('app.debug')) {
            return redirect()->back()->with('error', 
                'An unexpected error occurred. Please try again or contact support if the problem persists.'
            );
        }

        // In debug mode, use Laravel's default behavior
        return parent::render($request, $e);
    }

    /**
     * Convert an authentication exception into a response.
     */
    protected function unauthenticated($request, \Illuminate\Auth\AuthenticationException $exception)
    {
        if ($request->expectsJson()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated.',
            ], 401);
        }

        // Determine which guard was being used
        $guard = $exception->guards()[0] ?? null;
        
        if ($guard === 'admin') {
            return redirect()->guest(route('admin.login'));
        }

        return redirect()->guest(route('login'));
    }
}
