<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Campus;

class CampusController extends Controller
{
    public function index(Request $request)
    {
    $sortColumn = $request->input('sort_column', 'campus_name');
    $sortDirection = $request->input('sort_direction', 'asc');
    $allowedColumns = ['campus_name'];
    $allowedDirections = ['asc', 'desc'];
    $column = in_array($sortColumn, $allowedColumns) ? $sortColumn : 'campus_name';
    $direction = in_array($sortDirection, $allowedDirections) ? $sortDirection : 'asc';
    $campuses = Campus::orderBy($column, $direction)->paginate(10);
    $campuses->appends(['sort_column' => $column, 'sort_direction' => $direction]);
    $allCampusNames = Campus::pluck('campus_name')->map(function($n){return mb_strtolower(trim($n));})->values();
    return view('maintenance.campuses', compact('campuses', 'column', 'direction', 'allCampusNames'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'campus_name' => 'required|string|max:100|unique:campuses,campus_name',
        ]);
        $campus = \App\Models\Campus::create([
            'campus_name' => $request->campus_name,
        ]);
        \App\Models\CentralizedAuditLog::logEvent(
            'campuses',
            'INSERT',
            null,
            $campus->toArray(),
            auth()->guard('admin')->id()
        );
        return redirect()->back()->with('success', 'Campus added!');
    }

    public function update(Request $request, $id)
    {
        $campus = \App\Models\Campus::findOrFail($id);
        $old = $campus->toArray();
        $campus->update([
            'campus_name' => $request->campus_name,
        ]);
        \App\Models\CentralizedAuditLog::logEvent(
            'campuses',
            'UPDATE',
            $old,
            $campus->toArray(),
            auth()->guard('admin')->id()
        );
        return redirect()->back()->with('success', 'Campus updated!');
    }

    public function destroy($id)
    {
        $campus = \App\Models\Campus::findOrFail($id);
        $old = $campus->toArray();
        $campus->delete();
        \App\Models\CentralizedAuditLog::logEvent(
            'campuses',
            'DELETE',
            $old,
            null,
            auth()->guard('admin')->id()
        );
        return redirect()->back()->with('success', 'Campus deleted!');
    }
}
