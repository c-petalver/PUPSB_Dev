{{-- resources/views/statistics/edit_modal.blade.php --}}
<div class="modal fade" id="dynamicEditModal" tabindex="-1" aria-labelledby="dynamicEditModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-scrollable modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="dynamicEditModalLabel">Edit File Data – {{ $file->file_name }}</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <form id="dynamicEditForm" method="POST" action="{{ route('statistics.update', $file->upload_id) }}">
        @csrf
        @method('PUT')

        <div class="modal-body">
          <div class="mb-3">
            <label for="dynamicModalFileName" class="form-label">File Name</label>
            <input 
              type="text" 
              id="dynamicModalFileName" 
              name="file_name" 
              value="{{ $file->file_name }}" 
              class="form-control"
            >
          </div>

          <div class="table-responsive mb-3">
            <table class="table table-bordered">
              <thead class="table-light">
                <tr>
                  <th>School Year</th>
                  <th>Year Level</th>
                  <th>Degree</th>
                  <th>Program</th>
                  <th>Campus</th>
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
                @forelse($statistics as $rowIndex => $row)
                <tr>
                  {{-- School Year Dropdown --}}
                  <td>
                    <select name="data[{{ $rowIndex }}][school_year_id]" class="form-control border-0 p-0">
                      @foreach($school_years as $sy)
                        <option value="{{ $sy->school_year_id }}" {{ (isset($row['school_year_id']) && $row['school_year_id'] == $sy->school_year_id) ? 'selected' : '' }}>
                          {{ $sy->school_year }}
                        </option>
                      @endforeach
                    </select>
                  </td>

                  {{-- Year Level Dropdown --}}
                  <td>
                    <select name="data[{{ $rowIndex }}][year_level_id]" class="form-control border-0 p-0">
                      @foreach($year_levels as $yl)
                        <option value="{{ $yl->year_level_id }}" {{ (isset($row['year_level_id']) && $row['year_level_id'] == $yl->year_level_id) ? 'selected' : '' }}>
                          {{ $yl->year_level }}
                        </option>
                      @endforeach
                    </select>
                  </td>

                  {{-- Degree Dropdown --}}
                  <td>
                    <select name="data[{{ $rowIndex }}][degree_id]" class="form-control border-0 p-0">
                      @foreach($degrees as $deg)
                        <option value="{{ $deg->degree_id }}" {{ (isset($row['degree_id']) && $row['degree_id'] == $deg->degree_id) ? 'selected' : '' }}>
                          {{ $deg->degree_name }}
                        </option>
                      @endforeach
                    </select>
                  </td>

                  {{-- Program Dropdown --}}
                  <td>
                    <select name="data[{{ $rowIndex }}][program_id]" class="form-control border-0 p-0">
                      @foreach($programs as $prog)
                        <option value="{{ $prog->program_id }}" {{ (isset($row['program_id']) && $row['program_id'] == $prog->program_id) ? 'selected' : '' }}>
                          {{ $prog->program_name }}
                        </option>
                      @endforeach
                    </select>
                  </td>

                  {{-- Campus Dropdown --}}
                  <td>
                    <select name="data[{{ $rowIndex }}][campus_id]" class="form-control border-0 p-0">
                      @foreach($campuses as $camp)
                        <option value="{{ $camp->campus_id }}" {{ (isset($row['campus_id']) && $row['campus_id'] == $camp->campus_id) ? 'selected' : '' }}>
                          {{ $camp->campus_name }}
                        </option>
                      @endforeach
                    </select>
                  </td>

                  {{-- Other Fields --}}
                  <td>
                    <input type="text" name="data[{{ $rowIndex }}][enrollment_count]" value="{{ $row['enrollment_count'] }}" class="form-control border-0 p-0">
                  </td>
                  <td>
                    <input type="text" name="data[{{ $rowIndex }}][enrollment_percentage]" value="{{ $row['enrollment_percentage'] }}" class="form-control border-0 p-0">
                  </td>
                  <td>
                    <input type="text" name="data[{{ $rowIndex }}][graduate_count]" value="{{ $row['graduate_count'] }}" class="form-control border-0 p-0">
                  </td>
                  <td>
                    <input type="text" name="data[{{ $rowIndex }}][graduate_percentage]" value="{{ $row['graduate_percentage'] }}" class="form-control border-0 p-0">
                  </td>
                  <td>
                    <input type="text" name="data[{{ $rowIndex }}][male_count]" value="{{ $row['male_count'] }}" class="form-control border-0 p-0">
                  </td>
                  <td>
                    <input type="text" name="data[{{ $rowIndex }}][male_percentage]" value="{{ $row['male_percentage'] }}" class="form-control border-0 p-0">
                  </td>
                  <td>
                    <input type="text" name="data[{{ $rowIndex }}][female_count]" value="{{ $row['female_count'] }}" class="form-control border-0 p-0">
                  </td>
                  <td>
                    <input type="text" name="data[{{ $rowIndex }}][female_percentage]" value="{{ $row['female_percentage'] }}" class="form-control border-0 p-0">
                  </td>
                </tr>
                @empty
                <tr>
                  <td colspan="13" class="text-center">No data available.</td>
                </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div> {{-- /.modal-body --}}

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary">Save Changes</button>
        </div>
      </form>
    </div>
  </div>
</div>
