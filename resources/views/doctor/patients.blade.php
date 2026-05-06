@extends('layouts.admin')

@section('title', 'Completed Patients — ClinicDash')

@section('content')
<div class="mb-4 d-flex justify-content-between align-items-center">
    <div>
        <h2 class="fw-bold m-0">My Patients (History)</h2>
        <p class="text-muted m-0">Reviewing {{ $totalCompleted }} completed medical records</p>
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
        text-transform: uppercase;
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
            <div class="col-md-7">
                <label class="filter-label">Search Archives</label>
                <div class="search-input-wrapper">
                    <i class="bi bi-search"></i>
                    <input type="text" name="search" class="form-control" placeholder="Search name, phone, or diagnosis..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-2">
                <label class="filter-label">Type</label>
                <select name="type" class="form-select filter-select">
                    <option value="">All Types</option>
                    <option value="new" {{ request('type') === 'new' ? 'selected' : '' }}>New</option>
                    <option value="returning" {{ request('type') === 'returning' ? 'selected' : '' }}>Returning</option>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary w-100 fw-bold rounded-4" style="height: 48px; background: linear-gradient(135deg, #0ea5e9, #38bdf8); border: none;">
                    <i class="bi bi-funnel-fill me-2"></i> Filter Records
                </button>
            </div>
        </div>
    </form>
</div>

{{-- Export and Table --}}
<div style="display: flex; justify-content: flex-end; align-items: center; margin-bottom: 1.25rem; flex-wrap: wrap; gap: 1rem;">
    <div style="display: flex; gap: 0.75rem;">
        <a href="{{ route('doctor.patients.export.excel', request()->all()) }}" class="btn-export btn-excel" style="text-decoration:none; background:#dcfce7; color:#166534; padding: 8px 16px; border-radius:10px; font-weight:700; font-size:0.85rem;">
            <i class="bi bi-file-earmark-spreadsheet me-2"></i> Excel
        </a>
        <a href="{{ route('doctor.patients.export.pdf', request()->all()) }}" class="btn-export btn-pdf" style="text-decoration:none; background:#fee2e2; color:#991b1b; padding: 8px 16px; border-radius:10px; font-weight:700; font-size:0.85rem;">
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
                    <th class="py-3 border-0 small fw-bold text-uppercase text-muted">Resolution / Diagnosis</th>
                    <th class="px-4 py-3 border-0 text-end small fw-bold text-uppercase text-muted">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($patients as $patient)
                <tr class="patient-card-modern">
                    <td class="px-4 fw-bold" style="color:#10b981;">#{{ $patient->patient_uid ?: $patient->id }}</td>
                    <td>
                        <div class="d-flex align-items-center gap-3">
                            <div style="width: 36px; height: 36px; border-radius: 10px; background: #d1fae5; display: flex; align-items: center; justify-content: center; font-weight: 800; color: #10b981; font-size: 0.8rem;">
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
                            {{ \Illuminate\Support\Str::limit($patient->diagnosis ?: 'No diagnosis recorded.', 60) }}
                        </div>
                    </td>
                    <td class="px-4 text-end">
                        <a href="{{ route('doctor.patient.report', $patient->id) }}" target="_blank" class="btn btn-sm rounded-pill px-4 fw-bold shadow-sm" style="background:#10b981; color:#fff; border:none;">
                            <i class="bi bi-printer-fill me-1"></i> Print Page
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-5">
                        <div class="text-muted">
                            <i class="bi bi-archive fs-1 opacity-25"></i>
                            <p class="mt-2">No completed records found in the archive.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($patients->hasPages())
    <div class="p-3 bg-light border-top d-flex justify-content-end">
        {{ $patients->links() }}
    </div>
    @endif
</div>
@endsection