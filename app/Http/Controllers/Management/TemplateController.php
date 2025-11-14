<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class TemplateController extends Controller
{
    public function index()
    {
        $templates = DB::table('Template')->where('IsActive', true)->orderBy('Name')->paginate(10);
        return view('management.templates', compact('templates'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:Template,Name',
            'description' => 'nullable|string|max:1000',
        ]);

        DB::table('Template')->insert([
            'Name' => $request->name,
            'Description' => $request->description,
            'CreatedBy' => Auth::guard('admin')->id(),
            'CreatedOn' => now(),
            'IsActive' => true,
        ]);

        return redirect()->route('management.templates.index')
            ->with('success', 'Template added successfully!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:Template,Name,' . $id . ',Id',
            'description' => 'nullable|string|max:1000',
            'is_active' => 'required|boolean',
        ]);

        DB::table('Template')
            ->where('Id', $id)
            ->update([
                'Name' => $request->name,
                'Description' => $request->description,
                'IsActive' => $request->is_active,
                'UpdatedBy' => Auth::guard('admin')->id(),
                'UpdatedOn' => now(),
            ]);

        return redirect()->route('management.templates.index')
            ->with('success', 'Template updated successfully!');
    }

    public function destroy($id)
    {
        // Instead of deleting, we'll set IsActive to false
        DB::table('Template')
            ->where('Id', $id)
            ->update([
                'IsActive' => false,
                'UpdatedBy' => Auth::guard('admin')->id(),
                'UpdatedOn' => now(),
            ]);

        return redirect()->route('management.templates.index')
            ->with('success', 'Template deactivated successfully!');
    }
}
