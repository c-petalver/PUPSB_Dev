@extends('layouts.header')

@section('content')
<div class="container mt-5">
    <h2>Uploaded Data</h2>
    <table class="table table-bordered">
        <thead>
            <tr>
                @foreach ($data[0][0] as $header)
                    <th>{{ $header }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach ($data[0] as $key => $row)
                @if ($key > 0) <!-- Skip header row -->
                    <tr>
                        @foreach ($row as $cell)
                            <td>{{ $cell }}</td>
                        @endforeach
                    </tr>
                @endif
            @endforeach
        </tbody>
    </table>
</div>
@endsection
