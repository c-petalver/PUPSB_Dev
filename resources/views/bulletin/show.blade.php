{{-- Use the website layout, not the admin layout --}}
@extends('layouts.website')

@section('content')
<div class="container mx-auto px-4 py-8">
    @if($post)
        <h1 class="text-3xl font-bold mb-4">{{ $post->title }}</h1>
        
        <div class="mb-4 text-sm text-gray-600">
            Posted on {{ \Carbon\Carbon::parse($post->post_date)->format('F d, Y') }}
        </div>

        <div class="prose max-w-none mb-6">
            {!! $post->content !!}
        </div>

        @if($post->file_name)
            <div class="bg-gray-50 p-4 rounded-lg mt-4">
                <h3 class="text-lg font-semibold mb-2">Attachments</h3>
                <a href="{{ route('bulletin.posts.download', $post->file_name) }}" 
                   class="text-blue-600 hover:text-blue-800 flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    {{ $post->file_name }}
                </a>
            </div>
        @endif
    @else
        <div class="text-center text-gray-600">Post not found.</div>
    @endif
</div>
@endsection
