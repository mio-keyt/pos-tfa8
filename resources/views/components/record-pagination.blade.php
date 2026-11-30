@props(['paginator'])
<div class="pagination-wrap">
    <p>Showing <strong>{{ $paginator->firstItem() ?? 0 }}–{{ $paginator->lastItem() ?? 0 }}</strong> of <strong>{{ $paginator->total() }}</strong> records</p>
    @if ($paginator->hasPages())
        <nav class="pagination-actions" aria-label="Record pagination">
            @if ($paginator->onFirstPage())
                <span class="btn btn-secondary btn-sm" aria-disabled="true"><x-icon name="chevron-left" />Previous</span>
            @else
                <a class="btn btn-secondary btn-sm" href="{{ $paginator->previousPageUrl() }}" rel="prev"><x-icon name="chevron-left" />Previous</a>
            @endif
            <span class="page-number">{{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}</span>
            @if ($paginator->hasMorePages())
                <a class="btn btn-secondary btn-sm" href="{{ $paginator->nextPageUrl() }}" rel="next">Next<x-icon name="chevron-right" /></a>
            @else
                <span class="btn btn-secondary btn-sm" aria-disabled="true">Next<x-icon name="chevron-right" /></span>
            @endif
        </nav>
    @endif
</div>
