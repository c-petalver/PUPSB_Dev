@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="bg-white rounded-lg shadow-lg p-6">
        <h2 class="text-2xl font-bold mb-6">Statistics Data Upload</h2>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                <span class="block sm:inline">{{ session('error') }}</span>
            </div>
        @endif

        <form action="{{ route('admin.upload.process') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="type">
                    Data Type
                </label>
                <select name="type" id="type" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                    <option value="">Select Type</option>
                    <option value="enrollment">Enrollment Data</option>
                    <option value="graduation">Graduation Data</option>
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="excel_file">
                    Excel File
                </label>
                <input type="file" 
                       name="excel_file" 
                       id="excel_file" 
                       accept=".xlsx,.xls,.csv"
                       class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                       required>
                <p class="text-gray-600 text-xs italic mt-1">Accepted formats: .xlsx, .xls, .csv</p>
            </div>

            <div class="flex items-center justify-between">
                <button type="submit" class="bg-maroon-600 hover:bg-maroon-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                    Upload and Process
                </button>
            </div>
        </form>
    </div>

    <!-- Processing Status -->
    <div id="processing-status" class="mt-8 hidden">
        <div class="bg-blue-100 border-l-4 border-blue-500 text-blue-700 p-4" role="alert">
            <p class="font-bold">Processing</p>
            <p>Your file is being processed. Please wait...</p>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.querySelector('form').addEventListener('submit', function() {
    document.getElementById('processing-status').classList.remove('hidden');
});
</script>
@endpush
@endsection
