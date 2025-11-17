<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\Statistic;

class UploadController extends Controller
{
    public function showUploadForm()
    {
        return view('upload');
    }

    public function processUpload(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,csv',
        ]);

        $file = $request->file('file');

        // Extract data from Excel
        Excel::import(new \App\Imports\StatisticsImport, $file);

        return redirect()->back()->with('success', 'Data imported successfully!');
    }
}
