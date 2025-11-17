{{-- <style>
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
    margin: 0;
    padding: 30px 15px;
    background-color: var(--gray-bg);
    color: var(--gray-text);
  }

  .container {
    max-width: 1140px;
    margin: auto;
    background-color: white;
    padding: 30px 40px;
  }

  .banners {
    margin-bottom: 40px;
  }

  .banners h2 {
    font-size: 1.4rem;
    font-weight: 700;
    color: var(--maroon);
    border-bottom: 2px solid var(--maroon);
    margin-bottom: 20px;
    padding-bottom: 6px;
  }

  .banner-card {
    display: flex;
    background-color: white;
    border: 1px solid var(--gray-border);
    border-radius: 8px;
    overflow: hidden;
    margin-bottom: 20px;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
  }

  .banner-card img {
    width: 160px;
    height: 160px;
    object-fit: contain;
    background-color: #eee;
  }

  .banner-content {
    padding: 20px;
    flex: 1;
  }

  .banner-content h5 {
    font-size: 1.1rem;
    font-weight: bold;
    color: var(--maroon);
    margin-bottom: 8px;
  }

  .banner-content h5 a {
    color: var(--maroon);
    text-decoration: none;
  }

  .banner-content h5 a:hover {
    text-decoration: underline;
  }

  .banner-content p {
    margin: 0 0 6px;
    color: var(--gray-text);
  }

  .banner-date {
    font-size: 0.85rem;
    color: #666;
  }

  .view-more {
    text-align: right;
    margin-top: 10px;
  }

  .view-more a {
    font-weight: bold;
    color: var(--maroon);
    text-decoration: none;
  }

  .view-more a:hover {
    text-decoration: underline;
  }

  @media (max-width: 768px) {
    .banner-card {
      flex-direction: column;
    }

    .banner-card img {
      width: 100%;
      height: auto;
    }
  }
</style>

<div class="container banners">
  <h2>Latest Releases / Reports</h2>

  @php $count = 0; @endphp
  @forelse($posts as $post)
    @if($count < 5)
    <div class="banner-card">
      <!-- Static or dynamic image: Replace with actual if available -->
      <img src="https://via.placeholder.com/160x160?text=Report" alt="Report Banner" />

      <div class="banner-content">
        <h5>
          @if($post->is_published)
            <a href="{{ route('bulletin.show', $post->post_id) }}">{{ $post->title }}</a>
          @else
            {{ $post->title }}
          @endif
        </h5>
        <p>{!! \Illuminate\Support\Str::limit($post->content, 120, '...') !!}</p>
        <p class="banner-date">Posted: {{ \Carbon\Carbon::parse($post->post_date)->format('F d, Y') }}</p>
      </div>
    </div>
    @php $count++; @endphp
    @endif
  @empty
    <p>No bulletin posts available.</p>
  @endforelse

  <div class="view-more">
    <a href="{{ route('bulletin.all') }}">View More &rarr;</a>
  </div>
</div> --}}
