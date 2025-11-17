<?php

namespace App\Http\Controllers;

use App\Models\uploadFileModel;
use Illuminate\Http\Request;

class uploadFileController extends Controller
{
    public function uploadfiledisplay() {

        $upload_file = uploadFileModel::paginate(10);

        return view('dan.uploadFile',compact('upload_file'));
    
    }
}
