@extends('layouts.app')

@section('content')
<div class="container" style="padding-bottom: 150px;">
    <h1>File Maintenance</h1>

    @if(session('success'))
        <div style="color: green; margin-bottom: 20px;">{{ session('success') }}</div>
    @elseif(session('error'))
        <div style="color: red; margin-bottom: 20px;">{{ session('error') }}</div>
    @endif

    <a href="{{ route('statistics.upload') }}" style="display: inline-block; margin-bottom: 20px;">
        Upload New File
    </a>

    <form id="filesForm">
        @csrf
        <table border="1" cellpadding="8" cellspacing="0" style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr>
                    <th style="width: 5%; text-align: center;">
                        <input type="checkbox" id="select_all">
                    </th>
                    <th style="width: 45%;">File Name</th>
                    <th style="width: 20%;">Status</th>
                    <th style="width: 30%; text-align: center;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($files as $fileItem)
                <tr>
                    <td style="text-align: center;">
                        <input type="checkbox" name="file_ids[]" value="{{ $fileItem->upload_id }}">
                    </td>
                    <td>{{ $fileItem->file_name }}</td>
                    <td>{{ $fileItem->approved ? 'Approved' : 'Pending' }}</td>
                    <td style="text-align: center;">
                        <!-- View button -->
                        <a href="{{ route('statistics.show', $fileItem->upload_id) }}"
                           style="background:#ccc; padding:5px 10px; text-decoration:none; margin-right:5px;">
                            View
                        </a>

                        <!-- Edit button triggers modal -->
                        @if(!$fileItem->approved)
                            <button type="button"
                                    class="edit-button"
                                    data-id="{{ $fileItem->upload_id }}"
                                    data-name="{{ $fileItem->file_name }}"
                                    style="background:yellow; padding:5px 10px; margin-right:5px; border:none; cursor:pointer;">
                                Edit
                            </button>
                        @else
                            <button type="button"
                                    disabled
                                    title="Cannot edit approved file"
                                    style="background:#eee; padding:5px 10px; margin-right:5px; border:none; color:#888;">
                                Edit
                            </button>
                        @endif

                        <!-- Delete and Approve/Decline buttons (unchanged) -->
                        <form action="{{ route('statistics.destroy', $fileItem->upload_id) }}"
                              method="POST"
                              style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    style="background:red; color:#fff; padding:5px 10px; border:none; margin-right:5px;"
                                    onclick="return confirm('Delete this file?')">
                                Delete
                            </button>
                        </form>

                        @if(!$fileItem->approved)
                            <form action="{{ route('statistics.approve', $fileItem->upload_id) }}"
                                  method="POST" style="display:inline-block;">
                                @csrf
                                <button type="submit"
                                        style="background:green; color:#fff; padding:5px 10px; border:none;">
                                    Approve
                                </button>
                            </form>
                        @else
                            <form action="{{ route('statistics.decline', $fileItem->upload_id) }}"
                                  method="POST" style="display:inline-block;">
                                @csrf
                                <button type="submit"
                                        style="background:red; color:#fff; padding:5px 10px; border:none;">
                                    Decline
                                </button>
                            </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" style="text-align: center;">No files uploaded yet.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </form>
</div>

<!-- EDIT MODAL -->
<div id="editModal" style="display:none; position:fixed; top:0; left:0;
     width:100%; height:100%; background:rgba(0,0,0,0.5);">
  <div style="background:#fff; width:90%; max-width:800px; margin:60px auto; padding:20px; position:relative;">
    <span id="editModalClose"
          style="position:absolute; top:10px; right:15px; font-size:24px; cursor:pointer;">
      &times;
    </span>
    <h2>Edit File Data</h2>

    <form id="editForm" method="POST" action="">
      @csrf
      @method('PUT')

      <div style="margin-bottom:1rem;">
        <label for="modal_file_name" style="display:block; font-weight:bold;">File Name</label>
        <input type="text" id="modal_file_name" name="file_name"
               style="width:100%; padding:8px; border:1px solid #ccc;">
      </div>

      <!-- Table for Excel data editing -->
      <div style="overflow-x:auto; margin-bottom:1rem;">
      <table border="1" cellpadding="8" cellspacing="0" style="width:100%; border-collapse: collapse;">
        <thead>
          <tr>
            @if(isset($excelData[0]) && count($excelData[0]) > 0)
              @foreach($excelData[0][0] as $headerKey => $headerValue)
                <th>{{ $headerKey }}</th>
              @endforeach
            @endif
          </tr>
        </thead>
        <tbody>
          @if(isset($excelData[0]))
            @foreach($excelData[0] as $rowIndex => $row)
              <tr>
                @foreach($row as $colIndex => $cell)
                  <td>
                    <input type="text"
                           name="data[{{ $rowIndex }}][{{ $colIndex }}]"
                           value="{{ $cell }}"
                           style="width:100%; border:0;">
                  </td>
                @endforeach
              </tr>
            @endforeach
          @else
              <tr><td colspan="100%">No data available.</td></tr>
          @endif
        </tbody>
      </table>
      </div>

      <div>
        <button type="submit"
                style="background:#007bff; color:#fff; padding:8px 16px; border:none;">
          Save Changes
        </button>
        <button type="button" id="editModalCancel"
                style="margin-left:1rem; background:none; border:none; color:#007bff; cursor:pointer;">
          Cancel
        </button>
      </div>
    </form>
  </div>
</div>

<script>
  // Open modal when Edit clicked
  document.querySelectorAll('.edit-button').forEach(btn => {
    btn.addEventListener('click', () => {
      const id   = btn.dataset.id;
      const name = btn.dataset.name;
      const form = document.getElementById('editForm');

      // Set the form action to point to the update route for the file
      form.action = '/statistics/' + id;
      document.getElementById('modal_file_name').value = name;
      document.getElementById('editModal').style.display = 'block';
    });
  });

  // Close modal handlers
  document.getElementById('editModalClose').addEventListener('click', () => {
    document.getElementById('editModal').style.display = 'none';
  });
  document.getElementById('editModalCancel').addEventListener('click', () => {
    document.getElementById('editModal').style.display = 'none';
  });
  window.addEventListener('click', e => {
    if (e.target.id === 'editModal') {
      document.getElementById('editModal').style.display = 'none';
    }
  });
</script>
@endsection
