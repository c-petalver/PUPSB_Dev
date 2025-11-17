<?php

namespace App\Http\Controllers;

use App\Models\campus;
use Illuminate\Http\Request;

class IndexController extends Controller
{
    public function display() {
        $campus = campus::all();

        return view('index',compact('campus'));
    }
}
