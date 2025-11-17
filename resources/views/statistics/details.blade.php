@extends('layouts.header')

@section('content')
<div class="container py-5">
  <h2>{{ $upload->file_name }}</h2>
  <p><strong>Uploaded:</strong> {{ $upload->upload_date }}</p>

  <div class="mb-3">
    <a href="{{ route('statistics.export', $upload->upload_id) }}"
       class="btn btn-success me-2">
      ↓ Download Excel
    </a>
    <a href="{{ route('statistics.export-pdf', $upload->upload_id) }}"
       class="btn btn-danger">
      ↓ Download PDF
    </a>
  </div>

  <table class="table table-bordered">
    <thead class="table-light">
      <tr>
        <th>School Year</th><th>Year Level</th><th>Degree</th><th>Program</th>
        <th>Campus</th><th>Enrolled</th><th>Enroll %</th>
        <th>Graduates</th><th>Grad %</th><th>Male</th><th>Male %</th>
        <th>Female</th><th>Female %</th>
      </tr>
    </thead>
    <tbody>
      @foreach($statistics as $stat)
      <tr>
        <td>{{ $stat->school_year_id }}</td>
        <td>{{ $stat->year_level_id }}</td>
        <td>{{ $stat->degree_id }}</td>
        <td>{{ $stat->program_id }}</td>
        <td>{{ $stat->campus_id }}</td>
        <td>{{ $stat->enrollment_count }}</td>
        <td>{{ $stat->enrollment_percentage }}%</td>
        <td>{{ $stat->graduate_count }}</td>
        <td>{{ $stat->graduate_percentage }}%</td>
        <td>{{ $stat->male_count }}</td>
        <td>{{ $stat->male_percentage }}%</td>
        <td>{{ $stat->female_count }}</td>
        <td>{{ $stat->female_percentage }}%</td>
      </tr>
      @endforeach
    </tbody>
  </table>
</div>
@endsection
