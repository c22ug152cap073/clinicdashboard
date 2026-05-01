@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')
<style>
    /* Dashboard Specific Styles */
    .stat-card {
        background: #fff;
        border-radius: 20px;
        padding: 1.5rem;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        display: flex;
        align-items: center;
        gap: 1.25rem;
    }
    .stat-icon-wrapper {
        width: 56px;
        height: 56px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
    }
    .stat-info h4 {
        margin: 0;
        font-size: 1.5rem;
        font-weight: 800;
        color: #1e293b;
    }
    .stat-info p {
        margin: 0;
        font-size: 0.85rem;
        color: #64748b;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.02em;
        padding: 0;
    }

    .chart-container {
        background: #fff;
        border-radius: 20px;
        padding: 1.5rem;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        height: 100%;
    }
    .chart-header {
        margin-bottom: 1.5rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .chart-header h5 {
        margin: 0;
        font-weight: 700;
        font-size: 1.1rem;
    }

    /* List Styles */
    .patient-list {
        background: #fff;
        border-radius: 20px;
        padding: 1.5rem;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
    }
    .table thead th {
        background: #f8fafc;
        border: none;
        font-size: 0.75rem;
        text-transform: uppercase;
        color: #64748b;
        font-weight: 700;
        padding: 1rem;
    }
    .table tbody td {
        padding: 1rem;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
        font-weight: 500;
        font-size: 0.9rem;
    }
    .badge-soft-success { background: #dcfce7; color: #15803d; }
    .badge-soft-warning { background: #fef3c7; color: #92400e; }
    .badge-soft-danger  { background: #fee2e2; color: #991b1b; }
    .table thead th { background: #f0f9ff; border: none; font-size: 0.75rem; text-transform: uppercase; color: #0369a1; font-weight: 700; padding: 1rem; }

    /* Pagination toolbar */
    .pag-toolbar {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 1rem;
        padding: .75rem 1rem;
        border-top: 1px solid #e2e8f0;
        background: #fafcff;
        flex-wrap: wrap;
    }
    .pag-label {
        font-size: .75rem;
        color: #64748b;
        font-weight: 500;
        white-space: nowrap;
    }
    .pag-select {
        display: inline-flex;
        align-items: center;
        gap: .4rem;
    }
    .pag-select select {
        appearance: none;
        -webkit-appearance: none;
        background: #fff url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='10' viewBox='0 0 24 24' fill='none' stroke='%230ea5e9' stroke-width='2.5'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E") no-repeat right .4rem center;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        padding: .15rem 1.4rem .15rem .45rem;
        font-size: .75rem;
        font-weight: 600;
        color: #1e293b;
        cursor: pointer;
        min-width: 45px;
    }
    .pag-range {
        font-size: .75rem;
        color: #64748b;
        font-weight: 500;
        white-space: nowrap;
    }
    .pag-range strong { color: #1e293b; }
    .pag-nav {
        display: flex;
        align-items: center;
        gap: .2rem;
    }
    .pag-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 26px;
        height: 26px;
        border-radius: 6px;
        border: 1px solid #e2e8f0;
        background: #fff;
        color: #0ea5e9;
        font-size: .7rem;
        cursor: pointer;
        text-decoration: none;
        font-weight: 700;
    }
    .pag-btn:hover:not(.disabled) {
        background: #f0f9ff;
        border-color: #0ea5e9;
    }
    .pag-btn.disabled {
        opacity: .35;
        pointer-events: none;
    }
</style>
            <div class="row g-4 mb-4">
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="stat-icon-wrapper" style="background: rgba(14, 165, 233, 0.1); color: #0ea5e9;">
                            <i class="bi bi-people-fill"></i>
                        </div>
                        <div class="stat-info">
                            <h4>{{ number_format($totalPatients) }}</h4>
                            <p>Total Patients</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="stat-icon-wrapper" style="background: rgba(99, 102, 241, 0.1); color: #6366f1;">
                            <i class="bi bi-person-badge-fill"></i>
                        </div>
                        <div class="stat-info">
                            <h4>{{ number_format($totalDoctors) }}</h4>
                            <p>Total Doctors</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="stat-icon-wrapper" style="background: rgba(245, 158, 11, 0.1); color: #f59e0b;">
                            <i class="bi bi-calendar-check-fill"></i>
                        </div>
                        <div class="stat-info">
                            <h4>{{ number_format($newToday) }}</h4>
                            <p>Confirmed Consultations</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="stat-icon-wrapper" style="background: rgba(34, 197, 94, 0.1); color: #22c55e;">
                            <i class="bi bi-currency-dollar"></i>
                        </div>
                        <div class="stat-info">
                            <h4>$5,240</h4>
                            <p>Estimated Revenue</p>
                        </div>
                    </div>
                </div>
            </div>



            <div class="row g-4">
                <div class="col-md-6">
                    <div class="patient-list">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5 class="m-0 fw-bold">Recent Patient Registrations</h5>
                            <a href="{{ route('admin.patients.index', ['type' => 'new']) }}" class="btn btn-sm btn-light text-primary fw-bold">View All</a>
                        </div>
                        <div class="table-responsive">
                            <table class="table align-middle m-0">
                                <thead>
                                    <tr>
                                        <th>Patient</th>
                                        <th>ID</th>
                                        <th>Time</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($newRegistrations as $np)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-3">
                                                <div style="width: 32px; height: 32px; border-radius: 8px; background: #e0f2fe; display: flex; align-items: center; justify-content: center; font-size: 0.8rem; color: #0ea5e9;">👤</div>
                                                <span class="fw-bold">
                                                    {{ $np->name }}
                                                    @if($np->is_phone_verified && $np->is_email_verified)
                                                        <i class="bi bi-patch-check-fill text-success ms-1" title="Fully Verified"></i>
                                                    @endif
                                                </span>
                                            </div>
                                        </td>
                                        <td><span class="text-muted">#{{ $np->patient_uid ?: $np->id }}</span></td>
                                        <td><span class="badge bg-light text-muted border">{{ $np->created_at->format('H:i') }}</span></td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        {{-- Pagination Toolbar --}}
                        <div class="pag-toolbar">
                            <span class="pag-range">
                                <strong>{{ $newRegistrations->firstItem() ?? 0 }}</strong> – <strong>{{ $newRegistrations->lastItem() ?? 0 }}</strong> of <strong>{{ $newRegistrations->total() }}</strong>
                            </span>
                            <nav class="pag-nav">
                                @if($newRegistrations->onFirstPage())
                                    <span class="pag-btn disabled">|&lt;</span>
                                    <span class="pag-btn disabled">&lt;</span>
                                @else
                                    <a class="pag-btn" href="{{ $newRegistrations->url(1) }}">|&lt;</a>
                                    <a class="pag-btn" href="{{ $newRegistrations->previousPageUrl() }}">&lt;</a>
                                @endif

                                @if($newRegistrations->hasMorePages())
                                    <a class="pag-btn" href="{{ $newRegistrations->nextPageUrl() }}">&gt;</a>
                                    <a class="pag-btn" href="{{ $newRegistrations->url($newRegistrations->lastPage()) }}">&gt;|</a>
                                @else
                                    <span class="pag-btn disabled">&gt;</span>
                                    <span class="pag-btn disabled">&gt;|</span>
                                @endif
                            </nav>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="patient-list">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5 class="m-0 fw-bold">Patient Follow-ups</h5>
                            <a href="{{ route('admin.patients.index', ['type' => 'returning']) }}" class="btn btn-sm btn-light text-success fw-bold">View All</a>
                        </div>
                        <div class="table-responsive">
                            <table class="table align-middle m-0">
                                <thead>
                                    <tr>
                                        <th>Patient</th>
                                        <th>ID</th>
                                        <th>Time</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($returningVisits as $rp)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-3">
                                                <div style="width: 32px; height: 32px; border-radius: 8px; background: #f1f5f9; display: flex; align-items: center; justify-content: center; font-size: 0.8rem; color: #22c55e;">👤</div>
                                                <span class="fw-bold">
                                                    {{ $rp->name }}
                                                    @if($rp->is_phone_verified && $rp->is_email_verified)
                                                        <i class="bi bi-patch-check-fill text-success ms-1" title="Fully Verified"></i>
                                                    @endif
                                                </span>
                                            </div>
                                        </td>
                                        <td><span class="text-muted">#{{ $rp->patient_uid ?: $rp->id }}</span></td>
                                        <td><span class="badge bg-light text-muted border">{{ $rp->created_at->format('H:i') }}</span></td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        {{-- Pagination Toolbar --}}
                        <div class="pag-toolbar">
                            <span class="pag-range">
                                <strong>{{ $returningVisits->firstItem() ?? 0 }}</strong> – <strong>{{ $returningVisits->lastItem() ?? 0 }}</strong> of <strong>{{ $returningVisits->total() }}</strong>
                            </span>
                            <nav class="pag-nav">
                                @if($returningVisits->onFirstPage())
                                    <span class="pag-btn disabled">|&lt;</span>
                                    <span class="pag-btn disabled">&lt;</span>
                                @else
                                    <a class="pag-btn" href="{{ $returningVisits->url(1) }}">|&lt;</a>
                                    <a class="pag-btn" href="{{ $returningVisits->previousPageUrl() }}">&lt;</a>
                                @endif

                                @if($returningVisits->hasMorePages())
                                    <a class="pag-btn" href="{{ $returningVisits->nextPageUrl() }}">&gt;</a>
                                    <a class="pag-btn" href="{{ $returningVisits->url($returningVisits->lastPage()) }}">&gt;|</a>
                                @else
                                    <span class="pag-btn disabled">&gt;</span>
                                    <span class="pag-btn disabled">&gt;|</span>
                                @endif
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
@endsection
