@extends('layouts.webapp')

@section('content')
<div class="container mx-auto mt-8 px-4">
    <h2 class="text-xl font-bold text-red-800 mb-2">Latest Releases / Reports</h2>
    <div class="border-t-2 border-red-800 my-2"></div>
    <div class="max-h-80 overflow-y-auto bg-white p-4 rounded shadow-md custom-scroll" style="min-height:unset;">
        {{-- Only render the list and pagination, no <html> or <body> tags --}}

        <ul class="space-y-6">
            @forelse($posts as $post)
            <li>
                <div class="mb-1">
                    @if(!empty($post->image))
                        <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}" class="mb-2 max-h-40 rounded shadow">
                    @endif
                    <a href="{{ route('bulletin.show', $post->post_id) }}" class="text-maroon-800 font-bold hover:underline">
                        {{ $post->title }}
                    </a>
                </div>
                <div class="text-gray-700 mb-2">
                    {!! \Illuminate\Support\Str::limit($post->content, 120, '...') !!}
                </div>
                <p class="text-gray-500 text-sm mb-2">Posted: {{ \Carbon\Carbon::parse($post->post_date)->format('F d, Y') }}</p>
                <hr class="my-2 border-t-2 border-gray-300">
            </li>
            @empty
            <li>
                <span class="text-gray-500">No bulletin posts available.</span>
            </li>
            @endforelse
        </ul>
        <div class="mt-4">
            {{ $posts->links() }}
        </div>
    </div>
</div>
@endsection
