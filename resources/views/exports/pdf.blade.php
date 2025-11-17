<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>{{ $upload->file_name }}</title>
  <style>
    table { width: 100%; border-collapse: collapse; font-size: 12px; }
    th, td { border: 1px solid #333; padding: 4px; text-align: center; }
    th { background: #eee; }
  </style>
</head>
<body>
  <h2>{{ $upload->file_name }}</h2>
  <p>Uploaded: {{ $upload->upload_date }}</p>
  <table>
    <thead>
      <tr>
        <th>School Year</th><th>Year Level</th><th>Degree</th><th>Program</th>
        <th>Campus</th><th>Enrolled</th><th>Enroll %</th><th>Graduates</th>
        <th>Grad %</th><th>Male</th><th>Male %</th><th>Female</th><th>Female %</th>
      </tr>
    </thead>
    <tbody>
      @foreach($statistics as $s)
      <tr>
        <td>{{ $s->school_year_id }}</td><td>{{ $s->year_level_id }}</td>
        <td>{{ $s->degree_id }}</td><td>{{ $s->program_id }}</td>
        <td>{{ $s->campus_id }}</td><td>{{ $s->enrollment_count }}</td>
        <td>{{ $s->enrollment_percentage }}%</td><td>{{ $s->graduate_count }}</td>
        <td>{{ $s->graduate_percentage }}%</td><td>{{ $s->male_count }}</td>
        <td>{{ $s->male_percentage }}%</td><td>{{ $s->female_count }}</td>
        <td>{{ $s->female_percentage }}%</td>
      </tr>
      @endforeach
    </tbody>
  </table>
</body>
</html>
