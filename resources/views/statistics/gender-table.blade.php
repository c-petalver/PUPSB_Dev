@extends('layouts.webhead')
@section('content')
  <h2 class="mb-4">Gender Distribution Data Table</h2>
  <div class="table-responsive">
    <table class="table table-bordered table-striped align-middle">
      <thead>
        <tr>
          <th>School Year</th>
          <th>Year Level</th>
          <th>Degree</th>
          <th>Program</th>
          <th>Campus</th>
          <th>Male Count</th>
          <th>Male %</th>
          <th>Female Count</th>
          <th>Female %</th>
        </tr>
      </thead>
      <tbody>
        @foreach($statistics as $stat)
          <tr>
            <td>{{ optional($stat->schoolYear)->school_year ?? 'Unknown' }}</td>
            <td>{{ optional($stat->yearLevel)->year_level ?? 'Unknown' }}</td>
            <td>{{ optional($stat->degree)->degree_name ?? 'Unknown' }}</td>
            <td>{{ optional($stat->program)->program_name ?? 'Unknown' }}</td>
            <td>{{ optional($stat->campus)->campus_name ?? 'Unknown' }}</td>
            <td>{{ $stat->male_count ?? 'N/A' }}</td>
            <td>{{ $stat->male_percentage ?? 'N/A' }}</td>
            <td>{{ $stat->female_count ?? 'N/A' }}</td>
            <td>{{ $stat->female_percentage ?? 'N/A' }}</td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
  <a href="{{ url()->previous() }}" class="btn btn-secondary mt-3">Back</a>
</div>
@endsection