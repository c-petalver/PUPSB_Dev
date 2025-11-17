{{-- resources/views/statistics/modal_view.blade.php --}}
<!-- Modal Header -->
<div class="modal-header">
  <h5 class="modal-title" id="viewModalLabel">
    File Details: {{ $file->file_name }}
  </h5>
  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>

<!-- Modal Body -->
<div class="modal-body">
  <!-- File Information -->
  <div class="row mb-4">
    <div class="col-md-6">
      <h6 class="text-primary">📄 File Information</h6>
      <table class="table table-sm table-borderless">
        <tr><td><strong>File Name:</strong></td><td>{{ $file->file_name }}</td></tr>
        <tr><td><strong>File Type:</strong></td><td>{{ strtoupper($file->file_type) }}</td></tr>
        <tr><td><strong>File Size:</strong></td><td>{{ number_format($file->file_size / 1024, 2) }} KB</td></tr>
        <tr><td><strong>Upload Date:</strong></td><td>{{ \Carbon\Carbon::parse($file->upload_date)->format('F d, Y h:i A') }}</td></tr>
      </table>
    </div>
    <div class="col-md-6">
      <h6 class="text-primary">ℹ️ Import Details</h6>
      <table class="table table-sm table-borderless">
        <tr><td><strong>Uploaded by:</strong></td><td>{{ $file->uploader_name ?: 'N/A' }}</td></tr>
        <tr><td><strong>School Year:</strong></td><td>{{ $file->school_year ?: 'N/A' }}</td></tr>
        <tr><td><strong>Campus:</strong></td><td>{{ $file->campus_name ?: 'N/A' }}</td></tr>
        <tr><td><strong>Status:</strong></td><td>
          @if(isset($file->is_show) && $file->is_show)
            <span class="badge bg-success">Showing</span>
          @else
            <span class="badge bg-secondary">Hidden</span>
          @endif
        </td></tr>
      </table>
    </div>
  </div>

  <hr>

  @if(isset($isGraduateTemplate) && $isGraduateTemplate)
    <!-- Graduate Data -->
    <h6 class="text-primary">🎓 Program Graduate Data</h6>
    @if ($graduate->count() > 0)
      <div class="alert alert-info mb-3">
        <small>ℹ️ Showing <strong>{{ $graduate->count() }}</strong> program records from this file.</small>
      </div>
      <div class="table-responsive">
        <table class="table table-bordered table-hover">
          <thead class="table-dark">
            <tr>
              <th>Program</th>
              <th class="text-center">Graduate Count</th>
              <th class="text-center">Graduate Percentage</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($graduate as $graduateData)
              <tr>
                <td>
                  <strong>{{ $graduateData->ProgramName ?: 'Unknown Program' }}</strong>
                </td>
                <td class="text-center">
                  <span class="badge bg-primary fs-6">{{ number_format($graduateData->GraduateCount) }}</span>
                </td>
                <td class="text-center">
                  @if(isset($graduateData->GraduatePercentage))
                    @php
                      $value = $graduateData->GraduatePercentage;
                      $formatted = rtrim(rtrim(number_format($value, 2), '0'), '.');
                    @endphp
                    <span class="badge bg-info fs-6">{{ $formatted }}%</span>
                  @else
                    <span class="text-muted">-</span>
                  @endif
                </td>
              </tr>
            @endforeach
          </tbody>
          <tfoot>
            <tr class="table-secondary">
              <th>Total</th>
              <th class="text-center">
                <span class="badge bg-success fs-6">{{ number_format($graduate->sum('GraduateCount')) }}</span>
              </th>
              <th class="text-center">
                <span class="text-muted">-</span>
              </th>
            </tr>
          </tfoot>
        </table>
      </div>
    @else
      <div class="alert alert-warning">
        ⚠️ <strong>No graduate data available.</strong>
        @if($file->import_status !== 'completed')
          <br><small>This file may not have been processed yet, or the import failed.</small>
        @else
          <br><small>The file was processed but no graduate records were found.</small>
        @endif
      </div>
    @endif
  @elseif(isset($isGenderTemplate) && $isGenderTemplate)
    <!-- Gender Data -->
    <h6 class="text-primary">👥 Program Gender Distribution Data</h6>
    @if ($genders->count() > 0)
      <div class="alert alert-info mb-3">
        <small>ℹ️ Showing <strong>{{ $genders->count() }}</strong> program records from this file.</small>
      </div>
      
      <div class="table-responsive">
        <table class="table table-bordered table-hover">
          <thead class="table-dark">
            <tr>
              <th>Program</th>
              <th class="text-center">Male Count</th>
              <th class="text-center">Male Percent</th>
              <th class="text-center">Female Count</th>
              <th class="text-center">Female Percent</th>
              <th class="text-center">Grand Total</th>
              <th class="text-center">Grand Percent</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($genders as $gender)
              <tr>
                <td>
                  <strong>{{ $gender->program_name ?: 'Unknown Program' }}</strong>
                </td>
                <td class="text-center">
                  <span class="badge bg-primary fs-6">{{ number_format($gender->MaleCount) }}</span>
                </td>
                <td class="text-center">
                  @if($gender->MalePercentage)
                    @php
                      $value = $gender->MalePercentage;
                      // Format to show appropriate decimal places and remove trailing zeros
                      $formatted = rtrim(rtrim(number_format($value, 2), '0'), '.');
                    @endphp
                    <span class="badge bg-info fs-6">{{ $formatted }}%</span>
                  @else
                    <span class="text-muted">-</span>
                  @endif
                </td>
                <td class="text-center">
                  <span class="badge bg-primary fs-6">{{ number_format($gender->FemaleCount) }}</span>
                </td>
                <td class="text-center">
                  @if($gender->FemalePercentage)
                    @php
                      $value = $gender->FemalePercentage;
                      // Format to show appropriate decimal places and remove trailing zeros
                      $formatted = rtrim(rtrim(number_format($value, 2), '0'), '.');
                    @endphp
                    <span class="badge bg-info fs-6">{{ $formatted }}%</span>
                  @else
                    <span class="text-muted">-</span>
                  @endif
                </td>
                <td class="text-center">
                  @php
                    $grandTotal = (isset($gender->GrandTotal) ? $gender->GrandTotal : null) ?? ($gender->MaleCount + $gender->FemaleCount);
                  @endphp
                  <span class="badge bg-warning fs-6">{{ number_format($grandTotal) }}</span>
                </td>
                <td class="text-center">
                  @if(isset($gender->GrandPercentage) && $gender->GrandPercentage)
                    @php
                      $value = $gender->GrandPercentage;
                      // Format to show appropriate decimal places and remove trailing zeros
                      $formatted = rtrim(rtrim(number_format($value, 2), '0'), '.');
                    @endphp
                    <span class="badge bg-secondary fs-6">{{ $formatted }}%</span>
                  @else
                    <span class="badge bg-secondary fs-6">100%</span>
                  @endif
                </td>
              </tr>
            @endforeach
          </tbody>
          <tfoot class="table-secondary">
            <tr>
              <th>Total:</th>
              <th class="text-center">
                <span class="badge bg-success fs-6">{{ number_format($genders->sum('MaleCount')) }}</span>
              </th>
              <th class="text-center">
                <span class="text-muted">-</span>
              </th>
              <th class="text-center">
                <span class="badge bg-success fs-6">{{ number_format($genders->sum('FemaleCount')) }}</span>
              </th>
              <th class="text-center">
                <span class="text-muted">-</span>
              </th>
              <th class="text-center">
                @php
                  // Check if GrandTotal exists in collection and calculate appropriately
                  $totalGrand = 0;
                  foreach($genders as $gender) {
                    $totalGrand += (isset($gender->GrandTotal) ? $gender->GrandTotal : null) ?? ($gender->MaleCount + $gender->FemaleCount);
                  }
                @endphp
                <span class="badge bg-dark fs-6">{{ number_format($totalGrand) }}</span>
              </th>
              <th class="text-center">
                <span class="text-muted">-</span>
              </th>
            </tr>
          </tfoot>
        </table>
      </div>
    @else
      <div class="alert alert-warning">
        ⚠️ <strong>No gender data available.</strong>
        @if($file->import_status !== 'completed')
          <br><small>This file may not have been processed yet, or the import failed.</small>
        @else
          <br><small>The file was processed but no gender records were found.</small>
        @endif
      </div>
    @endif
  @else
    <!-- Enrollment Data -->
    <h6 class="text-primary">📊 Program Enrollment Data</h6>
    @if (isset($enrollments) && $enrollments->count() > 0)
      <div class="alert alert-info mb-3">
        <small>ℹ️ Showing <strong>{{ $enrollments->count() }}</strong> program records from this file.</small>
      </div>
      
      <div class="table-responsive">
        <table class="table table-bordered table-hover">
          <thead class="table-dark">
            <tr>
              <th>Program</th>
              <th class="text-center">Enrollment Count</th>
              <th class="text-center">Enrollment Percent</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($enrollments as $enrollment)
              <tr>
                <td>
                  <strong>{{ $enrollment->ProgramName ?: 'Unknown Program' }}</strong>
                </td>
                <td class="text-center">
                  <span class="badge bg-primary fs-6">{{ number_format($enrollment->EnrollmentCount) }}</span>
                </td>
                <td class="text-center">
                  @if($enrollment->EnrollmentPercentage)
                    @php
                      $value = $enrollment->EnrollmentPercentage;
                      // Format to show appropriate decimal places and remove trailing zeros
                      $formatted = rtrim(rtrim(number_format($value, 4), '0'), '.');
                    @endphp
                    <span class="badge bg-info fs-6">{{ $formatted }}</span>
                  @else
                    <span class="text-muted">-</span>
                  @endif
                </td>
              </tr>
            @endforeach
          </tbody>
          <tfoot class="table-secondary">
            <tr>
              <th>Total:</th>
              <th class="text-center">
                <span class="badge bg-success fs-6">{{ number_format($enrollments->sum('EnrollmentCount')) }}</span>
              </th>
              <th class="text-center">
                <span class="text-muted">-</span>
              </th>
            </tr>
          </tfoot>
        </table>
      </div>
    @else
      <div class="alert alert-warning">
        ⚠️ <strong>No enrollment data available.</strong>
        @if($file->import_status !== 'completed')
          <br><small>This file may not have been processed yet, or the import failed.</small>
        @else
          <br><small>The file was processed but no enrollment records were found.</small>
        @endif
      </div>
    @endif
  @endif
</div>

<!-- Modal Footer -->
<div class="modal-footer">
  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
    Close
  </button>
</div>