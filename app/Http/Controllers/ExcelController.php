<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ExcelController extends Controller
{
    public function showUploadForm()
    {
        return view('excel.upload');
    }

    public function uploadExcel(Request $request)
    {
        $request->validate([
            'excel_file' => 'required|mimes:xlsx,xls,csv|max:2048',
        ]);
    
        $file = $request->file('excel_file');
    
        // Parse the Excel file into an array
        $data = Excel::toArray([], $file);
    
        // Assuming the first sheet contains the data we need
        $rows = $data[0];
    
        // Extract labels (first column) and values (second column)
        $labels = array_column($rows, 0);  // First column (labels)
        $values = array_column($rows, 1);  // Second column (values)
    
        // Pass the data to the view
        return view('excel.chart', compact('labels', 'values'));
    }
}
