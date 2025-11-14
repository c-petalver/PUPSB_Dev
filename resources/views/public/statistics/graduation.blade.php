@extends('layouts.webhead')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h2 class="text-2xl font-bold mb-4">Graduation Statistics</h2>
    <div class="overflow-x-auto">
        <table class="table table-bordered w-full">
            <thead>
                <tr>
                    <th>School Year</th>
                    <th>Degree</th>
                    <th>Program</th>
                    <th>Campus</th>
                    <th>Graduate Count</th>
                    <th>Graduate %</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $row)
                <tr>
                    <td>{{ $row->school_year_id }}</td>
                    <td>{{ $row->degree_name }}</td>
                    <td>{{ $row->program_name }}</td>
                    <td>{{ $row->campus_name }}</td>
                    <td>{{ $row->graduate_count }}</td>
                    <td>{{ $row->graduate_percentage }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
