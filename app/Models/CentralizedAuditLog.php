<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Log;

class CentralizedAuditLog extends Model
{
    protected $table = 'centralized_audit_log';
    protected $primaryKey = 'audit_id';
    public $timestamps = false;

    protected $fillable = [
        'table_name',
        'operation_type',
        'record_id',
        'old_values',
        'new_values',
        'changed_by',
        'user_name',
        'change_date',
        'ip_address',
        'user_agent',
        'campus_id',
        'campus_name',
        'action_description'
    ];

    protected $dates = ['change_date'];

    // Cast change_date to Carbon instance for proper date handling
    protected $casts = [
        'change_date' => 'datetime',
    ];

    /**
     * Get formatted date for display - handles null values gracefully
     */
    public function getFormattedDateAttribute()
    {
        if (!$this->change_date) {
            return '<span class="text-muted"><i class="fas fa-exclamation-triangle"></i> Invalid Timestamp</span>';
        }
        
        return $this->change_date->format('M d, Y H:i');
    }

    /**
     * Get formatted date with seconds for detailed view
     */
    public function getFormattedDateDetailedAttribute()
    {
        if (!$this->change_date) {
            return '<span class="text-muted"><i class="fas fa-clock"></i> No Timestamp</span>';
        }
        
        return $this->change_date->format('M d, Y H:i:s');
    }

    /**
     * Get created_at equivalent for consistency with Laravel timestamps
     */
    public function getCreatedAtAttribute()
    {
        return $this->change_date;
    }

    public function admin()
    {
        return $this->belongsTo(\App\Models\Admin::class, 'changed_by', 'admin_id');
    }

    public function campus()
    {
        return $this->belongsTo(\App\Models\Campus::class, 'campus_id', 'campus_id');
    }

    /**
     * Enhanced audit logging with additional context
     * Compatible with existing database structure
     */
    public static function logEvent($tableName, $operationType, $oldValues = null, $newValues = null, $changedBy = null, $recordId = null, $description = null)
    {
        // Get current admin if not provided
        if (!$changedBy) {
            $changedBy = Auth::guard('admin')->id();
        }

        // Get admin details for context
        $admin = null;
        $campusId = null;
        $campusName = null;
        $userName = null;
        
        if ($changedBy) {
            try {
                $admin = \App\Models\Admin::with('campus')->find($changedBy);
                if ($admin) {
                    // Handle different possible field names for admin names
                    if (isset($admin->first_name) && isset($admin->last_name)) {
                        $userName = trim($admin->first_name . ' ' . $admin->last_name);
                    } elseif (isset($admin->name)) {
                        $userName = $admin->name;
                    } elseif (isset($admin->username)) {
                        $userName = $admin->username;
                    } elseif (isset($admin->email)) {
                        $userName = $admin->email;
                    } else {
                        $userName = 'Admin ID: ' . $changedBy;
                    }
                    
                    if ($admin->campus) {
                        $campusId = $admin->campus->campus_id;
                        $campusName = $admin->campus->campus_name;
                    }
                }
            } catch (\Exception $e) {
                Log::warning('Could not retrieve admin details for audit log', [
                    'admin_id' => $changedBy,
                    'error' => $e->getMessage()
                ]);
                $userName = 'Admin ID: ' . $changedBy;
            }
        }

        // Map operation types for compatibility
        $operationTypeMap = [
            'CREATE' => 'INSERT', // Map CREATE to INSERT for existing enum
        ];
        
        $mappedOperationType = $operationTypeMap[$operationType] ?? $operationType;

        // Generate description if not provided
        if (!$description) {
            $description = self::generateDescription($tableName, $operationType, $oldValues, $newValues);
        }

        // Prepare data array, only include fields that exist in the current table
        $data = [
            'table_name' => $tableName,
            'operation_type' => $mappedOperationType,
            'old_values' => $oldValues ? json_encode($oldValues) : null,
            'new_values' => $newValues ? json_encode($newValues) : null,
            'changed_by' => $changedBy,
            'change_date' => now(),
        ];

        // Add new fields only if they exist in the table (after migration)
        try {
            $columns = Schema::getColumnListing('centralized_audit_log');
            
            if (in_array('record_id', $columns)) {
                $data['record_id'] = $recordId;
            }
            if (in_array('user_name', $columns)) {
                $data['user_name'] = $userName;
            }
            if (in_array('ip_address', $columns)) {
                $data['ip_address'] = Request::ip();
            }
            if (in_array('user_agent', $columns)) {
                $data['user_agent'] = Request::userAgent();
            }
            if (in_array('campus_id', $columns)) {
                $data['campus_id'] = $campusId;
            }
            if (in_array('campus_name', $columns)) {
                $data['campus_name'] = $campusName;
            }
            if (in_array('action_description', $columns)) {
                $data['action_description'] = $description;
            }
        } catch (\Exception $e) {
            // If we can't check columns, just use basic data
            Log::warning('Could not check audit log columns: ' . $e->getMessage());
        }

        self::create($data);
    }

