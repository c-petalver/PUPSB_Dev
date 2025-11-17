@if ($paginator->hasPages())
    <nav>
        <ul class="pagination">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <li class="page-item disabled">
                    <span class="page-link">‹</span>
                </li>
            @else
                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev">‹</a>
                </li>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($elements as $element)
                {{-- "Three Dots" Separator --}}
                @if (is_string($element))
                    <li class="page-item">
                        <span class="page-link go-to-page-ellipsis" style="cursor:pointer;" onclick="showGoToPageInput(this)">{{ $element }}</span>
                        <span class="go-to-page-input-wrapper" style="display:none; position:absolute; z-index:10;">
                            <input type="number" min="1" max="{{ $paginator->lastPage() }}" class="form-control form-control-sm go-to-page-input" style="width:70px; display:inline-block;" placeholder="Page" />
                            <button type="button" class="btn btn-primary btn-sm go-to-page-btn" onclick="goToPage(this, '{{ $paginator->lastPage() }}')">Go</button>
                        </span>
                    </li>
                @endif

                {{-- Array Of Links --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li class="page-item active"><span class="page-link">{{ $page }}</span></li>
                        @else
                            <li class="page-item"><a class="page-link" href="{{ $url }}">{{ $page }}</a></li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->nextPageUrl() }}" rel="next">›</a>
                </li>
            @else
                <li class="page-item disabled">
                    <span class="page-link">›</span>
                </li>
            @endif
        </ul>
    </nav>
@endif
<script>
function showGoToPageInput(ellipsisSpan) {
    // Hide any other open input
    document.querySelectorAll('.go-to-page-input-wrapper').forEach(function(el) { el.style.display = 'none'; });
    var wrapper = ellipsisSpan.parentElement.querySelector('.go-to-page-input-wrapper');
    if (wrapper) {
        wrapper.style.display = 'inline-block';
        var input = wrapper.querySelector('.go-to-page-input');
        input.focus();
    }
}

function goToPage(btn, lastPage) {
    var input = btn.parentElement.querySelector('.go-to-page-input');
    var page = parseInt(input.value);
    if (!page || page < 1 || page > lastPage) return;
    // Build URL with current query params, replacing page
    var url = new URL(window.location.href);
    url.searchParams.set('page', page);
    window.location.href = url.toString();
}

// Optional: Hide input when clicking outside
document.addEventListener('click', function(e) {
    if (!e.target.classList.contains('go-to-page-ellipsis') && !e.target.classList.contains('go-to-page-input') && !e.target.classList.contains('go-to-page-btn')) {
        document.querySelectorAll('.go-to-page-input-wrapper').forEach(function(el) { el.style.display = 'none'; });
    }
});
</script>
