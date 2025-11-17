@extends('layouts.webhead')
@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold text-gray-800 mb-4">All Bulletin Posts</h1>
    <div class="text-sm text-gray-600 mb-4">
        {{-- Optionally add breadcrumbs here --}}
    </div>
    @php
        $search = request('search');
        $filtered = $search
            ? $posts->filter(function($post) use ($search) {
                return stripos($post->title, $search) !== false || stripos(strip_tags($post->content), $search) !== false;
            })
            : $posts;
    @endphp
    <div>
        @forelse($filtered as $post)
            <div class="mb-8 pb-4 border-b border-gray-200">
                <div class="font-extrabold text-3xl text-black mb-2">{{ $post->title }}</div>
                <div class="flex items-center text-xs text-gray-500 mt-1 mb-2">
                    <svg class="w-4 h-4 mr-1 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <span>{{ \Carbon\Carbon::parse($post->post_date)->format('l, F d, Y') }}</span>
                </div>
                <div class="text-gray-700 text-sm mb-2">
                    {{ \Illuminate\Support\Str::limit(strip_tags($post->content), 180) }}
                </div>
                <a href="{{ route('bulletin.show', $post->post_id) }}" class="text-blue-700 text-xs font-semibold hover:underline">
                    Read More &raquo;
                </a>
            </div>
        @empty
            <div class="py-2 text-gray-500 text-center">No bulletin posts available.</div>
        @endforelse
    </div>
    <div class="mt-6">
        {{ $posts->links() }}
    </div>
</div>
@endsection