    /**
     * Log user login event
     */
    public static function logLogin($adminId, $success = true)
    {
        $admin = \App\Models\Admin::with('campus')->find($adminId);
        $userName = $admin ? trim($admin->first_name . ' ' . $admin->last_name) : 'Unknown';
        $campusName = $admin && $admin->campus ? $admin->campus->campus_name : null;
        
        self::create([
            'table_name' => 'admin',
            'operation_type' => 'LOGIN',
            'record_id' => $adminId,
            'changed_by' => $adminId,
            'user_name' => $userName,
            'change_date' => now(),
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
            'campus_id' => $admin ? $admin->campus_id : null,
            'campus_name' => $campusName,
            'action_description' => $userName . ' logged in successfully'
        ]);
    }

    /**
     * Log user logout event
     */
    public static function logLogout($adminId)
    {
        $admin = \App\Models\Admin::with('campus')->find($adminId);
        $userName = $admin ? trim($admin->first_name . ' ' . $admin->last_name) : 'Unknown';
        $campusName = $admin && $admin->campus ? $admin->campus->campus_name : null;
        
        self::create([
            'table_name' => 'admin',
            'operation_type' => 'LOGOUT',
            'record_id' => $adminId,
            'changed_by' => $adminId,
            'user_name' => $userName,
            'change_date' => now(),
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
            'campus_id' => $admin ? $admin->campus_id : null,
            'campus_name' => $campusName,
            'action_description' => $userName . ' logged out successfully'
        ]);
    }

    /**
     * Log document/file view event
     */
    public static function logView($documentType, $documentId, $documentName, $adminId = null)
    {
        if (!$adminId) {
            $adminId = Auth::guard('admin')->id();
        }
        
        $admin = \App\Models\Admin::with('campus')->find($adminId);
        $userName = $admin ? trim($admin->first_name . ' ' . $admin->last_name) : 'Unknown';
        $campusName = $admin && $admin->campus ? $admin->campus->campus_name : null;
        
        self::create([
            'table_name' => $documentType,
            'operation_type' => 'VIEW',
            'record_id' => $documentId,
            'changed_by' => $adminId,
            'user_name' => $userName,
            'change_date' => now(),
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
            'campus_id' => $admin ? $admin->campus_id : null,
            'campus_name' => $campusName,
            'action_description' => "Viewed document: {$documentName}"
        ]);
    }

    /**
     * Log download event
     */
    public static function logDownload($fileType, $fileName, $adminId = null)
    {
        if (!$adminId) {
            $adminId = Auth::guard('admin')->id();
        }
        
        $admin = \App\Models\Admin::with('campus')->find($adminId);
        $userName = $admin ? trim($admin->first_name . ' ' . $admin->last_name) : 'Unknown';
        $campusName = $admin && $admin->campus ? $admin->campus->campus_name : null;
        
        self::create([
            'table_name' => $fileType,
            'operation_type' => 'DOWNLOAD',
            'changed_by' => $adminId,
            'user_name' => $userName,
            'change_date' => now(),
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
            'campus_id' => $admin ? $admin->campus_id : null,
            'campus_name' => $campusName,
            'action_description' => "Downloaded {$fileType}: {$fileName}"
        ]);
    }

    /**
     * Generate automatic description for audit log
     */
    private static function generateDescription($tableName, $operationType, $oldValues, $newValues)
    {
        $humanReadableTable = ucfirst(str_replace('_', ' ', $tableName));
        
        switch ($operationType) {
            case 'CREATE':
                return "Created new {$humanReadableTable}";
            case 'UPDATE':
                return "Updated {$humanReadableTable}";
            case 'DELETE':
                return "Deleted {$humanReadableTable}";
            case 'LOGIN':
                return "User logged in";
            case 'LOGOUT':
                return "User logged out";
            case 'VIEW':
                return "Viewed {$humanReadableTable}";
            case 'DOWNLOAD':
                return "Downloaded {$humanReadableTable}";
            case 'UPLOAD':
                return "Uploaded {$humanReadableTable}";
            case 'EXPORT':
                return "Exported {$humanReadableTable}";
            default:
                return "{$operationType} operation on {$humanReadableTable}";
        }
    }
}
