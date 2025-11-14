<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CentralizedAuditLog;
use App\Models\Campus;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\AuditLogsExport;

class AuditLogController extends Controller
{
    private function applyFilters($query, Request $request)
    {
        // Apply sorting - support column-based sorting
        $sortColumn = $request->input('sort_column', 'created_at');
        $sortDirection = $request->input('sort_direction', 'desc');
        
        // Map frontend column names to database column names
        $columnMap = [
            'created_at' => 'change_date',
            'user' => 'user_name',
            'action' => 'operation_type',
            'message' => 'description',
            'campus' => 'campus_name',
            'campus_name' => 'campus_name'  // Also support direct campus_name
        ];
        
        $dbColumn = $columnMap[$sortColumn] ?? 'change_date';
        $direction = in_array($sortDirection, ['asc', 'desc']) ? $sortDirection : 'desc';
        
        $query->orderBy($dbColumn, $direction);
        
        // Fallback to old 'sort' parameter for backward compatibility
        if (!$request->has('sort_column') && $request->has('sort')) {
            $sortOrder = $request->input('sort', 'desc');
            if ($sortOrder === 'asc') {
                $query->orderBy('change_date', 'asc');
            } else {
                $query->orderBy('change_date', 'desc');
            }
        }

        // Apply user filter - support multiple users
        if ($request->has('user') && $request->user) {
            $users = is_array($request->user) ? $request->user : [$request->user];
            $users = array_filter($users); // Remove empty values
            if (!empty($users)) {
                $query->where(function($q) use ($users) {
                    foreach ($users as $user) {
                        $q->orWhere('user_name', 'like', '%' . $user . '%');
                    }
                });
            }
        }

        // Apply action filter - support multiple actions
        if ($request->has('action') && $request->action) {
            $actions = is_array($request->action) ? $request->action : [$request->action];
            $actions = array_filter($actions); // Remove empty values
            if (!empty($actions)) {
                $query->whereIn('operation_type', $actions);
            }
        }

        // Apply campus filter - support multiple campuses
        if ($request->has('campus') && $request->campus) {
            $campuses = is_array($request->campus) ? $request->campus : [$request->campus];
            $campuses = array_filter($campuses); // Remove empty values
            if (!empty($campuses)) {
                $query->where(function($q) use ($campuses) {
                    foreach ($campuses as $campus) {
                        $q->orWhere('campus_name', 'like', '%' . $campus . '%');
                    }
                });
            }
        }

        // Date range logic
        $dateRange = $request->input('date_range');
        $today = date('Y-m-d');
        if ($dateRange && $dateRange !== 'all') {
            if ($dateRange === 'today') {
                $query->whereDate('change_date', '=', $today);
            } elseif ($dateRange === '7days') {
                $query->whereDate('change_date', '>=', date('Y-m-d', strtotime('-6 days')))
                      ->whereDate('change_date', '<=', $today);
            } elseif ($dateRange === 'month') {
                $query->whereDate('change_date', '>=', date('Y-m-d', strtotime('-1 month')))
                      ->whereDate('change_date', '<=', $today);
            } elseif ($dateRange === 'custom') {
                if ($request->has('date_from') && $request->date_from) {
                    $query->whereDate('change_date', '>=', $request->date_from);
                }
                if ($request->has('date_to') && $request->date_to) {
                    $query->whereDate('change_date', '<=', $request->date_to);
                }
            }
        }

        return $query;
    }

    public function index(Request $request)
    {
        $query = CentralizedAuditLog::with(['admin', 'campus']);
        $query = $this->applyFilters($query, $request);

        $logs = $query->paginate(10);

        // Get all unique filter options from the full dataset
        $allUsers = CentralizedAuditLog::distinct()->pluck('user_name')->filter()->values();
        $allActions = CentralizedAuditLog::distinct()->pluck('operation_type')->filter()->values();
        
        // Get all campuses from the Campus model, not just from audit logs
        $allCampuses = Campus::orderBy('campus_name')->pluck('campus_name')->filter()->values();

        // Handle AJAX requests
        if ($request->ajax()) {
            $html = '';
            if ($logs->count() > 0) {
                foreach ($logs as $log) {
                    $html .= $this->renderLogRow($log);
                }
            } else {
                $html = '<tr><td colspan="5" class="text-center text-muted">No audit logs found.</td></tr>';
            }

            try {
                $pagination = $logs->appends($request->query())->links('pagination.custom')->toHtml();
            } catch (\Exception $e) {
                $pagination = '';
            }

            return response()->json([
                'success' => true,
                'html' => $html,
                'pagination' => $pagination
            ]);
        }

        return view('audit.logs', compact('logs', 'allUsers', 'allActions', 'allCampuses'));
    }

