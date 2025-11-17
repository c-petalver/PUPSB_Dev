<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AuditLogsExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    protected $logs;

    public function __construct($logs)
    {
        $this->logs = $logs;
    }

    public function collection()
    {
        return $this->logs;
    }

    public function headings(): array
    {
        return [
            'User',
            'Action',
            'Message',
            'Campus',
            'IP Address',
            'Table Name',
            'When'
        ];
    }

    public function map($log): array
    {
        $message = $this->generateMessage($log);
        
        return [
            $log->user_name ?? 'Unknown',
            $log->operation_type,
            $message,
            $log->campus_name ?? '-',
            $log->ip_address ?? '-',
            $log->table_name,
            $log->change_date->format('Y-m-d H:i:s')
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Auto-size columns for better appearance, but set Action column (B) wider
        foreach (range('A', 'G') as $col) {
            if ($col === 'B') {
                $sheet->getColumnDimension($col)->setWidth(24); // Action column wider
            } else {
                $sheet->getColumnDimension($col)->setAutoSize(true);
            }
        }
        $sheet->getStyle('A1:G1')->getFont()->setBold(true);
        $sheet->getDefaultRowDimension()->setRowHeight(22);
        $sheet->getStyle('A1:G' . $sheet->getHighestRow())
            ->getAlignment()->setWrapText(true);
        $sheet->getStyle('A1:G' . $sheet->getHighestRow())
            ->getAlignment()->setVertical('center');
        return [];
        // Add cell padding and wrap text
        $sheet->getDefaultRowDimension()->setRowHeight(22);
        $sheet->getStyle('A1:G1')->getFont()->setBold(true);
        $sheet->getStyle('A1:G' . $sheet->getHighestRow())
            ->getAlignment()->setWrapText(true);
        $sheet->getStyle('A1:G' . $sheet->getHighestRow())
            ->getAlignment()->setVertical('center');
        return [];
    }

    private function generateMessage($log)
    {
        switch ($log->operation_type) {
            case 'LOGIN':
                return ($log->user_name ?? 'USER') . ' logged in';
            case 'LOGOUT':
                return ($log->user_name ?? 'USER') . ' logged out';
            case 'VIEW':
                return $log->action_description ?: 'Viewed document';
            case 'CREATE':
                if (str_contains($log->table_name, 'gender')) {
                    return ($log->user_name ?? 'USER') . ' created gender: ' . $this->extractEntityName($log->new_values);
                }
                return ($log->user_name ?? 'USER') . ' created ' . str_replace('_', ' ', $log->table_name);
            case 'DELETE':
                if (str_contains($log->table_name, 'gender')) {
                    return ($log->user_name ?? 'USER') . ' deleted gender: ' . $this->extractEntityName($log->old_values);
                }
                return ($log->user_name ?? 'USER') . ' deleted ' . str_replace('_', ' ', $log->table_name);
            default:
                return $log->action_description ?: $log->operation_type . ' operation on ' . str_replace('_', ' ', $log->table_name);
        }
    }

    private function extractEntityName($jsonValues)
    {
        if (!$jsonValues) return 'Unknown';
        $data = json_decode($jsonValues, true);
        if (!is_array($data)) return 'Unknown';
        
        // Try to find a name-like field
        foreach (['name', 'Name', 'title', 'Title', 'filename', 'Filename'] as $field) {
            if (isset($data[$field])) return $data[$field];
        }
        
        return 'Unknown';
    }
}
