<?php

namespace App\Http\Controllers;

use App\Models\bulletinModel;
use App\Models\BulletinPost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class bulletinController extends Controller
{
    public function index()
    {
        $posts = bulletinModel::where('is_published', 1)
            ->orderBy('post_date', 'desc')
            ->paginate(5);
        return view('bulletin.index', compact('posts'));
    }

    public function all()
    {
        $posts = bulletinModel::where('is_published', 1)
            ->orderBy('post_date', 'desc')
            ->paginate(10);
        return view('bulletin.all', compact('posts'));
    }

    public function show($id)
    {
        $post = DB::table('bulletin_posts')
            ->leftJoin('upload_file', 'bulletin_posts.upload_id', '=', 'upload_file.upload_id')
            ->select('bulletin_posts.*', 'upload_file.file_name', 'upload_file.file_path')
            ->where('bulletin_posts.post_id', $id)
            ->where('is_published', 1)
            ->first();

        if (!$post) {
            abort(404, 'Bulletin post not found');
        }

        return view('bulletin.show', compact('post'));
    }
}