    private function renderLogRow($log)
    {
        $isDeletedAdmin = is_null($log->changed_by) && !empty($log->user_name);
        
        // Determine badge color
        $color = 'primary';
        if (in_array($log->operation_type, ['UPDATE'])) {
            $color = 'warning';
        } elseif (in_array($log->operation_type, ['DELETE'])) {
            $color = 'danger';
        } elseif (in_array($log->operation_type, ['LOGIN'])) {
            $color = 'success';
        } elseif (in_array($log->operation_type, ['LOGOUT'])) {
            $color = 'secondary';
        } elseif (in_array($log->operation_type, ['VIEW'])) {
            $color = 'info';
        }

        $displayUser = '';
        if ($log->admin) {
            $displayUser = trim(($log->admin->first_name ?? '') . ' ' . ($log->admin->last_name ?? ''));
        } elseif ($isDeletedAdmin) {
            $displayUser = 'Deleted Admin (' . ($log->user_name ?? 'Unknown') . ')';
        } elseif (!empty($log->user_name)) {
            $displayUser = $log->user_name;
        } else {
            $displayUser = 'Unknown User';
        }

        // Generate action description
        $actionDescription = '';
        if ($log->action_description) {
            $actionDescription = $log->action_description;
        } elseif (in_array($log->operation_type, ['LOGIN', 'User_login'])) {
            $actionDescription = $displayUser . ' logged in';
        } elseif (in_array($log->operation_type, ['LOGOUT', 'User_logout'])) {
            $actionDescription = $displayUser . ' logged out';
        } elseif ($log->operation_type === 'VIEW') {
            $actionDescription = 'Viewed document: ' . ($log->action_description ? str_replace('Viewed document: ', '', $log->action_description) : 'Unknown Document');
        } elseif (in_array($log->operation_type, ['CREATE', 'INSERT'])) {
            if ($log->table_name && str_contains(strtolower($log->table_name), 'gender')) {
                $actionDescription = $displayUser . ' created gender: ' . ($this->extractEntityName($log->new_values) ?? 'Unknown');
            } else {
                $actionDescription = $displayUser . ' created ' . str_replace('_', ' ', $log->table_name ?? 'item');
            }
        } elseif ($log->operation_type === 'DELETE') {
            if ($log->table_name && str_contains(strtolower($log->table_name), 'gender')) {
                $actionDescription = $displayUser . ' deleted gender: ' . ($this->extractEntityName($log->old_values) ?? 'Unknown');
            } else {
                $actionDescription = $displayUser . ' deleted ' . str_replace('_', ' ', $log->table_name ?? 'item');
            }
        } else {
            $actionDescription = ($log->operation_type ?? 'Unknown') . ' operation on ' . str_replace('_', ' ', $log->table_name ?? 'unknown table');
        }

        $dateFormatted = '';
        if ($log->change_date) {
            $dateFormatted = is_string($log->change_date) ? $log->change_date : $log->change_date->format('M d, Y H:i:s');
        }

        return '<tr>
            <td>
                <strong>' . htmlspecialchars($displayUser ?: 'Unknown User') . '</strong>' .
                (($log->admin && $log->admin->email) ? '<br><small class="text-muted">' . htmlspecialchars($log->admin->email) . '</small>' : '') . '
            </td>
            <td>
                <span class="badge bg-' . $color . '">' . htmlspecialchars($log->operation_type ?? 'Unknown') . '</span>
            </td>
            <td class="text-start">
                <strong>' . htmlspecialchars($actionDescription ?: 'No description available') . '</strong>' .
                ($log->ip_address ? '<br><small class="text-muted">IP: ' . htmlspecialchars($log->ip_address) . '</small>' : '') . '
            </td>
            <td>
                <small>' . htmlspecialchars($dateFormatted ?: 'Unknown date') . '</small>
            </td>
            <td>' .
                ($log->campus_name ? '<span class="badge bg-secondary">' . htmlspecialchars($log->campus_name) . '</span>' : '<span class="text-muted">-</span>') . '
            </td>
        </tr>';
    }

    private function extractEntityName($jsonValues)
    {
        if (!$jsonValues) return null;
        $data = json_decode($jsonValues, true);
        if (!is_array($data)) return null;
        
        // Try to find a name-like field
        foreach (['name', 'Name', 'title', 'Title', 'filename', 'Filename'] as $field) {
            if (isset($data[$field])) return $data[$field];
        }
        
        return null;
    }

    public function downloadExcel(Request $request)
    {
        // Log the download action
        CentralizedAuditLog::logDownload('audit_logs', 'audit_logs_export.xlsx');
        
        $query = CentralizedAuditLog::with(['admin', 'campus']);
        $query = $this->applyFilters($query, $request);
        
        $logs = $query->get();

        return Excel::download(new AuditLogsExport($logs), 'audit_logs_' . date('Y-m-d') . '.xlsx');
    }

    public function downloadPDF(Request $request)
    {
        try {
            // Log the PDF generation action
            CentralizedAuditLog::logDownload('audit_logs', 'audit_logs_export.pdf');
            
            $query = CentralizedAuditLog::with(['admin', 'campus']);
            $query = $this->applyFilters($query, $request);
            
            $logs = $query->limit(1000)->get(); // Limit for PDF performance

            $pdf = Pdf::loadView('audit.logs_pdf', compact('logs'))
                ->setPaper('a4', 'landscape') // Use landscape for better table formatting
                ->setOptions([
                    'isHtml5ParserEnabled' => true,
                    'isRemoteEnabled' => true,
                    'defaultFont' => 'Arial'
                ]);
            
            return $pdf->download('audit_logs_' + date('Y-m-d') + '.pdf');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to generate PDF: ' . $e->getMessage());
        }
    }
}