<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DatasetSearchController extends Controller
{
    public function search(Request $request)
    {
        $query = $request->get('query', '');
        $results = [];

        if (!empty($query)) {
            // Search Enrollment Data
            $enrollmentResults = $this->searchEnrollmentData($query);
            
            // Search Graduation Data
            $graduationResults = $this->searchGraduationData($query);
            
            // Search Gender Data
            $genderResults = $this->searchGenderData($query);

            $results = [
                'enrollment' => $enrollmentResults,
                'graduation' => $graduationResults,
                'gender' => $genderResults,
                'total_count' => count($enrollmentResults) + count($graduationResults) + count($genderResults)
            ];
        }

        return view('datasets.search-results', compact('results', 'query'));
    }

    private function searchEnrollmentData($query)
    {
        $datasets = DB::table('imported_file as if')
            ->join('school_years as sy', 'if.SchoolYearId', '=', 'sy.school_year_id')
            ->join('dimsemester as sem', 'if.SemesterId', '=', 'sem.semester_id')
            ->join('campuses as c', 'if.CampusId', '=', 'c.campus_id')
            ->join('template as t', 'if.TemplateId', '=', 't.Id')
            ->join('upload_file_new as uf', 'if.UploadFileId', '=', 'uf.Id')
            ->leftJoin(DB::raw('(SELECT ImportedFileId, SUM(EnrollmentCount) as total_enrollment FROM enrollment GROUP BY ImportedFileId) as enrollment_summary'),
                'if.Id', '=', 'enrollment_summary.ImportedFileId')
            ->where('if.isShow', 1)
            ->where('t.Name', 'like', '%enrollment%')
            ->where(function($q) use ($query) {
                $q->where('sy.school_year', 'LIKE', "%{$query}%")
                  ->orWhere('sem.semester_type', 'LIKE', "%{$query}%")
                  ->orWhere('c.campus_name', 'LIKE', "%{$query}%")
                  ->orWhere('uf.Filename', 'LIKE', "%{$query}%");
            })
            ->select('if.Id as upload_id', 'sy.school_year', 'sem.semester_type as semester_name', 
                    'c.campus_name', 'uf.Filename as file_name', 
                    DB::raw('COALESCE(enrollment_summary.total_enrollment, 0) as total_enrollment'))
            ->distinct()
            ->limit(10)
            ->get();

        return $datasets->map(function ($item) {
            return (object) [
                'type' => 'enrollment',
                'title' => "Enrollment Data - {$item->campus_name}",
                'description' => "Academic Year: {$item->school_year}, Semester: {$item->semester_name}, Campus: {$item->campus_name}",
                'url' => route('enrollmentdata.variable', ['dataset_ids' => [$item->upload_id]]),
                'dataset_id' => $item->upload_id,
                'total_count' => $item->total_enrollment,
                'campus' => $item->campus_name,
                'file_name' => $item->file_name,
                'school_year' => $item->school_year
            ];
        });
    }

    private function searchGraduationData($query)
    {
        $datasets = DB::table('imported_file as if')
            ->join('school_years as sy', 'if.SchoolYearId', '=', 'sy.school_year_id')
            ->join('dimsemester as sem', 'if.SemesterId', '=', 'sem.semester_id')
            ->join('campuses as c', 'if.CampusId', '=', 'c.campus_id')
            ->join('template as t', 'if.TemplateId', '=', 't.Id')
            ->join('upload_file_new as uf', 'if.UploadFileId', '=', 'uf.Id')
            ->leftJoin(DB::raw('(SELECT ImportedFileId, SUM(GraduateCount) as total_graduate FROM graduate GROUP BY ImportedFileId) as graduate_summary'),
                'if.Id', '=', 'graduate_summary.ImportedFileId')
            ->where('if.isShow', 1)
            ->where('t.Name', 'like', '%graduate%')
            ->where(function($q) use ($query) {
                $q->where('sy.school_year', 'LIKE', "%{$query}%")
                  ->orWhere('sem.semester_type', 'LIKE', "%{$query}%")
                  ->orWhere('c.campus_name', 'LIKE', "%{$query}%")
                  ->orWhere('uf.Filename', 'LIKE', "%{$query}%");
            })
            ->select('if.Id as upload_id', 'sy.school_year', 'sem.semester_type as semester_name', 
                    'c.campus_name', 'uf.Filename as file_name', 
                    DB::raw('COALESCE(graduate_summary.total_graduate, 0) as total_graduate'))
            ->distinct()
            ->limit(10)
            ->get();

        return $datasets->map(function ($item) {
            return (object) [
                'type' => 'graduation',
                'title' => "Graduation Data - {$item->campus_name}",
                'description' => "Academic Year: {$item->school_year}, Campus: {$item->campus_name}",
                'url' => route('graduationdata.variable', ['dataset_ids' => [$item->upload_id]]),
                'dataset_id' => $item->upload_id,
                'total_count' => $item->total_graduate,
                'campus' => $item->campus_name,
                'file_name' => $item->file_name,
                'school_year' => $item->school_year
            ];
        });
    }

    private function searchGenderData($query)
    {
        $datasets = DB::table('imported_file as if')
            ->join('school_years as sy', 'if.SchoolYearId', '=', 'sy.school_year_id')
            ->join('dimsemester as sem', 'if.SemesterId', '=', 'sem.semester_id')
            ->join('campuses as c', 'if.CampusId', '=', 'c.campus_id')
            ->join('template as t', 'if.TemplateId', '=', 't.Id')
            ->join('upload_file_new as uf', 'if.UploadFileId', '=', 'uf.Id')
            ->leftJoin(DB::raw('(SELECT ImportedFileId, SUM(MaleCount) as total_male_count, SUM(FemaleCount) as total_female_count FROM gender GROUP BY ImportedFileId) as gender_summary'),
                'if.Id', '=', 'gender_summary.ImportedFileId')
            ->where('if.isShow', 1)
            ->where('t.Name', 'like', '%gender%')
            ->where(function($q) use ($query) {
                $q->where('sy.school_year', 'LIKE', "%{$query}%")
                  ->orWhere('sem.semester_type', 'LIKE', "%{$query}%")
                  ->orWhere('c.campus_name', 'LIKE', "%{$query}%")
                  ->orWhere('uf.Filename', 'LIKE', "%{$query}%");
            })
            ->select('if.Id as upload_id', 'sy.school_year', 'sem.semester_type as semester_name', 
                    'c.campus_name', 'uf.Filename as file_name', 
                    DB::raw('COALESCE(gender_summary.total_male_count, 0) as total_male_count'),
                    DB::raw('COALESCE(gender_summary.total_female_count, 0) as total_female_count'))
            ->distinct()
            ->limit(10)
            ->get();

        return $datasets->map(function ($item) {
            return (object) [
                'type' => 'gender',
                'title' => "Gender Data - {$item->campus_name}",
                'description' => "Academic Year: {$item->school_year}, Campus: {$item->campus_name}",
                'url' => route('genderdata.variable', ['dataset_ids' => [$item->upload_id]]),
                'dataset_id' => $item->upload_id,
                'total_male' => $item->total_male_count,
                'total_female' => $item->total_female_count,
                'campus' => $item->campus_name,
                'file_name' => $item->file_name,
                'school_year' => $item->school_year
            ];
        });
    }
}