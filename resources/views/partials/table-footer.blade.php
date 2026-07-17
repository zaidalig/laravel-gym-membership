@php
    /** @var \Illuminate\Pagination\LengthAwarePaginator $paginator */
@endphp
<div class="card-footer pagination-wrap bg-white d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
    <div class="small text-muted">
        Showing {{ $paginator->firstItem() ?? 0 }}–{{ $paginator->lastItem() ?? 0 }} of {{ $paginator->total() }}
    </div>
    {{ $paginator->onEachSide(1)->links() }}
</div>
