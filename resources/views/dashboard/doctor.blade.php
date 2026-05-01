@extends('layouts.admin')

@section('title', 'Doctor Portal — ClinicDash')

@section('content')
<style>
    .section-title-modern {
        font-size: 0.75rem;
        font-weight: 800;
        color: #0ea5e9;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    .section-title-modern::after {
        content: '';
        flex: 1;
        height: 1px;
        background: #bae6fd;
    }
    .table-card-modern {
        background: #fff;
        border: 1px solid #bae6fd;
        border-radius: 24px;
        overflow: hidden;
        box-shadow: 0 4px 6px -1px rgba(14, 165, 233, 0.06);
    }
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold m-0">Doctor Portal</h2>
        <p class="text-muted m-0">Welcome back, Dr. {{ $user->name }}. You have <strong>{{ count($patients) }}</strong> patients to review.</p>
    </div>
</div>

<div class="section-title-modern">
    <i class="bi bi-funnel"></i> Queue Filters
</div>

<div class="filter-bar-modern mb-4 p-3 bg-white border rounded-4 shadow-sm">
    <form method="GET" action="{{ route('doctor.dashboard') }}">
        <div class="row g-3 align-items-end">
            <div class="col-md-6">
                <label class="form-label-modern mb-1">Search Patient</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control border-start-0 ps-0" placeholder="Name, phone or symptom..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-3">
                <label class="form-label-modern mb-1">Review Status</label>
                <select name="status" class="form-select bg-light">
                    <option value="">All Records</option>
                    <option value="pending" @selected(request('status') === 'pending')>Pending Review</option>
                    <option value="completed" @selected(request('status') === 'completed')>Completed</option>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary w-100 fw-bold rounded-pill" style="height: 40px; background: linear-gradient(135deg, #0ea5e9, #38bdf8); border: none;">
                    Apply Filters
                </button>
            </div>
        </div>
    </form>
</div>

<div class="section-title-modern">
    <i class="bi bi-journal-medical"></i> Patient Queue
</div>

<div class="table-card-modern">
    <table class="table table-hover mb-0">
        <thead class="table-light">
            <tr>
                <th class="ps-4 py-3">Patient ID</th>
                <th class="py-3">Name & Visit Date</th>
                <th class="py-3">Status</th>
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
                    <td>
                        @if($p->is_completed)
                            <span class="badge rounded-pill bg-success-subtle text-success px-3">Completed</span>
                        @else
                            <span class="badge rounded-pill bg-warning-subtle text-warning px-3">In Review</span>
                        @endif
                    </td>
                    <td class="text-end pe-4">
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.patients.edit', $p->id) }}" class="btn btn-sm btn-light border rounded-pill px-3">
                                Edit
                            </a>
                            <a href="{{ route('doctor.patient.show', $p->id) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                View File
                            </a>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center py-5 text-muted">
                        No historical records found.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
    
    {{-- ── Pagination Toolbar ──────────────────────────────────── --}}
    <style>
    .pag-toolbar {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 1.5rem;
        padding: .9rem 1.25rem;
        border-top: 1px solid #bae6fd;
        background: #fafcff;
        flex-wrap: wrap;
    }
    .pag-label {
        font-size: .82rem;
        color: #64748b;
        font-weight: 500;
        white-space: nowrap;
    }
    .pag-select {
        display: inline-flex;
        align-items: center;
        gap: .5rem;
    }
    .pag-select select {
        appearance: none;
        -webkit-appearance: none;
        background: #fff url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%230ea5e9' stroke-width='2.5'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E") no-repeat right .55rem center;
        border: 1.5px solid #bae6fd;
        border-radius: 8px;
        padding: .25rem 1.8rem .25rem .65rem;
        font-size: .82rem;
        font-weight: 600;
        color: #0f172a;
        cursor: pointer;
        min-width: 58px;
        transition: border-color .2s, box-shadow .2s;
    }
    .pag-select select:focus {
        outline: none;
        border-color: #0ea5e9;
        box-shadow: 0 0 0 3px rgba(14,165,233,.15);
    }
    .pag-range {
        font-size: .82rem;
        color: #64748b;
        font-weight: 500;
        white-space: nowrap;
    }
    .pag-range strong { color: #0f172a; }
    .pag-nav {
        display: flex;
        align-items: center;
        gap: .3rem;
    }
    .pag-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        border-radius: 8px;
        border: 1.5px solid #bae6fd;
        background: #fff;
        color: #0ea5e9;
        font-size: .78rem;
        cursor: pointer;
        text-decoration: none;
        transition: background .15s, border-color .15s, color .15s, transform .1s;
        font-weight: 700;
    }
    .pag-btn:hover:not(.disabled) {
        background: #e0f2fe;
        border-color: #0ea5e9;
        color: #0369a1;
        transform: translateY(-1px);
    }
    .pag-btn.disabled {
        opacity: .35;
        pointer-events: none;
        cursor: default;
    }
    </style>
    <div class="pag-toolbar">
        {{-- Items per page --}}
        <div class="pag-select">
            <span class="pag-label">Items per page:</span>
            <form method="GET" action="{{ route('doctor.dashboard') }}" id="perPageFormDocDash">
                @foreach(request()->except(['per_page','page']) as $k => $v)
                    <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                @endforeach
                <select name="per_page" onchange="document.getElementById('perPageFormDocDash').submit()">
                    @foreach([5,10,15,25,50] as $pp)
                        <option value="{{ $pp }}" @selected($history->perPage() == $pp)>{{ $pp }}</option>
                    @endforeach
                </select>
            </form>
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
                <a class="pag-btn" href="{{ $history->url(1) }}" title="First page">|&lt;</a>
            @endif

            @if($history->onFirstPage())
                <span class="pag-btn disabled" title="Previous">&lt;</span>
            @else
                <a class="pag-btn" href="{{ $history->previousPageUrl() }}" title="Previous">&lt;</a>
            @endif

            @if($history->hasMorePages())
                <a class="pag-btn" href="{{ $history->nextPageUrl() }}" title="Next">&gt;</a>
            @else
                <span class="pag-btn disabled" title="Next">&gt;</span>
            @endif

            @if($history->hasMorePages())
                <a class="pag-btn" href="{{ $history->url($history->lastPage()) }}" title="Last page">&gt;|</a>
            @else
                <span class="pag-btn disabled" title="Last page">&gt;|</span>
            @endif
        </nav>
    </div>
</div>
@endsection