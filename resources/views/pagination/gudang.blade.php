@if ($paginator->total() > 0)
<div class="pager">
    <span>Menampilkan {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} dari {{ $paginator->total() }} data</span>
    <div>
        <a class="btn sec {{ $paginator->onFirstPage() ? 'dis' : '' }}" href="{{ $paginator->previousPageUrl() ?? '#' }}" rel="prev">Sebelumnya</a>
        <span>Hal. {{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}</span>
        <a class="btn sec {{ $paginator->hasMorePages() ? '' : 'dis' }}" href="{{ $paginator->nextPageUrl() ?? '#' }}" rel="next">Berikutnya</a>
    </div>
</div>
@endif
