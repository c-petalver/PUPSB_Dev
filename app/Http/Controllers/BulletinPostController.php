<?php

namespace App\Http\Controllers;

use App\Models\bulletinModel;
use App\Models\BulletinPost;  // Add this import
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Log;

class BulletinPostController extends Controller
{
    public function index()
    {
        $posts = DB::table('bulletin_posts')
            ->leftJoin('upload_file', 'bulletin_posts.upload_id', '=', 'upload_file.upload_id')
            ->select('bulletin_posts.*', 'upload_file.file_name')
            ->orderByDesc('bulletin_posts.post_id')
            ->paginate(10);
        return view('maintenance.bulletin_posts', compact('posts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'        => 'required|string|max:255',
            // Accept content OR content_file, at least one required
            'content'      => 'nullable|string',
            'content_file' => 'nullable|file|mimes:txt,pdf,doc,docx,html,htm',
            'post_date'    => 'required|date',
            'upload_file'  => 'required|file',
            'is_published' => 'required|boolean',
            'priority'     => 'required|integer|in:0,1',
        ]);

        // If both content and content_file are empty, reject
        if (!$request->filled('content') && !$request->hasFile('content_file')) {
            return redirect()->back()->withInput()->with('error', 'Please provide content or upload a content file.');
        }

        // Create uploads directory if it doesn't exist
        $uploadsPath = storage_path('app/public/uploads');
        if (!file_exists($uploadsPath)) {
            mkdir($uploadsPath, 0755, true);
            chmod($uploadsPath, 0755);
        }

        // Handle file upload for upload_file (main attachment)
        $file = $request->file('upload_file');
        $fileName = $file->getClientOriginalName();
        $fileSize = round($file->getSize() / 1024);
        $fileType = $this->getFileType($fileName);
        $filePath = $file->store('uploads', 'public');

        // Set proper file permissions after upload
        $fullPath = storage_path('app/public/' . $filePath);
        if (file_exists($fullPath)) {
            chmod($fullPath, 0644);
            error_log('Set permissions 644 for: ' . $fullPath);
        }

        $uploadId = DB::table('upload_file')->insertGetId([
            'admin_id'   => Auth::guard('admin')->id(),
            'file_name'  => $fileName,
            'file_size_kb' => $fileSize,
            'file_type'  => $fileType,
            'file_path'  => $filePath,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Determine content: use uploaded file content if present, else textarea
        $content = $request->input('content');
        if ($request->hasFile('content_file')) {
            $contentFile = $request->file('content_file');
            $ext = strtolower($contentFile->getClientOriginalExtension());
            if (in_array($ext, ['txt', 'html', 'htm'])) {
                $content = file_get_contents($contentFile->getRealPath());
            } elseif (in_array($ext, ['doc', 'docx'])) {
                // For doc/docx, just store a placeholder or filename (parsing requires extra packages)
                $content = '[Document file uploaded: ' . $contentFile->getClientOriginalName() . ']';
            } elseif ($ext === 'pdf') {
                $content = '[PDF file uploaded: ' . $contentFile->getClientOriginalName() . ']';
            } else {
                $content = '[File uploaded: ' . $contentFile->getClientOriginalName() . ']';
            }
        }

        // Fix links in content by ensuring they have http:// or https://
        if ($content) {
            $content = preg_replace_callback(
                '/<a\s+href="([^"]+)"/',
                function($matches) {
                    $url = $matches[1];
                    if (!preg_match("~^(?:f|ht)tps?://~i", $url)) {
                        $url = "https://" . $url;
                    }
                    return '<a href="' . $url . '" target="_blank"';
                },
                $content
            );
        }

        $postId = DB::table('bulletin_posts')->insertGetId([
            'admin_id'    => Auth::guard('admin')->id(),
            'title'       => $request->title,
            'content'     => $content,
            'post_date'   => $request->post_date ?? now(),
            'upload_id'   => $uploadId,
            'is_published'=> $request->is_published,
            'priority'    => $request->priority,
        ]);

        return redirect()->route('bulletin.posts.index')->with('success', 'Bulletin post created successfully.');
    }

    public function destroy($id)
    {
        $post = DB::table('bulletin_posts')->where('post_id', $id)->first();
        if (!$post) {
            return redirect()->back()->with('error', 'Post not found.');
        }
        // Optionally delete the file from storage here
        DB::table('bulletin_posts')->where('post_id', $id)->delete();
        return redirect()->back()->with('success', 'Bulletin post deleted successfully.');
    }

    public function show($id)
    {
        $post = DB::table('bulletin_posts')
            ->leftJoin('upload_file', 'bulletin_posts.upload_id', '=', 'upload_file.upload_id')
            ->select('bulletin_posts.*', 'upload_file.file_name', 'upload_file.file_path')
            ->where('bulletin_posts.post_id', $id)
            ->first();

        // If you want to support multiple attachments, fetch them here
        $attachments = [];
        if ($post && $post->upload_id) {
            $attachments = DB::table('upload_file')
                ->where('upload_id', $post->upload_id)
                ->get();
        }

        if (!$post) {
            abort(404, 'Bulletin post not found.');
        }

        return view('bulletin.show', compact('post', 'attachments'));
    }

    public function publicIndex()
    {
        $posts = \App\Models\bulletinModel::where('is_published', 1)
            ->orderByDesc('post_date')
            ->paginate(5);

        return view('public.latest_releases', compact('posts'));
    }

    /**
     * Serve an uploaded file for a bulletin post (e.g., for PDF preview).
     */
    public function serveFile($file)
    {
        $path = 'bulletin_files/' . $file;
        if (!Storage::disk('public')->exists($path)) {
            abort(404);
        }
        
        $filePath = Storage::disk('public')->path($path);
        $mime = mime_content_type($filePath);
        
        return response()->file($filePath, [
            'Content-Type' => $mime,
            'Content-Disposition' => 'inline; filename="' . $file . '"'
        ]);
    }

    public function fileImages($postId)
    {
        $post = bulletinModel::findOrFail($postId);
        $content = json_decode($post->content);
        
        if (!$content || !isset($content->file_path)) {
            return response()->json(['error' => 'No file found'], 404);
        }

        // Just return the file URL for direct display
        $url = asset('storage/' . $content->file_path);
        return response()->json(['url' => $url]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title'        => 'required|string|max:255',
            'content'      => 'nullable|string',
            'post_date'    => 'required|date',
            'is_published' => 'required|boolean',
            'priority'     => 'required|integer|in:0,1',
            'upload_file'  => 'nullable|file',
        ]);

        $post = DB::table('bulletin_posts')->where('post_id', $id)->first();
        if (!$post) {
            return redirect()->back()->with('error', 'Post not found.');
        }
        $uploadId = $post->upload_id;
        // If a new file is uploaded, replace the old file
        if ($request->hasFile('upload_file')) {
            $file = $request->file('upload_file');
            $fileName = $file->getClientOriginalName();
            $fileSize = round($file->getSize() / 1024);
            $fileType = $this->getFileType($fileName);
            $filePath = $file->store('uploads', 'public');
            // Set proper file permissions after upload
            $fullPath = storage_path('app/public/' . $filePath);
            chmod($fullPath, 0644);
            DB::table('upload_file')->where('upload_id', $uploadId)->update([
                'file_name'  => $fileName,
                'file_size_kb' => $fileSize,
                'file_type'  => $fileType,
                'file_path'  => $filePath,
                'updated_at' => now(),
            ]);
        } 

        // Update bulletin_posts table (use last_updated instead of updated_at)
        DB::table('bulletin_posts')->where('post_id', $id)->update([
            'title'        => $request->title,
            'content'      => $request->input('content'),
            'post_date'    => $request->post_date,
            'is_published' => $request->is_published,
            'priority'     => $request->priority,
            'last_updated' => now(),
        ]);

        return redirect()->route('bulletin.posts.index')->with('success', 'Bulletin post updated successfully.');
    }       

    /**     * Helper method to determine file type
     */
    private function getFileType($filename)
    {
        $extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        $documentTypes = ['pdf', 'doc', 'docx', 'txt'];
        $imageTypes = ['jpg', 'jpeg', 'png', 'gif'];
        
        if (in_array($extension, $documentTypes)) {
            return 'document';
        } elseif (in_array($extension, $imageTypes)) {
            return 'image';
        }
        return 'other';
    }

    private function getFilePathFromDb($filename)
    {
        return DB::table('upload_file')
            ->where('file_name', $filename)
            ->value('file_path');
    }

    public function download($filename)
    {
        try {
            $fileInfo = DB::table('upload_file')
                ->where('file_name', basename($filename))
                ->first();

            if (!$fileInfo) {
                error_log('File not found in database: ' . $filename);
                return response('File not found.', 404);
            }

            // Update path to look in storage/app/public/uploads
            $filePath = str_replace('uploads/', '', $fileInfo->file_path); // Remove 'uploads/' if present
            $path = storage_path('app/public/uploads/' . $filePath);
            
            error_log("Attempting to access file at: $path");

            if (!file_exists($path)) {
                error_log("File not found at path: $path");
                return response('File not found.', 404);
            }

            return response()->download($path, $fileInfo->file_name, [
                'Content-Type' => 'application/octet-stream',
                'Content-Disposition' => 'attachment; filename="' . $fileInfo->file_name . '"',
                'Cache-Control' => 'no-cache, must-revalidate'
            ]);

        } catch (\Exception $e) {
            error_log('Download error: ' . $e->getMessage());
            return response('Download failed: ' . $e->getMessage(), 500);
        }
    }

    private function ensureFilePermissions($path)
    {
        if (file_exists($path)) {
            $currentPerms = substr(sprintf('%o', fileperms($path)), -4);
            if ($currentPerms != '0644') {
                chmod($path, 0644);
                error_log("Fixed permissions for: $path (was: $currentPerms, now: 0644)");
            }
            return true;
        }
        return false;
    }
}
