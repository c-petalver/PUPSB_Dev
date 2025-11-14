@extends('layouts.webapp')

@section('content')
<div class="container mx-auto mt-8 px-4">
    <h2 class="text-2xl font-bold text-red-800 mb-4">All Bulletin Posts</h2>
    <div class="border-t-2 border-red-800 my-2"></div>
    <div class="bg-white p-4 rounded shadow-md">
        <ul class="space-y-6">
            @forelse($posts as $post)
            <li>
                <div class="mb-1">
                    @if($post->is_published)
                        <a href="{{ route('bulletin.show', $post->post_id) }}" class="text-maroon-800 font-bold hover:underline">
                            {{ $post->title }}
                        </a>
                    @else
                        <span class="text-maroon-800 font-bold">{{ $post->title }}</span>
                    @endif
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
