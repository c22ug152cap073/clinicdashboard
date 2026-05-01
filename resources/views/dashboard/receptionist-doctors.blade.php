@extends('layouts.admin')

@section('title', 'Manage Doctor Availability - Clinic Dashboard')

@section('content')
<div class="mb-4 d-flex justify-content-between align-items-center">
    <div>
        <h2 class="fw-bold m-0">Doctor Availability</h2>
        <p class="text-muted m-0">Set which doctors are available for appointments today.</p>
    </div>
    <a href="{{ route('receptionist.dashboard') }}" class="btn btn-outline-primary rounded-pill px-4 fw-bold shadow-sm">
        <i class="bi bi-arrow-left me-2"></i> Back to Dashboard
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4">
        <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
    </div>
@endif

<div class="glass-card p-0 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead style="background: var(--primary-sky-light);">
                <tr>
                    <th class="ps-4 py-3 border-0 text-uppercase small fw-bold text-muted" style="letter-spacing: 0.05em;">Doctor</th>
                    <th class="py-3 border-0 text-uppercase small fw-bold text-muted" style="letter-spacing: 0.05em;">Specialization</th>
                    <th class="py-3 border-0 text-center text-uppercase small fw-bold text-muted" style="letter-spacing: 0.05em;">Morning</th>
                    <th class="py-3 border-0 text-center text-uppercase small fw-bold text-muted" style="letter-spacing: 0.05em;">Afternoon</th>
                    <th class="py-3 border-0 text-center text-uppercase small fw-bold text-muted" style="letter-spacing: 0.05em;">Evening</th>
                    <th class="py-3 border-0 text-center text-uppercase small fw-bold text-muted pe-4" style="letter-spacing: 0.05em;">Duty</th>
                </tr>
            </thead>
            <tbody class="border-top-0">
                @foreach($doctors as $doctor)
                <tr>
                    <td class="ps-4 py-3">
                        <div class="d-flex align-items-center">
                            <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold me-3" 
                                 style="width: 45px; height: 45px; font-size: 1.1rem; background: var(--primary-sky-light); color: var(--primary-sky);">
                                {{ substr($doctor->name, 0, 1) }}
                            </div>
                            <div>
                                <h6 class="mb-0 fw-bold">{{ $doctor->name }}</h6>
                                <small class="text-muted">{{ $doctor->email }}</small>
                            </div>
                        </div>
                    </td>
                    <td class="py-3">
                        <span class="badge rounded-pill px-3 py-2 fw-medium" style="background: var(--primary-sky-light); color: var(--primary-sky);">
                            {{ $doctor->specialization ?? 'General Practitioner' }}
                        </span>
                    </td>
                    <td class="py-3 text-center">
                        <div class="form-check form-switch d-inline-block">
                            <input class="form-check-input status-toggle" type="checkbox" role="switch" 
                                   data-doctor-id="{{ $doctor->id }}" 
                                   data-session="morning"
                                   id="toggle-morning-{{ $doctor->id }}"
                                   {{ $doctor->available_morning ? 'checked' : '' }}
                                   style="width: 40px; height: 20px; cursor: pointer;">
                        </div>
                    </td>
                    <td class="py-3 text-center">
                        <div class="form-check form-switch d-inline-block">
                            <input class="form-check-input status-toggle" type="checkbox" role="switch" 
                                   data-doctor-id="{{ $doctor->id }}" 
                                   data-session="afternoon"
                                   id="toggle-afternoon-{{ $doctor->id }}"
                                   {{ $doctor->available_afternoon ? 'checked' : '' }}
                                   style="width: 40px; height: 20px; cursor: pointer;">
                        </div>
                    </td>
                    <td class="py-3 text-center">
                        <div class="form-check form-switch d-inline-block">
                            <input class="form-check-input status-toggle" type="checkbox" role="switch" 
                                   data-doctor-id="{{ $doctor->id }}" 
                                   data-session="evening"
                                   id="toggle-evening-{{ $doctor->id }}"
                                   {{ $doctor->available_evening ? 'checked' : '' }}
                                   style="width: 40px; height: 20px; cursor: pointer;">
                        </div>
                    </td>
                    <td class="py-3 text-center pe-4">
                        <div class="form-check form-switch d-inline-block">
                            <input class="form-check-input status-toggle" type="checkbox" role="switch" 
                                   data-doctor-id="{{ $doctor->id }}" 
                                   data-session=""
                                   id="toggle-{{ $doctor->id }}"
                                   {{ $doctor->is_available ? 'checked' : '' }}
                                   style="width: 45px; height: 22px; cursor: pointer;">
                        </div>
                        <div id="status-badge-{{ $doctor->id }}" class="mt-1">
                            @if($doctor->is_available)
                                <small class="text-success fw-bold">ON DUTY</small>
                            @else
                                <small class="text-danger fw-bold">OFF</small>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforeach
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
            <form method="GET" action="{{ route('receptionist.doctors.index') }}" id="perPageFormDoc">
                @foreach(request()->except(['per_page','page']) as $k => $v)
                    <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                @endforeach
                <select name="per_page" onchange="document.getElementById('perPageFormDoc').submit()">
                    @foreach([5,10,15,25,50] as $pp)
                        <option value="{{ $pp }}" @selected($doctors->perPage() == $pp)>{{ $pp }}</option>
                    @endforeach
                </select>
            </form>
        </div>

        {{-- Range display --}}
        <span class="pag-range">
            <strong>{{ $doctors->firstItem() ?? 0 }}</strong>
            –
            <strong>{{ $doctors->lastItem() ?? 0 }}</strong>
            of
            <strong>{{ $doctors->total() }}</strong>
        </span>

        {{-- Navigation buttons --}}
        <nav class="pag-nav" aria-label="Pagination">
            @if($doctors->onFirstPage())
                <span class="pag-btn disabled" title="First page">|&lt;</span>
            @else
                <a class="pag-btn" href="{{ $doctors->url(1) }}" title="First page">|&lt;</a>
            @endif

            @if($doctors->onFirstPage())
                <span class="pag-btn disabled" title="Previous">&lt;</span>
            @else
                <a class="pag-btn" href="{{ $doctors->previousPageUrl() }}" title="Previous">&lt;</a>
            @endif

            @if($doctors->hasMorePages())
                <a class="pag-btn" href="{{ $doctors->nextPageUrl() }}" title="Next">&gt;</a>
            @else
                <span class="pag-btn disabled" title="Next">&gt;</span>
            @endif

            @if($doctors->hasMorePages())
                <a class="pag-btn" href="{{ $doctors->url($doctors->lastPage()) }}" title="Last page">&gt;|</a>
            @else
                <span class="pag-btn disabled" title="Last page">&gt;|</span>
            @endif
        </nav>
    </div>
