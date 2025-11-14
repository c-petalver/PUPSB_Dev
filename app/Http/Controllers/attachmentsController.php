<?php

namespace App\Http\Controllers;

use App\Models\attachmentModel;
use Illuminate\Http\Request;

class attachmentsController extends Controller
{
    public function attachmentsdisplay() {

        $attachments = attachmentModel::all();

        return view('dan.attachments',compact('attachments'));
    }
}
