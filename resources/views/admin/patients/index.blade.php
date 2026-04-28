@extends('layouts.admin')

@section('title', 'Manage Patients — Admin')

@section('content')
<style>
/* ── Admin Patients Index — Sky Blue & White ─────────────────────── */
:root {
    --sky-accent: #0ea5e9;
    --sky-soft: rgba(14, 165, 233, 0.10);
    --sky-border: #bae6fd;
    --card-bg: #ffffff;
    --card-border: #bae6fd;
    --danger: #ef4444;
    --success: #22c55e;
    --warn: #f59e0b;
    --text-primary: #0f172a;
    --text-muted: #64748b;
}

.admin-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 2rem;
    flex-wrap: wrap;
    gap: 1rem;
}
.admin-header h1 {
    font-size: 1.75rem;
    font-weight: 700;
    background: linear-gradient(135deg, #0369a1, #0ea5e9);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    margin: 0;
}

/* Filter bar */
.filter-bar {
    background: #fff;
    border: 1px solid var(--sky-border);
    border-radius: 16px;
    padding: 1.25rem 1.5rem;
    margin-bottom: 1.5rem;
    display: flex;
    gap: 1rem;
    flex-wrap: wrap;
    align-items: flex-end;
    box-shadow: 0 2px 8px rgba(14, 165, 233, 0.06);
}
.filter-bar label { color: #0ea5e9; font-size: .78rem; font-weight: 700; text-transform: uppercase; letter-spacing: .06em; margin-bottom: .35rem; display: block; }
.filter-bar input,
.filter-bar select {
    background: #f0f9ff;
    border: 1.5px solid var(--sky-border);
    color: var(--text-primary);
    border-radius: 10px;
    padding: .5rem .9rem;
    height: 40px;
    font-size: .9rem;
    transition: border-color .2s, box-shadow .2s;
    outline: none;
}
.filter-bar input:focus,
.filter-bar select:focus {
    border-color: #0ea5e9;
    box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.15);
}
.filter-bar input { min-width: 240px; }
.filter-bar .btn-filter {
    height: 40px;
    padding: 0 1.2rem;
    border-radius: 10px;
    font-weight: 600;
    font-size: .88rem;
    background: linear-gradient(135deg, #0ea5e9, #38bdf8);
    border: none;
    color: #fff;
    cursor: pointer;
    transition: opacity .2s, transform .15s;
    box-shadow: 0 4px 10px rgba(14, 165, 233, 0.25);
}
.filter-bar .btn-filter:hover { opacity: .88; transform: translateY(-1px); }

/* Table card */
.table-card {
    background: #fff;
    border: 1px solid var(--sky-border);
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 4px 16px rgba(14, 165, 233, 0.07);
}
.table-card table {
    width: 100%;
    border-collapse: collapse;
    font-size: .88rem;
}
.table-card thead th {
    background: #f0f9ff;
    color: #0369a1;
    font-size: .72rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .07em;
    padding: .85rem 1rem;
    border-bottom: 1px solid var(--sky-border);
    white-space: nowrap;
}
.table-card tbody tr {
    border-bottom: 1px solid #e0f2fe;
    transition: background .15s;
}
.table-card tbody tr:last-child { border-bottom: none; }
.table-card tbody tr:hover { background: #f0f9ff; }
.table-card td { padding: .85rem 1rem; color: var(--text-primary); vertical-align: middle; }
.cell-muted { color: var(--text-muted); }

/* Status badges */
.badge-status {
    display: inline-flex;
    align-items: center;
    gap: .35rem;
    padding: .25rem .7rem;
    border-radius: 999px;
    font-size: .72rem;
    font-weight: 700;
    letter-spacing: .04em;
    text-transform: uppercase;
}
.badge-booked   { background: #dcfce7; color: #15803d; }
.badge-waiting  { background: #fef3c7; color: #92400e; }
.badge-cancelled{ background: #fee2e2; color: #991b1b; }
.badge-submitted{ background: #e0f2fe; color: #0369a1; }

/* Action buttons */
.btn-edit {
    display: inline-flex; align-items: center; gap: .4rem;
    padding: .3rem .85rem; border-radius: 8px;
    font-size: .8rem; font-weight: 600;
    background: #e0f2fe; color: #0369a1;
    border: 1px solid #bae6fd;
    text-decoration: none;
    transition: background .2s, transform .15s;
}
.btn-edit:hover { background: #bae6fd; transform: translateY(-1px); color: #0ea5e9; }

/* Pagination toolbar */
.pag-toolbar {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 1.5rem;
    padding: .9rem 1.25rem;
    border-top: 1px solid var(--sky-border);
    background: #fafcff;
    flex-wrap: wrap;
}
.pag-label {
    font-size: .82rem;
    color: var(--text-muted);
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
    border: 1.5px solid var(--sky-border);
    border-radius: 8px;
    padding: .25rem 1.8rem .25rem .65rem;
    font-size: .82rem;
    font-weight: 600;
    color: var(--text-primary);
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
    color: var(--text-muted);
    font-weight: 500;
    white-space: nowrap;
}
.pag-range strong { color: var(--text-primary); }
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
    border: 1.5px solid var(--sky-border);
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

.btn-cancel-modal:hover { background: #f1f5f9; }

.empty-state { text-align: center; padding: 4rem 1rem; color: var(--text-muted); }
.empty-state svg { margin-bottom: 1rem; opacity: .25; }

/* Export Buttons */
.btn-export {
    display: inline-flex;
    align-items: center;
    padding: 0.5rem 1.25rem;
    border-radius: 12px;
    font-size: 0.88rem;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
    border: 1px solid transparent;
}
.btn-excel {
    background: #f0fdf4;
    color: #16a34a;
    border-color: #bbf7d0;
}
.btn-excel:hover {
    background: #16a34a;
    color: #fff;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(22, 163, 74, 0.2);
}
.btn-pdf {
    background: #fef2f2;
    color: #dc2626;
    border-color: #fecaca;
}
.btn-pdf:hover {
    background: #dc2626;
    color: #fff;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(220, 38, 38, 0.2);
}
.export-label {
    font-size: 0.82rem;
    font-weight: 700;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}
</style>

<div class="admin-header">
    <div>
        <h1>
            @if(request('type') === 'new')
                Newly Registered Patients
            @elseif(request('type') === 'returning')
                Returning Patients
            @else
                Manage Patients
            @endif
        </h1>
        <p style="color:var(--text-muted);margin:0;font-size:.9rem;">Admin — full edit access to all records</p>
    </div>
    <a href="{{ route('admin.dashboard') }}" style="color:#0ea5e9;text-decoration:none;font-size:.88rem;display:flex;align-items:center;gap:.4rem;font-weight:600;">
        ← Back to Dashboard
    </a>
</div>

@if(session('success'))
<div style="background:rgba(34,197,94,.12);border:1px solid rgba(34,197,94,.3);color:#4ade80;padding:.85rem 1.2rem;border-radius:12px;margin-bottom:1.25rem;font-size:.9rem;font-weight:500;">
    ✓ {{ session('success') }}
</div>
@endif

{{-- Filter bar --}}
<form method="GET" action="{{ route('admin.patients.index') }}">
    <div class="filter-bar">
        <div style="flex: 1; min-width: 300px;">
            <label for="search">Smart Search</label>
            <div class="position-relative">
                <input id="search" name="search" type="text" 
                       placeholder="Search name, phone, email, or health problem..." 
                       value="{{ request('search') }}"
                       style="width: 100%; padding-left: 2.5rem;">
                <i class="bi bi-search position-absolute" style="left: 1rem; top: 50%; transform: translateY(-50%); color: var(--text-muted);"></i>
            </div>
        </div>
        <div>
            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="">All Statuses</option>
                @foreach(['submitted','booked','waiting','cancelled'] as $s)
                    <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="type">Type</label>
            <select id="type" name="type">
                <option value="">All Types</option>
                <option value="new" @selected(request('type') === 'new')>New Registration</option>
                <option value="returning" @selected(request('type') === 'returning')>Returning Visit</option>
            </select>
        </div>
        <div style="display:flex;gap:.5rem;align-items:flex-end;">
            <button type="submit" class="btn-filter">
                <i class="bi bi-funnel-fill me-1"></i> Apply Filter
            </button>
            @if(request()->anyFilled(['search', 'status', 'type']))
                <a href="{{ route('admin.patients.index') }}" class="btn-filter" style="background:transparent;border:1px solid var(--card-border);color:var(--text-muted);text-decoration:none;display:flex;align-items:center;">
                    Clear
                </a>
            @endif
        </div>
    </div>
</form>

{{-- Export and Table --}}
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; flex-wrap: wrap; gap: 1rem;">
    <div class="export-label">
        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
        Export Options
    </div>
    <div style="display: flex; gap: 0.75rem;">
        <a href="{{ route('admin.patients.export.excel', request()->all()) }}" class="btn-export btn-excel">
            <i class="bi bi-file-earmark-spreadsheet me-2"></i> Excel (.xlsx)
        </a>
        <a href="{{ route('admin.patients.export.pdf', request()->all()) }}" class="btn-export btn-pdf">
            <i class="bi bi-file-earmark-pdf me-2"></i> PDF Report
        </a>
    </div>
</div>

{{-- Table --}}
<div class="table-card">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Phone</th>
                <th>Age</th>
                <th>Health Problem</th>
                <th>Booking</th>
                <th>Submitted</th>
                <th style="text-align:right;">Actions</th>
            </tr>
        </thead>
        <tbody>
        @forelse($patients as $patient)
            <tr>
                <td class="cell-muted">#{{ $patient->patient_uid ?: $patient->id }}</td>
                <td style="font-weight:600;">{{ $patient->name }}</td>
                <td class="cell-muted">{{ $patient->phone ?? '—' }}</td>
                <td class="cell-muted">{{ $patient->age ?? '—' }}</td>
                <td class="cell-muted" style="max-width:220px;">{{ \Illuminate\Support\Str::limit($patient->health_problem, 80) }}</td>
                <td>
                    @php $bs = $patient->booking_status ?? 'submitted'; @endphp
                    <span class="badge-status badge-{{ $bs }}">{{ ucfirst($bs) }}</span>
                </td>
                <td class="cell-muted" style="white-space:nowrap;font-size:.8rem;">{{ $patient->created_at->format('d M Y') }}</td>
                <td style="text-align:right;white-space:nowrap;">
                    <a href="{{ route('admin.patients.edit', $patient->id) }}" class="btn-edit">
                        <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path stroke-linecap="round" stroke-linejoin="round" d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                        Edit
                    </a>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="8">
                    <div class="empty-state">
                        <svg width="48" height="48" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5.586a1 1 0 0 1 .707.293l5.414 5.414a1 1 0 0 1 .293.707V19a2 2 0 0 1-2 2z"/></svg>
                        <p>No patient records found.</p>
                    </div>
                </td>
            </tr>
        @endforelse
        </tbody>
    </table>
    {{-- ── Pagination Toolbar ──────────────────────────────────── --}}
    <div class="pag-toolbar">

        {{-- Items per page --}}
        <div class="pag-select">
            <span class="pag-label">Items per page:</span>
            <form method="GET" action="{{ route('admin.patients.index') }}" id="perPageForm">
                @foreach(request()->except(['per_page','page']) as $k => $v)
                    <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                @endforeach
                <select name="per_page" onchange="document.getElementById('perPageForm').submit()">
                    @foreach([5,10,15,25,50] as $pp)
                        <option value="{{ $pp }}" @selected($patients->perPage() == $pp)>{{ $pp }}</option>
                    @endforeach
                </select>
            </form>
        </div>

        {{-- Range display --}}
        <span class="pag-range">
            <strong>{{ $patients->firstItem() ?? 0 }}</strong>
            –
            <strong>{{ $patients->lastItem() ?? 0 }}</strong>
            of
            <strong>{{ $patients->total() }}</strong>
        </span>

        {{-- Navigation buttons --}}
        <nav class="pag-nav" aria-label="Pagination">
            {{-- First --}}
            @if($patients->onFirstPage())
                <span class="pag-btn disabled" title="First page">|&lt;</span>
            @else
                <a class="pag-btn" href="{{ $patients->url(1) }}" title="First page">|&lt;</a>
            @endif

            {{-- Previous --}}
            @if($patients->onFirstPage())
                <span class="pag-btn disabled" title="Previous">&lt;</span>
            @else
                <a class="pag-btn" href="{{ $patients->previousPageUrl() }}" title="Previous">&lt;</a>
            @endif

            {{-- Next --}}
            @if($patients->hasMorePages())
                <a class="pag-btn" href="{{ $patients->nextPageUrl() }}" title="Next">&gt;</a>
            @else
                <span class="pag-btn disabled" title="Next">&gt;</span>
            @endif

            {{-- Last --}}
            @if($patients->hasMorePages())
                <a class="pag-btn" href="{{ $patients->url($patients->lastPage()) }}" title="Last page">&gt;|</a>
            @else
                <span class="pag-btn disabled" title="Last page">&gt;|</span>
            @endif
        </nav>

    </div>
</div>

@endsection
