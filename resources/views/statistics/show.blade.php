<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>File Details</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  {{-- Modal for viewing statistics file details --}}
  <div class="modal fade show" id="viewStatisticsModal" tabindex="-1" aria-labelledby="viewStatisticsModalLabel" aria-modal="true" style="display:block;">
    <div class="modal-dialog modal-xl modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title" id="viewStatisticsModalLabel">File Details</h5>
          <a href="{{ url()->previous() }}" class="btn-close"></a>
        </div>
        <div class="modal-body">
          <!-- File Information -->
          <h6>File Information</h6>
          <table class="table table-bordered">
              <tr>
                  <th>File Name:</th>
                  <td>{{ $file->file_name }}</td>
              </tr>
              <tr>
                  <th>Upload Date:</th>
                  <td>{{ $file->upload_date }}</td>
              </tr>
              <tr>
                  <th>Status:</th>
                  <td>{{ $file->is_show ? 'Showing' : 'Hidden' }}</td>
              </tr>
              <tr>
                  <th>Uploaded By:</th>
                  <td>{{ $file->uploader_name }}</td>
              </tr>
              <tr>
                  <th>Campus:</th>
                  <td>{{ $file->campus_name }}</td>
              </tr>
              <tr>
                  <th>School Year:</th>
                  <td>{{ $file->school_year ?? 'N/A' }}</td>
              </tr>
          </table>

          <!-- Statistics Preview -->
          <h6>Statistics Preview</h6>
          <div class="table-responsive">
              <table class="table table-bordered table-sm">
                  <thead>
                    <tr>
                      <th>School Year</th>
                      <th>Year Level</th>
                      <th>Degree Name</th>
                      <th>Program Name</th>
                      <th>Campus Name</th>
                      <th>Enrollment Count</th>
                      <th>Enrollment %</th>
                      <th>Graduate Count</th>
                      <th>Graduate %</th>
                      <th>Male Count</th>
                      <th>Male %</th>
                      <th>Female Count</th>
                      <th>Female %</th>
                    </tr>
                  </thead>
                  <tbody>
                    @if(isset($enrollments) && $enrollments->count() > 0)
                      @foreach($enrollments as $stat)
                        <tr>
                          <td>{{ $file->school_year ?? 'Unknown' }}</td>
                          <td>N/A</td>
                          <td>N/A</td>
                          <td>{{ $stat->ProgramName ?? 'Unknown' }}</td>
                          <td>{{ $file->campus_name ?? 'Unknown' }}</td>
                          <td>{{ $stat->EnrollmentCount ?? 'N/A' }}</td>
                          <td>{{ $stat->EnrollmentPercentage ?? 'N/A' }}</td>
                          <td>N/A</td>
                          <td>N/A</td>
                          <td>N/A</td>
                          <td>N/A</td>
                          <td>N/A</td>
                          <td>N/A</td>
                        </tr>
                      @endforeach
                    @elseif(isset($graduations) && $graduations->count() > 0)
                      @foreach($graduations as $stat)
                        <tr>
                          <td>{{ $file->school_year ?? 'Unknown' }}</td>
                          <td>N/A</td>
                          <td>N/A</td>
                          <td>{{ $stat->ProgramName ?? 'Unknown' }}</td>
                          <td>{{ $file->campus_name ?? 'Unknown' }}</td>
                          <td>N/A</td>
                          <td>N/A</td>
                          <td>{{ $stat->TotalCount ?? 'N/A' }}</td>
                          <td>{{ $stat->TotalPercentage ?? 'N/A' }}</td>
                          <td>N/A</td>
                          <td>N/A</td>
                          <td>N/A</td>
                          <td>N/A</td>
                        </tr>
                      @endforeach
                    @elseif(isset($genders) && $genders->count() > 0)
                      @foreach($genders as $stat)
                        <tr>
                          <td>{{ $file->school_year ?? 'Unknown' }}</td>
                          <td>N/A</td>
                          <td>N/A</td>
                          <td>{{ $stat->ProgramName ?? 'Unknown' }}</td>
                          <td>{{ $file->campus_name ?? 'Unknown' }}</td>
                          <td>N/A</td>
                          <td>N/A</td>
                          <td>N/A</td>
                          <td>N/A</td>
                          <td>{{ $stat->MaleCount ?? 'N/A' }}</td>
                          <td>{{ $stat->MalePercentage ?? 'N/A' }}</td>
                          <td>{{ $stat->FemaleCount ?? 'N/A' }}</td>
                          <td>{{ $stat->FemalePercentage ?? 'N/A' }}</td>
                        </tr>
                      @endforeach
                    @else
                      <tr>
                        <td colspan="13" class="text-center text-muted">No statistics data available</td>
                      </tr>
                    @endif
                  </tbody>
                </table>
          </div>
        </div>
        <div class="modal-footer">
          <a href="{{ url()->previous() }}" class="btn btn-secondary">Close</a>
        </div>
      </div>
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
