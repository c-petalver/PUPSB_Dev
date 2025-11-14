@props(['dataset'])

<tr class="selection-item">
    <td><input type="checkbox" class="dataset-checkbox" name="dataset_ids[]" value="{{ $dataset->upload_id }}"></td>
    <td>{{ $dataset->school_year ?? '-' }}</td>
    <td>{{ $dataset->semester_name ?? '-' }}</td>
    <td>{{ $dataset->campus_name ?? '-' }}</td>
    <td>{{ $dataset->file_name ?? 'DataWarehouse' }}</td>
</tr>
