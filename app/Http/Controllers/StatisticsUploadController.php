<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UploadFile;
use App\Imports\StatisticsImport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Writer\Html as HtmlWriter;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class StatisticsUploadController extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth:admin');
    }

    /**
     * Show the file upload form.
     *
     * @return \Illuminate\View\View
     */
    public function showUploadForm()
    {
        return view('statistics.upload'); // Your existing upload form view
    }

    /**
     * Handle the file upload and import the data.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function upload(Request $request)
    {
        $request->validate([
            'excel_file' => 'required|file|mimes:xlsx,xls,csv',
        ]);

        $filePath = $request->file('excel_file')->store('uploads/pending');
        $adminId = Auth::guard('admin')->user()->id;
        
        $uploadFile = UploadFile::create([
            'admin_id'      => $adminId,
            'file_name'     => $request->file('excel_file')->getClientOriginalName(),
            'file_size_kb'  => $request->file('excel_file')->getSize() / 1024,
            'file_type'     => 'excel',
            'upload_date'   => now(),
            'file_path'     => $filePath,
            'data_type'     => $request->data_type,
            'campus_id'     => $request->campus_id,
            'school_year_id'=> $request->school_year_id,
            'semester_id'   => $request->semester_id,
            'year_level_id' => $request->year_level_id,
            'degree_id'     => $request->degree_id,
            'program_id'    => $request->program_id,
        ]);
        
        $uploadId = $uploadFile->upload_id;
        Excel::import(new StatisticsImport($uploadId, $adminId, $request->data_type), $request->file('excel_file'));

        return response()->json(['success' => true, 'message' => 'File uploaded successfully']);
    }
    
    /**
     * Approve a file so that it will be posted on the website.
     *
     * @param  int  $id  The upload_id of the file to approve.
     * @return \Illuminate\Http\RedirectResponse
     */
    
    public function approve($id)
    {
        $file = UploadFile::findOrFail($id);
        $file->approved = true;
        $file->save();

        return redirect()->route('statistics.maintenance')
                         ->with('success', 'File approved successfully!');
    }
    
    /**
     * Decline a file so that it will not be posted.
     *
     * @param  int  $id  The upload_id of the file to decline.
     * @return \Illuminate\Http\RedirectResponse
     */
    public function decline($id)
    {
        $file = UploadFile::findOrFail($id);
        $file->approved = false;
        $file->save();
     
        return redirect()->route('statistics.maintenance')
                         ->with('success', 'File declined successfully!');
    }
    
    /**
     * Display the file content along with its details.
     *
     * @param int $id
     * @return \Illuminate\View\View
     */
    public function show($id)
    {
        $file = UploadFile::findOrFail($id);
        $html = '';

        // Build the full path to the file
        $path = storage_path('app/' . $file->file_path);

        if (file_exists($path)) {
            try {
                // Load the spreadsheet file
                $spreadsheet = IOFactory::load($path);
                // Create an HTML writer
                $writer = new HtmlWriter($spreadsheet);
                // Capture the output
                ob_start();
                $writer->save('php://output');
                $html = ob_get_clean();
            } catch (\Exception $e) {
                $html = "Error loading file: " . $e->getMessage();
            }
        } else {
            $html = "File not found.";
        }

        return view('statistics.show', compact('file', 'html'));
    }
    
    /**
     * Show the edit form for a file.
     *
     * @param int $id
     * @return \Illuminate\View\View
     */
    public function edit($id)
    {
        $file = UploadFile::findOrFail($id);
        return view('statistics.edit', compact('file'));
    }

    /**
     * Update the file metadata.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'file_name' => 'required|string|max:255',
        ]);

        $file = UploadFile::findOrFail($id);
        $file->update([
            'file_name' => $request->file_name,
            // Update other fields if needed
        ]);

        return redirect()->route('statistics.maintenance')
                         ->with('success', 'File updated successfully!');
    }

    /**
     * Delete a file.
     *
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy($id)
    {
        $file = UploadFile::findOrFail($id);
    
        // Delete related statistics records first
        DB::table('statistics')->where('upload_id', $file->upload_id)->delete();
    
        // Delete the physical file from storage (if exists)
        if ($file->file_path) {
            Storage::delete($file->file_path);
        }
    
        // Delete the file record
        $file->delete();
    
        return redirect()->route('statistics.maintenance')
                         ->with('success', 'File deleted successfully!');
    }
    
    /**
     * Display the maintenance page listing all uploaded files.
     *
     * @return \Illuminate\View\View
     */
    public function maintenance()
    {
    $files = UploadFile::select('upload_id', 'file_name', 'approved')->paginate(10);
    return view('statistics.maintenance', compact('files'));
    }

}