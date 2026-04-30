@extends('layouts.bootstrap')

@section('title', 'Patient records')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">
            @if(request('type') === 'new')
                Newly Registered Patients
            @elseif(request('type') === 'returning')
                Returning Patients
            @else
                Patient intake records
            @endif
        </h1>
        @if(auth()->check() && auth()->user()->role === 'admin')
            <a href="{{ route('admin.patients.index') }}" class="btn btn-primary btn-sm">
                ✏️ Manage &amp; Edit Patients
            </a>
        @endif
    </div>
    <div class="card shadow-sm border-0">
        <div class="table-responsive">
            <table class="table table-striped table-hover mb-0 align-middle">
                <thead class="table-light">
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Name</th>
                    <th scope="col">Phone</th>
                    <th scope="col">Email</th>
                    <th scope="col">Age</th>
                    <th scope="col">Symptoms / concern</th>
                    <th scope="col">Booking</th>
                    <th scope="col">Submitted</th>
                    @if(auth()->check() && auth()->user()->role === 'admin')
                        <th scope="col">Actions</th>
                    @endif
                </tr>
                </thead>
                <tbody>
                @forelse($patients as $patient)
                    <tr>
                        <td>{{ $patient->patient_uid ?: $patient->id }}</td>
                        <td>{{ $patient->name }}</td>
                        <td>
                            {{ $patient->phone ?? '—' }}
                            @if($patient->is_phone_verified)
                                <i class="bi bi-patch-check-fill text-success" title="Verified Mobile"></i>
                            @endif
                        </td>
                        <td>
                            {{ $patient->email ?? '—' }}
                            @if($patient->is_email_verified)
                                <i class="bi bi-patch-check-fill text-success" title="Verified Email"></i>
                            @endif
                        </td>
                        <td>{{ $patient->age ?? '—' }}</td>
                        <td class="text-break" style="max-width: 280px;">{{ \Illuminate\Support\Str::limit($patient->health_problem, 120) }}</td>
                        <td>
                            @if($patient->booking_status === \App\Models\Patient::STATUS_BOOKED)
                                <span class="badge text-bg-success">Booked</span>
                            @elseif($patient->booking_status === \App\Models\Patient::STATUS_CANCELLED)
                                <span class="badge text-bg-danger">Cancelled</span>
                                @if($patient->notified_patient_on_cancel)
                                    <span class="badge text-bg-secondary">Called patient</span>
                                @endif
                            @else
                                <span class="badge text-bg-secondary">Submitted</span>
                            @endif
                        </td>
                        <td class="text-nowrap small text-secondary">{{ $patient->created_at->format('M j, Y g:i a') }}</td>
                        @if(auth()->check() && auth()->user()->role === 'admin')
                            <td>
                                <a href="{{ route('admin.patients.edit', $patient->id) }}"
                                   class="btn btn-outline-primary btn-sm">
                                    <i class="bi bi-pencil-square me-1"></i> Edit
                                </a>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ auth()->check() && auth()->user()->role === 'admin' ? 9 : 8 }}"
                            class="text-center py-5">
                            <i class="bi bi-inbox" style="font-size:2.5rem; color:#bae6fd;"></i>
                            <p class="mt-2 mb-0" style="color:#64748b; font-weight:500;">No patient records found.</p>
                            <p class="small" style="color:#94a3b8;">Submissions will appear here once patients book appointments.</p>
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
            border-top: 1px solid #dee2e6;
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
                <form method="GET" action="{{ route('patients.index') }}" id="perPageFormPat">
                    @foreach(request()->except(['per_page','page']) as $k => $v)
                        <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                    @endforeach
                    <select name="per_page" onchange="document.getElementById('perPageFormPat').submit()">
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
                @if($patients->onFirstPage())
                    <span class="pag-btn disabled" title="First page">|&lt;</span>
                @else
                    <a class="pag-btn" href="{{ $patients->url(1) }}" title="First page">|&lt;</a>
                @endif

                @if($patients->onFirstPage())
                    <span class="pag-btn disabled" title="Previous">&lt;</span>
                @else
                    <a class="pag-btn" href="{{ $patients->previousPageUrl() }}" title="Previous">&lt;</a>
                @endif

                @if($patients->hasMorePages())
                    <a class="pag-btn" href="{{ $patients->nextPageUrl() }}" title="Next">&gt;</a>
                @else
                    <span class="pag-btn disabled" title="Next">&gt;</span>
                @endif

                @if($patients->hasMorePages())
                    <a class="pag-btn" href="{{ $patients->url($patients->lastPage()) }}" title="Last page">&gt;|</a>
                @else
                    <span class="pag-btn disabled" title="Last page">&gt;|</span>
                @endif
            </nav>

        </div>
    </div>
@endsection
