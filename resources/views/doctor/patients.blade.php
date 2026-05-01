@extends('layouts.admin')

@section('title', 'My Patients — ClinicDash')

@section('content')
<div class="mb-4 d-flex justify-content-between align-items-center">
    <div>
        <h2 class="fw-bold m-0">Assigned Patients</h2>
        <p class="text-muted m-0">Managing {{ $patients->total() }} active medical files</p>
    </div>
    <div class="badge px-3 py-2 rounded-pill fw-bold" style="background:#e0f2fe; color:#0369a1;">
        <i class="bi bi-shield-check me-2"></i> Authorized Physician Access
    </div>
</div>
<style>
    .filter-bar-modern {
        background: #fff;
        padding: 1.25rem;
        border-radius: 20px;
        border: 1.5px solid #bae6fd;
        box-shadow: 0 4px 15px rgba(14, 165, 233, 0.05);
        margin-bottom: 2rem;
    }
    .filter-label {
        font-size: 0.7rem;
        font-weight: 800;
        text-uppercase;
        color: #0ea5e9;
        margin-bottom: 0.5rem;
        display: block;
        letter-spacing: 0.05em;
    }
    .search-input-wrapper {
        position: relative;
    }
    .search-input-wrapper i {
        position: absolute;
        left: 1.2rem;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
    }
    .search-input-wrapper .form-control {
        padding-left: 3rem;
        border-radius: 14px;
        border: 1.5px solid #e2e8f0;
        height: 48px;
        font-weight: 500;
    }
    .filter-select {
        height: 48px;
        border-radius: 14px;
        border: 1.5px solid #e2e8f0;
        font-weight: 600;
        color: #1e293b;
        background-color: #f8fafc;
    }
</style>

<div class="filter-bar-modern">
    <form method="GET" action="{{ route('doctor.patients') }}">
        <div class="row g-3 align-items-end">
            <div class="col-md-5">
                <label class="filter-label">Smart Search</label>
                <div class="search-input-wrapper">
                    <i class="bi bi-search"></i>
                    <input type="text" name="search" class="form-control" placeholder="Search name, phone, email, or health problem..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-2">
                <label class="filter-label">Status</label>
                <select name="status" class="form-select filter-select">
                    <option value="">All Statuses</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="filter-label">Type</label>
                <select name="type" class="form-select filter-select">
                    <option value="">All Types</option>
                    <option value="new" {{ request('type') === 'new' ? 'selected' : '' }}>New Registration</option>
                    <option value="returning" {{ request('type') === 'returning' ? 'selected' : '' }}>Returning Patient</option>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary w-100 fw-bold rounded-4" style="height: 48px; background: linear-gradient(135deg, #0ea5e9, #38bdf8); border: none;">
                    <i class="bi bi-funnel-fill me-2"></i> Apply Filter
                </button>
            </div>
        </div>
    </form>
</div>
{{-- Export and Table --}}
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.25rem; flex-wrap: wrap; gap: 1rem;">
    <div class="export-label" style="font-size: 0.82rem; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.05em; display: flex; align-items: center; gap: 0.5rem;">
        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
        Download Records
    </div>
    <div style="display: flex; gap: 0.75rem;">
        <a href="{{ route('doctor.patients.export.excel', request()->all()) }}" class="btn-export btn-excel">
            <i class="bi bi-file-earmark-spreadsheet me-2"></i> Excel
        </a>
        <a href="{{ route('doctor.patients.export.pdf', request()->all()) }}" class="btn-export btn-pdf">
            <i class="bi bi-file-earmark-pdf me-2"></i> PDF
        </a>
    </div>
</div>

<div class="glass-card p-0 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-light">
                <tr>
                    <th class="px-4 py-3 border-0 small fw-bold text-uppercase text-muted">Patient ID</th>
                    <th class="py-3 border-0 small fw-bold text-uppercase text-muted">Patient Name</th>
                    <th class="py-3 border-0 small fw-bold text-uppercase text-muted">Contact Info</th>
                    <th class="py-3 border-0 small fw-bold text-uppercase text-muted">Age</th>
                    <th class="py-3 border-0 small fw-bold text-uppercase text-muted">Patient Concern</th>
                    <th class="py-3 border-0 small fw-bold text-uppercase text-muted">Status</th>
                    <th class="px-4 py-3 border-0 text-end small fw-bold text-uppercase text-muted">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($patients as $patient)
                <tr class="patient-card-modern">
                    <td class="px-4 fw-bold" style="color:#0ea5e9;">#{{ $patient->patient_uid ?: $patient->id }}</td>
                    <td>
                        <div class="d-flex align-items-center gap-3">
                            <div style="width: 36px; height: 36px; border-radius: 10px; background: #e0f2fe; display: flex; align-items: center; justify-content: center; font-weight: 800; color: #0ea5e9; font-size: 0.8rem;">
                                {{ substr($patient->name, 0, 1) }}
                            </div>
                            <div class="fw-bold">{{ $patient->name }}</div>
                        </div>
                    </td>
                    <td>
                        <div class="small fw-semibold text-main">{{ $patient->phone ?: 'No Phone' }}</div>
                        <div class="small text-muted">{{ $patient->email ?: 'No Email' }}</div>
                    </td>
                    <td><span class="badge bg-light text-dark border fw-bold">{{ $patient->age ?: '—' }} Y</span></td>
                    <td>
                        <div class="small text-muted" style="max-width: 250px;">
                            {{ \Illuminate\Support\Str::limit($patient->health_problem ?: 'N/A', 60) }}
                        </div>
                    </td>
                    <td>
                        @php $isDone = $patient->is_completed; @endphp
                        <span class="badge rounded-pill {{ $isDone ? 'bg-success' : 'bg-warning text-dark' }} px-3 py-2 fw-bold" style="font-size: 0.7rem;">
                            {{ $isDone ? '● Completed' : '● In Progress' }}
                        </span>
                    </td>
                    <td class="px-4 text-end">
                        <a href="{{ route('doctor.patient.show', $patient->id) }}" class="btn btn-sm rounded-pill px-4 fw-bold shadow-sm" style="background:linear-gradient(135deg,#0ea5e9,#38bdf8); color:#fff;">
                            Open File
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-5">
                        <div class="text-muted">
                            <i class="bi bi-folder2-open fs-1 opacity-25"></i>
                            <p class="mt-2">No patients assigned to your profile yet.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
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
        <form method="GET" action="{{ route('doctor.patients') }}" id="perPageFormDoc">
            @foreach(request()->except(['per_page','page']) as $k => $v)
                <input type="hidden" name="{{ $k }}" value="{{ $v }}">
            @endforeach
            <select name="per_page" onchange="document.getElementById('perPageFormDoc').submit()">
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