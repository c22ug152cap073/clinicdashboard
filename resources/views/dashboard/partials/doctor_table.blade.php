<table class="table table-hover mb-0">
    <thead class="table-light">
        <tr>
            <th class="ps-4 py-3">Patient ID</th>
            <th class="py-3">Name & Visit Date</th>
            <th class="text-end pe-4 py-3">Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($history as $p)
            <tr class="align-middle">
                <td class="ps-4">
                    <span class="fw-bold text-primary">#{{ $p->patient_uid ?: $p->id }}</span>
                </td>
                <td>
                    <div class="fw-bold">{{ $p->name }}</div>
                    <div class="small text-muted">{{ $p->created_at->format('d M Y, h:i A') }}</div>
                </td>
                <td class="text-end pe-4">
                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('doctor.patient.show', $p->id) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                            View File
                        </a>
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="3" class="text-center py-5 text-muted">
                    No active records found.
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

{{-- Pagination Toolbar --}}
<div class="pag-toolbar">
    {{-- Items per page --}}
    <div class="pag-select">
        <span class="pag-label">Items per page:</span>
        <select name="per_page" id="perPageSelect">
            @foreach([5,10,15,25,50] as $pp)
                <option value="{{ $pp }}" @selected($history->perPage() == $pp)>{{ $pp }}</option>
            @endforeach
        </select>
    </div>

    {{-- Range display --}}
    <span class="pag-range">
        <strong>{{ $history->firstItem() ?? 0 }}</strong>
        –
        <strong>{{ $history->lastItem() ?? 0 }}</strong>
        of
        <strong>{{ $history->total() }}</strong>
    </span>

    {{-- Navigation buttons --}}
    <nav class="pag-nav" aria-label="Pagination">
        @if($history->onFirstPage())
            <span class="pag-btn disabled" title="First page">|&lt;</span>
        @else
            <a class="pag-btn ajax-pag-link" href="{{ $history->url(1) }}" title="First page">|&lt;</a>
        @endif

        @if($history->onFirstPage())
            <span class="pag-btn disabled" title="Previous">&lt;</span>
        @else
            <a class="pag-btn ajax-pag-link" href="{{ $history->previousPageUrl() }}" title="Previous">&lt;</a>
        @endif

        @if($history->hasMorePages())
            <a class="pag-btn ajax-pag-link" href="{{ $history->nextPageUrl() }}" title="Next">&gt;</a>
        @else
            <span class="pag-btn disabled" title="Next">&gt;</span>
        @endif

        @if($history->hasMorePages())
            <a class="pag-btn ajax-pag-link" href="{{ $history->url($history->lastPage()) }}" title="Last page">&gt;|</a>
        @else
            <span class="pag-btn disabled" title="Last page">&gt;|</span>
        @endif
    </nav>
</div>
