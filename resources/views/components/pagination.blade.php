@props(['paginator'])
@if($paginator->hasPages())
<nav class="pagination" aria-label="Навигация по страницам">
    @if(!$paginator->onFirstPage())<a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Предыдущая страница">←</a>@endif
    @for($page = max(1, $paginator->currentPage() - 2); $page <= min($paginator->lastPage(), $paginator->currentPage() + 2); $page++)
        @if($page === $paginator->currentPage())<span aria-current="page">{{ $page }}</span>@else<a href="{{ $paginator->url($page) }}">{{ $page }}</a>@endif
    @endfor
    @if($paginator->hasMorePages())<a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Следующая страница">→</a>@endif
</nav>
@endif
