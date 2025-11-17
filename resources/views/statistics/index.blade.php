{{-- resources/views/index.blade.php --}}
@extends('layouts.webapp')

@section('content')
<div class="container mx-auto px-4 py-20">

  <!-- Statistics Section -->
  @include('partials.stats')
  
  <!-- Announcements Section -->
  @if(isset($posts))
      <div id="announcements-section">
          @include('partials.announcements', ['posts' => $posts])
      </div>
  @endif
</div>
@endsection

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', () => {
    const cards = document.querySelectorAll('.glass-card');
    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        entry.target.classList.toggle('show', entry.isIntersecting);
      });
    }, { threshold: 0.3 });
    cards.forEach(card => observer.observe(card));
  });
</script>
@endpush