</div>

<style>
    .form-check-input:checked {
        background-color: var(--primary-sky);
        border-color: var(--primary-sky);
    }
    .table-hover tbody tr:hover {
        background-color: var(--primary-sky-light);
    }
</style>

@push('scripts')
<script>
document.querySelectorAll('.status-toggle').forEach(toggle => {
    toggle.addEventListener('change', function() {
        const doctorId = this.dataset.doctorId;
        const isAvailable = this.checked ? 1 : 0;
        const badgeContainer = document.getElementById(`status-badge-${doctorId}`);
        
        this.disabled = true;

        fetch('{{ route("receptionist.doctors.toggle") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                doctor_id: doctorId,
                is_available: isAvailable,
                session: this.dataset.session || null
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                if (!this.dataset.session) {
                    // Update master badge
                    if (data.is_available) {
                        badgeContainer.innerHTML = `<small class="text-success fw-bold">ON DUTY</small>`;
                    } else {
                        badgeContainer.innerHTML = `<small class="text-danger fw-bold">OFF</small>`;
                    }
                }
                
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: data.message,
                    showConfirmButton: false,
                    timer: 2000
                });
            } else {
                throw new Error(data.error || 'Failed to update status');
            }
        })
        .catch(error => {
            this.checked = !this.checked;
            Swal.fire({ icon: 'error', title: 'Error', text: error.message });
        })
        .finally(() => {
            this.disabled = false;
        });
    });
});
</script>
@endpush
@endsection

