<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\CentralizedAuditLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

class AuditLogMiddleware
{
    /**
     * Handle an incoming request and log significant activities
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        // Only log if user is authenticated
        if (Auth::guard('admin')->check()) {
            $this->logActivity($request);
        }

        return $response;
    }

    /**
     * Log specific activities based on route patterns
     */
    private function logActivity(Request $request)
    {
        $route = Route::currentRouteName();
        $path = $request->path();
        $method = $request->method();

        // Log file/document views
        if ($this->isViewActivity($route, $path, $method)) {
            $this->logViewActivity($request, $route, $path);
        }

        // Log downloads
        if ($this->isDownloadActivity($route, $path, $method)) {
            $this->logDownloadActivity($request, $route, $path);
        }

        // Log exports
        if ($this->isExportActivity($route, $path, $method)) {
            $this->logExportActivity($request, $route, $path);
        }
    }

    /**
     * Check if this is a view activity
     */
    private function isViewActivity($route, $path, $method)
    {
        $viewRoutes = [
            'statistics.show',
            'statistics.maintenance',
            'admin.dashboard',
            'users.index',
            'audit.logs'
        ];

        $viewPaths = [
            'admin',
            'statistics',
            'users',
            'audit',
            'reports'
        ];

        return $method === 'GET' && (
            in_array($route, $viewRoutes) ||
            $this->pathContains($path, $viewPaths)
        );
    }

    /**
     * Check if this is a download activity
     */
    private function isDownloadActivity($route, $path, $method)
    {
        return str_contains($path, 'download') || 
               str_contains($path, 'export') ||
               str_contains($route, 'download') ||
               str_contains($route, 'export');
    }

    /**
     * Check if this is an export activity
     */
    private function isExportActivity($route, $path, $method)
    {
        return str_contains($path, 'excel') ||
               str_contains($path, 'pdf') ||
               str_contains($route, 'excel') ||
               str_contains($route, 'pdf');
    }

    /**
     * Log view activity
     */
    private function logViewActivity($request, $route, $path)
    {
        $documentType = $this->extractDocumentType($path);
        $documentId = $this->extractDocumentId($request);
        $documentName = $this->extractDocumentName($request, $path);

        CentralizedAuditLog::logView($documentType, $documentId, $documentName);
    }

    /**
     * Log download activity
     */
    private function logDownloadActivity($request, $route, $path)
    {
        $fileType = $this->extractFileType($path);
        $fileName = $this->extractFileName($request, $path);

        CentralizedAuditLog::logDownload($fileType, $fileName);
    }

    /**
     * Log export activity
     */
    private function logExportActivity($request, $route, $path)
    {
        $exportType = $this->extractExportType($path);
        $fileName = $this->extractFileName($request, $path);

        CentralizedAuditLog::create([
            'table_name' => $exportType,
            'operation_type' => 'EXPORT',
            'changed_by' => Auth::guard('admin')->id(),
            'user_name' => $this->getUserName(),
            'change_date' => now(),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'campus_id' => $this->getCampusId(),
            'campus_name' => $this->getCampusName(),
            'action_description' => "Exported {$exportType}: {$fileName}"
        ]);
    }

    /**
     * Helper methods
     */
    private function pathContains($path, $segments)
    {
        foreach ($segments as $segment) {
            if (str_contains($path, $segment)) {
                return true;
            }
        }
        return false;
    }

    private function extractDocumentType($path)
    {
        if (str_contains($path, 'statistics')) return 'statistics';
        if (str_contains($path, 'users')) return 'users';
        if (str_contains($path, 'audit')) return 'audit_logs';
        if (str_contains($path, 'admin')) return 'dashboard';
        return 'document';
    }

    private function extractDocumentId($request)
    {
        // Try to extract ID from route parameters
        $route = $request->route();
        if ($route) {
            $parameters = $route->parameters();
            if (isset($parameters['id'])) return $parameters['id'];
            if (isset($parameters['upload_id'])) return $parameters['upload_id'];
            if (isset($parameters['admin_id'])) return $parameters['admin_id'];
        }
        return null;
    }

    private function extractDocumentName($request, $path)
    {
        $segments = explode('/', trim($path, '/'));
        $lastSegment = end($segments);
        
        // If it's a number, it's probably an ID, return the parent segment
        if (is_numeric($lastSegment) && count($segments) > 1) {
            return $segments[count($segments) - 2];
        }
        
        return $lastSegment ?: 'Unknown Document';
    }

    private function extractFileType($path)
    {
        if (str_contains($path, 'excel') || str_contains($path, 'xlsx')) return 'Excel';
        if (str_contains($path, 'pdf')) return 'PDF';
        if (str_contains($path, 'statistics')) return 'Statistics Report';
        return 'File';
    }

    private function extractExportType($path)
    {
        if (str_contains($path, 'statistics')) return 'statistics';
        if (str_contains($path, 'users')) return 'users';
        if (str_contains($path, 'audit')) return 'audit_logs';
        return 'data';
    }

    private function extractFileName($request, $path)
    {
        // Try to get filename from query parameters or headers
        $filename = $request->query('filename') ?? $request->header('filename');
        
        if (!$filename) {
            // Generate filename based on path
            $segments = explode('/', trim($path, '/'));
            $filename = implode('_', array_slice($segments, -2)) . '_export';
        }
        
        return $filename;
    }

    private function getUserName()
    {
        $admin = Auth::guard('admin')->user();
        return $admin ? trim($admin->first_name . ' ' . $admin->last_name) : 'Unknown';
    }

    private function getCampusId()
    {
        $admin = Auth::guard('admin')->user();
        return $admin ? $admin->campus_id : null;
    }

    private function getCampusName()
    {
        $admin = Auth::guard('admin')->user();
        return $admin && $admin->campus ? $admin->campus->campus_name : null;
    }
}
