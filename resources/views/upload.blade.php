@extends('layouts.app')
@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Excel File</title>
    <!-- TailwindCSS for styling (optional) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
    <script src="{{ asset('js/upload.js') }}" defer></script>
    
</head>
<body class="bg-gray-100 p-10">
    <div class="max-w-xl mx-auto bg-white rounded-lg shadow-lg p-6">
        <h1 class="text-2xl font-bold mb-4">Upload Excel File</h1>
        <form id="add-branch-form" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div>
                <label for="excel_file" class="block text-sm font-medium text-gray-700">Select Excel File</label>
                <input
                    type="file"
                    name="excel_file"
                    id="excel_file"
                    class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer focus:outline-none"
                    required
                />
                @error('excel_file')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>
            <button
                type="submit"
                class="w-full bg-blue-500 text-white font-semibold py-2 px-4 rounded-lg hover:bg-blue-600"
            >
                Upload File
            </button>
        </form>
    </div>
</body>
</html>
@endsection