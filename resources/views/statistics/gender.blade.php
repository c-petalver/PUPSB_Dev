@extends('layouts.webhead')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h2 class="text-2xl font-bold mb-4">Gender Distribution Statistics</h2>
    
    <!-- Overall Gender Distribution Card -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <h3 class="text-xl font-semibold mb-4">Overall Distribution</h3>
        <div class="grid grid-cols-2 gap-4 text-center">
            <div class="p-4 bg-blue-100 rounded-lg">
                <p class="text-lg font-bold text-blue-800">Male Students</p>
                <p class="text-3xl font-bold text-blue-900">{{ number_format($maleCount ?? 0) }}</p>
                <p class="text-blue-600">{{ number_format($malePercentage ?? 0, 1) }}%</p>
            </div>
            <div class="p-4 bg-pink-100 rounded-lg">
                <p class="text-lg font-bold text-pink-800">Female Students</p>
                <p class="text-3xl font-bold text-pink-900">{{ number_format($femaleCount ?? 0) }}</p>
                <p class="text-pink-600">{{ number_format($femalePercentage ?? 0, 1) }}%</p>
            </div>
        </div>
    </div>

    <!-- Detailed Statistics Table -->
    <div class="overflow-x-auto bg-white rounded-lg shadow">
        <table class="min-w-full table-auto">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Year</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Program</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Male</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Female</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($genderData ?? [] as $item)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">{{ $item->year ?? '' }}</td>
                        <td class="px-6 py-4">{{ $item->program ?? '' }}</td>
                        <td class="px-6 py-4">{{ number_format($item->male_count ?? 0) }}</td>
                        <td class="px-6 py-4">{{ number_format($item->female_count ?? 0) }}</td>
                        <td class="px-6 py-4">{{ number_format(($item->male_count ?? 0) + ($item->female_count ?? 0)) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-4 text-center text-gray-500">No data available</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection