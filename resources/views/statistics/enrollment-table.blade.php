@extends('layouts.webhead')

@section('content')
  <h2 class="mb-4">Enrollment Rate Data Table</h2>
  
  <div class="alert alert-info">
    <strong>Note:</strong> Due to current database constraints, each uploaded Excel file creates one enrollment record that may represent aggregated data from multiple programs. Individual program details are logged during the upload process.
  </div>
  
  <div class="table-responsive">
    <table class="table table-bordered table-striped align-middle">
      <thead>
        <tr>
          <th>Upload Date</th>
          <th>File Name</th>
          <th>School Year</th>
          <th>Campus</th>
          <th>Template</th>
          <th>Primary Program</th>
          <th>Total Enrollment</th>
          <th>Enrollment %</th>
          <th>File ID</th>
        </tr>
      </thead>
      <tbody>
        @forelse($enrollments as $enrollment)
          <tr>
            <td>{{ $enrollment->UploadDate ? \Carbon\Carbon::parse($enrollment->UploadDate)->format('M d, Y H:i') : 'Unknown' }}</td>
            <td>
              <strong>{{ $enrollment->FileName ?? 'Unknown' }}</strong>
            </td>
            <td>{{ $enrollment->school_year ?? 'Unknown' }}</td>
            <td>{{ $enrollment->campus_name ?? 'Unknown' }}</td>
            <td>
              <span class="badge bg-secondary">{{ $enrollment->template_name ?? 'N/A' }}</span>
            </td>
            <td>
              {{ $enrollment->program_name ?? 'Unknown' }}
              @if($enrollment->program_code)
                <small class="text-muted d-block">({{ $enrollment->program_code }})</small>
              @endif
            </td>
            <td>
              <strong class="text-primary">{{ number_format($enrollment->EnrollmentCount ?? 0) }}</strong>
            </td>
            <td>
              <span class="badge bg-{{ $enrollment->EnrollmentPercentage > 50 ? 'success' : 'warning' }}">
                {{ number_format($enrollment->EnrollmentPercentage ?? 0, 2) }}%
              </span>
            </td>
            <td>
              <small class="text-muted">#{{ $enrollment->ImportedFileId }}</small>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="9" class="text-center text-muted py-4">
              <i class="fas fa-file-excel fa-3x mb-3 text-secondary"></i>
              <br>
              <em>No enrollment data available. Please upload some Excel files first.</em>
              <br>
              <small>Data will appear here after uploading Excel files through the Statistics Management page.</small>
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
  
  @if(count($enrollments) > 0)
    <div class="row mt-4">
      <div class="col-md-3">
        <div class="card border-primary">
          <div class="card-body text-center">
            <h5 class="card-title text-primary">Total Files</h5>
            <h3 class="text-primary">{{ count($enrollments) }}</h3>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card border-success">
          <div class="card-body text-center">
            <h5 class="card-title text-success">Total Enrollment</h5>
            <h3 class="text-success">{{ number_format($enrollments->sum('EnrollmentCount')) }}</h3>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card border-info">
          <div class="card-body text-center">
            <h5 class="card-title text-info">Average Rate</h5>
            <h3 class="text-info">{{ number_format($enrollments->avg('EnrollmentPercentage'), 2) }}%</h3>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card border-warning">
          <div class="card-body text-center">
            <h5 class="card-title text-warning">Latest Upload</h5>
            <h6 class="text-warning">
              {{ $enrollments->first()->UploadDate ? \Carbon\Carbon::parse($enrollments->first()->UploadDate)->format('M d, Y') : 'N/A' }}
            </h6>
          </div>
        </div>
      </div>
    </div>
  @endif
  
  <div class="mt-3">
    <a href="{{ url()->previous() }}" class="btn btn-secondary">
      <i class="fas fa-arrow-left"></i> Back
    </a>
    <a href="{{ route('admin.statistics.upload') }}" class="btn btn-primary">
      <i class="fas fa-upload"></i> Upload New File
    </a>
  </div>
@endsection
