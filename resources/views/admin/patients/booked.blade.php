@extends('layouts.admin')

@section('title', 'Booked Patients — Admin')

@section('content')
<style>
/* ── Admin Booked Patients — Sky Blue & White ─────────────────────── */
:root {
    --sky-accent: #0ea5e9;
    --sky-soft: rgba(14, 165, 233, 0.10);
    --sky-border: #bae6fd;
    --card-bg: #ffffff;
    --card-border: #bae6fd;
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
    background: linear-gradient(135deg, #059669, #10b981);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    margin: 0;
}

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
.filter-bar label { 
    color: #059669; 
    font-size: .7rem; 
    font-weight: 800; 
    text-transform: uppercase; 
    letter-spacing: .08em; 
    margin-bottom: .45rem; 
    display: block; 
}
.filter-bar input {
    background: #f0fdf4;
    border: 1.5px solid #bbf7d0;
    color: var(--text-primary);
    border-radius: 12px;
    padding: .6rem 1rem;
    height: 44px;
    font-size: .92rem;
    transition: all .2s ease;
    outline: none;
    min-width: 350px;
    box-shadow: inset 0 2px 4px rgba(0,0,0,0.02);
}
.filter-bar input:focus {
    border-color: #10b981;
    background: #fff;
    box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1);
}
.filter-bar .btn-filter {
    height: 44px;
    padding: 0 1.5rem;
    border-radius: 12px;
    font-weight: 700;
    font-size: .9rem;
    background: linear-gradient(135deg, #10b981, #059669);
    border: none;
    color: #fff;
    cursor: pointer;
    transition: all .2s;
    box-shadow: 0 4px 12px rgba(16, 185, 129, 0.2);
    display: flex;
    align-items: center;
    gap: 0.5rem;
}
.filter-bar .btn-filter:hover { 
    transform: translateY(-2px);
    box-shadow: 0 6px 15px rgba(16, 185, 129, 0.3);
}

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
    background: #f0fdf4;
    color: #15803d;
    font-size: .72rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .07em;
    padding: .85rem 1rem;
    border-bottom: 1px solid #bbf7d0;
}
.table-card tbody tr {
    border-bottom: 1px solid #f0fdf4;
    transition: background .15s;
}
.table-card tbody tr:hover { background: #f0fdf4; }
.table-card td { padding: .85rem 1rem; vertical-align: middle; }

.cell-muted { color: var(--text-muted); }
.badge-booked { background: #dcfce7; color: #15803d; padding: .25rem .7rem; border-radius: 999px; font-size: .72rem; font-weight: 700; text-transform: uppercase; }

.btn-manage {
    display: inline-flex; align-items: center; gap: .4rem;
    padding: .3rem .85rem; border-radius: 8px;
    font-size: .8rem; font-weight: 600;
    background: #d1fae5; color: #065f46;
    border: 1px solid #a7f3d0;
    text-decoration: none;
}
.btn-manage:hover { background: #a7f3d0; transform: translateY(-1px); }

/* Pagination Styling */
.pag-toolbar {
    display: flex; align-items: center; justify-content: flex-end; gap: 1.5rem;
    padding: .9rem 1.25rem; border-top: 1px solid var(--sky-border); background: #fafcff;
}
.pag-btn {
    width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;
    border-radius: 8px; border: 1.5px solid var(--sky-border); background: #fff; color: #0ea5e9;
    font-weight: 700; text-decoration: none;
}
.pag-btn:hover:not(.disabled) { background: #e0f2fe; color: #0369a1; }
.pag-btn.disabled { opacity: .35; pointer-events: none; }
</style>

<div class="admin-header">
    <div>
        <h1>Booked Patients Portal</h1>
        <p style="color:var(--text-muted);margin:0;font-size:.9rem;">Real-time management of all scheduled medical appointments</p>
    </div>
    <a href="{{ route('admin.dashboard') }}" style="color:#0ea5e9;text-decoration:none;font-size:.88rem;display:flex;align-items:center;gap:.4rem;font-weight:600;">
        <i class="bi bi-arrow-left"></i> Back to Dashboard
    </a>
</div>

{{-- Filter bar --}}
<form method="GET" action="{{ route('admin.patients.booked') }}">
    <div class="filter-bar">
        <div style="flex: 1;">
            <label for="search">Live Record Search</label>
            <div class="position-relative">
                <input id="search" name="search" type="text" 
                       placeholder="Search by name, phone or email..." 
                       value="{{ request('search') }}"
                       style="padding-left: 2.5rem;">
                <i class="bi bi-search position-absolute" style="left: 1rem; top: 50%; transform: translateY(-50%); color: var(--text-muted);"></i>
            </div>
        </div>
        <button type="submit" class="btn-filter">
            <i class="bi bi-search"></i> Apply
        </button>
        @if(request('search'))
            <a href="{{ route('admin.patients.booked') }}" class="btn-filter" style="background:transparent;border:1px solid #e2e8f0;color:var(--text-muted);text-decoration:none;display:flex;align-items:center;">
                Clear
            </a>
        @endif
    </div>
</form>

<div class="table-card">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Phone Number</th>
                <th>Booking Status</th>
                <th>Scheduling Date</th>
            </tr>
        </thead>
        <tbody>
        @forelse($patients as $patient)
            <tr>
                <td class="cell-muted">#{{ $patient->patient_uid ?: $patient->id }}</td>
                <td style="font-weight:600;">{{ $patient->name }}</td>
                <td class="cell-muted">{{ $patient->phone ?? '—' }}</td>
                <td>
                    <span class="badge-booked"><i class="bi bi-check-circle-fill me-1"></i> Booked</span>
                </td>
                <td class="cell-muted small">
                    @if($patient->appointment_date)
                        {{ $patient->appointment_date->format('d M Y') }} at {{ date('h:i A', strtotime($patient->appointment_time)) }}
                    @else
                        {{ $patient->created_at->format('d M Y, h:i A') }}
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5">
                    <div style="text-align:center; padding: 4rem 1rem; color: var(--text-muted);">
                        <i class="bi bi-calendar-x opacity-25 fs-1 d-block mb-3"></i>
                        <p>No booked patients found matching your search.</p>
                    </div>
                </td>
            </tr>
        @endforelse
        </tbody>
    </table>

    {{-- Pagination --}}
    @if($patients->hasPages())
    <div class="pag-toolbar">
        <span class="pag-range">
            Showing <strong>{{ $patients->firstItem() }}</strong> – <strong>{{ $patients->lastItem() }}</strong> of <strong>{{ $patients->total() }}</strong>
        </span>
        <nav class="pag-nav" style="display:flex; gap:.3rem;">
            @if($patients->onFirstPage())
                <span class="pag-btn disabled">&lt;</span>
            @else
                <a class="pag-btn" href="{{ $patients->previousPageUrl() }}">&lt;</a>
            @endif

            @if($patients->hasMorePages())
                <a class="pag-btn" href="{{ $patients->nextPageUrl() }}">&gt;</a>
            @else
                <span class="pag-btn disabled">&gt;</span>
            @endif
        </nav>
    </div>
    @endif
</div>
@endsection
