<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Search Results - PUP Statistics Bulletin</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Alpine.js CDN -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        :root {
            --maroon: #800000;
            --maroon-light: #a03030;
            --gray-bg: #f9f9f9;
            --gray-text: #343a40;
            --gray-border: #dcdcdc;
            --hover-bg: #f2f2f2;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--gray-bg);
            color: var(--gray-text);
        }

        .bg-maroon {
            background-color: var(--maroon);
        }
        
        .text-maroon {
            color: var(--maroon);
        }
        
        .hover\:bg-maroon-light:hover {
            background-color: var(--maroon-light);
        }

        .border-maroon {
            border-color: var(--maroon);
        }

        /* Hide scrollbar but allow scrolling */
        html {
            scrollbar-width: none; /* Firefox */
            -ms-overflow-style: none; /* IE and Edge */
        }
        html::-webkit-scrollbar {
            display: none; /* Chrome, Safari, Opera */
        }
    </style>
</head>

<body class="flex flex-col min-h-screen overflow-x-hidden">

@include('partials.navbar')

<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Search Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between mb-4">
                <h1 class="text-3xl font-bold text-gray-900">Dataset Search Results</h1>
                <a href="{{ route('home') }}" 
                   class="flex items-center px-4 py-2 text-maroon border border-maroon rounded-lg hover:bg-maroon hover:text-white transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Back to Home
                </a>
            </div>
                @if($query)
                <p class="text-lg text-gray-600 mb-4">
                    Search results for: <span class="font-semibold text-maroon">"{{ $query }}"</span>
                </p>
                <p class="text-sm text-gray-500 mb-2">
                    Found {{ $results['total_count'] }} dataset(s) across all categories
                </p>
                <p class="text-xs text-gray-400">
                    Click "Analyze Dataset" to start analyzing the data with pre-selected variables
                </p>
            @else
                <p class="text-lg text-gray-600">Please enter a search term to find datasets.</p>
            @endif
            
            <!-- Search Again Bar -->
            <div class="mt-6">
                <form method="GET" action="{{ route('datasets.search') }}" class="max-w-md">
                    <div class="relative">
                        <input type="search" name="query" placeholder="Search again..." value="{{ $query }}"
                            class="px-4 py-2 bg-white border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-maroon w-full pr-12" />
                        <button type="submit" class="absolute inset-y-0 right-0 flex items-center pr-3">
                            <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <circle cx="11" cy="11" r="8" />
                                <line x1="21" y1="21" x2="16.65" y2="16.65" stroke-linecap="round" />
                            </svg>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        @if($query && $results['total_count'] > 0)
            <!-- Info Banner -->
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                <div class="flex items-start">
                    <svg class="w-5 h-5 text-blue-500 mt-0.5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <div>
                        <h4 class="text-sm font-semibold text-blue-900 mb-1">Ready to Analyze</h4>
                        <p class="text-xs text-blue-700">Each result represents a dataset uploaded to the system. Click "Analyze Dataset" to jump directly to the variable selection page with your chosen dataset pre-loaded.</p>
                    </div>
                </div>
            </div>

            <!-- Results by Category -->
            <div class="grid gap-8">
                
                <!-- Enrollment Results -->
                @if(count($results['enrollment']) > 0)
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <div class="flex items-center mb-4">
                        <div class="w-10 h-10 bg-maroon rounded-full flex items-center justify-center mr-3">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 7v-6m0 0l-9-5m9 5l9-5"/>
                            </svg>
                        </div>
                        <h2 class="text-xl font-bold text-gray-900">
                            Enrollment Data ({{ count($results['enrollment']) }} dataset{{ count($results['enrollment']) !== 1 ? 's' : '' }})
                        </h2>
                    </div>
                    <div class="grid gap-4">
                        @foreach($results['enrollment'] as $item)
                        <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow cursor-pointer">
                            <div class="flex justify-between items-start">
                                <div class="flex-1">
                                    <h3 class="font-semibold text-gray-900 mb-2">{{ $item->title }}</h3>
                                    <p class="text-gray-600 text-sm mb-2">{{ $item->description }}</p>
                                    <div class="flex items-center text-sm text-gray-500">
                                        <span class="mr-4">📊 Total Enrolled: {{ number_format($item->total_count) }}</span>
                                        @if($item->file_name)
                                            <span>📄 {{ $item->file_name }}</span>
                                        @endif
                                    </div>
                                </div>
                                <a href="{{ $item->url }}" 
                                   class="ml-4 px-4 py-2 bg-maroon text-white rounded-md hover:bg-maroon-light transition-colors">
                                    Analyze Dataset
                                </a>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Graduation Results -->
                @if(count($results['graduation']) > 0)
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <div class="flex items-center mb-4">
                        <div class="w-10 h-10 bg-maroon rounded-full flex items-center justify-center mr-3">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 01-8 0M12 14v7m-7-7a7 7 0 0114 0v7H5v-7z"/>
                            </svg>
                        </div>
                        <h2 class="text-xl font-bold text-gray-900">
                            Graduation Data ({{ count($results['graduation']) }} dataset{{ count($results['graduation']) !== 1 ? 's' : '' }})
                        </h2>
                    </div>
                    <div class="grid gap-4">
                        @foreach($results['graduation'] as $item)
                        <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow">
                            <div class="flex justify-between items-start">
                                <div class="flex-1">
                                    <h3 class="font-semibold text-gray-900 mb-2">{{ $item->title }}</h3>
                                    <p class="text-gray-600 text-sm mb-2">{{ $item->description }}</p>
                                    <div class="flex items-center text-sm text-gray-500">
                                        <span class="mr-4">🎓 Total Graduates: {{ number_format($item->total_count) }}</span>
                                        @if($item->file_name)
                                            <span>� {{ $item->file_name }}</span>
                                        @endif
                                    </div>
                                </div>
                                <a href="{{ $item->url }}" 
                                   class="ml-4 px-4 py-2 bg-maroon text-white rounded-md hover:bg-maroon-light transition-colors">
                                    Analyze Dataset
                                </a>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Gender Results -->
                @if(count($results['gender']) > 0)
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <div class="flex items-center mb-4">
                        <div class="w-10 h-10 bg-maroon rounded-full flex items-center justify-center mr-3">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c1.657 0 3-1.343 3-3S13.657 5 12 5s-3 1.343-3 3 1.343 3 3 3zm0 2c-2.21 0-4 1.79-4 4v1h8v-1c0-2.21-1.79-4-4-4z"/>
                            </svg>
                        </div>
                        <h2 class="text-xl font-bold text-gray-900">
                            Gender Data ({{ count($results['gender']) }} dataset{{ count($results['gender']) !== 1 ? 's' : '' }})
                        </h2>
                    </div>
                    <div class="grid gap-4">
                        @foreach($results['gender'] as $item)
                        <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow">
                            <div class="flex justify-between items-start">
                                <div class="flex-1">
                                    <h3 class="font-semibold text-gray-900 mb-2">{{ $item->title }}</h3>
                                    <p class="text-gray-600 text-sm mb-2">{{ $item->description }}</p>
                                    <div class="flex items-center text-sm text-gray-500">
                                        <span class="mr-4">👨 Male: {{ number_format($item->total_male) }}</span>
                                        <span class="mr-4">👩 Female: {{ number_format($item->total_female) }}</span>
                                        @if($item->file_name)
                                            <span>� {{ $item->file_name }}</span>
                                        @endif
                                    </div>
                                </div>
                                <a href="{{ $item->url }}" 
                                   class="ml-4 px-4 py-2 bg-maroon text-white rounded-md hover:bg-maroon-light transition-colors">
                                    Analyze Dataset
                                </a>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

            </div>
        @elseif($query)
            <!-- No Results -->
            <div class="bg-white rounded-lg shadow p-8 text-center">
                <svg class="w-16 h-16 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">No datasets found</h3>
                <p class="text-gray-600 mb-6">
                    We couldn't find any datasets matching "{{ $query }}". Try searching for:
                </p>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 max-w-2xl mx-auto">
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h4 class="font-semibold text-gray-900 mb-2">Academic Year</h4>
                        <p class="text-sm text-gray-600">e.g., "2023-2024", "2022"</p>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h4 class="font-semibold text-gray-900 mb-2">Campus</h4>
                        <p class="text-sm text-gray-600">e.g., "Main", "Sta. Mesa"</p>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h4 class="font-semibold text-gray-900 mb-2">Program</h4>
                        <p class="text-sm text-gray-600">e.g., "Engineering", "Business"</p>
                    </div>
                </div>
            </div>
        @endif

        <!-- Quick Links -->
        <div class="mt-12 bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Browse Data Categories</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <a href="{{ url('/enrollmentdata') }}" 
                   class="flex items-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                    <div class="w-10 h-10 bg-maroon rounded-full flex items-center justify-center mr-3">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 7v-6m0 0l-9-5m9 5l9-5"/>
                        </svg>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-900">Enrollment Data</h4>
                        <p class="text-sm text-gray-600">Student enrollment statistics</p>
                    </div>
                </a>
                <a href="{{ url('/graduationdata') }}" 
                   class="flex items-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                    <div class="w-10 h-10 bg-maroon rounded-full flex items-center justify-center mr-3">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 01-8 0M12 14v7m-7-7a7 7 0 0114 0v7H5v-7z"/>
                        </svg>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-900">Graduation Data</h4>
                        <p class="text-sm text-gray-600">Graduate statistics and trends</p>
                    </div>
                </a>
                <a href="{{ url('/genderdata') }}" 
                   class="flex items-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                    <div class="w-10 h-10 bg-maroon rounded-full flex items-center justify-center mr-3">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c1.657 0 3-1.343 3-3S13.657 5 12 5s-3 1.343-3 3 1.343 3 3 3zm0 2c-2.21 0-4 1.79-4 4v1h8v-1c0-2.21-1.79-4-4-4z"/>
                        </svg>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-900">Gender Data</h4>
                        <p class="text-sm text-gray-600">Gender distribution analysis</p>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>

@include('partials.footer')

</body>
</html>