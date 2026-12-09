@if ($p->hasPages())
    <div class="ad-pager">
        <span>Halaman {{ $p->currentPage() }} dari {{ $p->lastPage() }}</span>
        <div class="ad-actions">
            <a href="{{ $p->previousPageUrl() }}" class="ad-btn soft {{ $p->onFirstPage() ? 'off' : '' }}">&laquo; Sebelumnya</a>
            <a href="{{ $p->nextPageUrl() }}" class="ad-btn soft {{ $p->hasMorePages() ? '' : 'off' }}">Berikutnya &raquo;</a>
        </div>
    </div>
@endif