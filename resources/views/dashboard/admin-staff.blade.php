@extends('layouts.admin')

@section('title', 'Staff Management — Admin')

@push('styles')
<style>
    /* ── Staff Management Design ── */
    .staff-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 1.5rem;
        padding: 1.5rem 0;
    }

    .staff-card-modern {
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        border-radius: 24px;
        padding: 2rem;
        position: relative;
        transition: all 0.3s ease;
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
    }

    .staff-card-modern:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 30px rgba(14, 165, 233, 0.12);
        border-color: var(--primary-sky);
    }

    .staff-actions {
        position: absolute;
        top: 1.25rem;
        right: 1.25rem;
        display: flex;
        gap: 0.5rem;
        opacity: 0;
        transition: opacity 0.2s;
    }

    .staff-card-modern:hover .staff-actions {
        opacity: 1;
    }

    .staff-avatar-wrapper {
        width: 70px;
        height: 70px;
        background: linear-gradient(135deg, #e0f2fe, #bae6fd);
        color: #0369a1;
        font-size: 1.75rem;
        font-weight: 800;
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1.25rem;
        box-shadow: 0 4px 12px rgba(14, 165, 233, 0.1);
    }

    .staff-role-badge {
        font-size: 0.65rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        padding: 0.35rem 1rem;
        border-radius: 999px;
        margin-bottom: 0.75rem;
    }

    .badge-doctor { background: #dcfce7; color: #15803d; }
    .badge-receptionist { background: #fef3c7; color: #92400e; }

    /* Tabs Styling */
    .nav-tabs-custom {
        border-bottom: 1px solid var(--border-color);
        gap: 1.5rem;
    }

    .nav-tabs-custom .nav-link {
        border: none;
        color: var(--text-muted);
        font-weight: 600;
        padding: 1rem 0;
        position: relative;
        background: none;
    }

    .nav-tabs-custom .nav-link.active {
        color: var(--primary-sky);
        background: none;
    }

    .nav-tabs-custom .nav-link.active::after {
        content: '';
        position: absolute;
        bottom: -1px;
        left: 0;
        width: 100%;
        height: 3px;
        background: var(--primary-sky);
        border-radius: 10px;
    }

    /* Floating Add Button */
    .fab-add {
        position: fixed;
        bottom: 2.5rem;
        right: 2.5rem;
        width: 60px;
        height: 60px;
        border-radius: 20px;
        background: linear-gradient(135deg, #0ea5e9, #38bdf8);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        box-shadow: 0 10px 25px rgba(14, 165, 233, 0.4);
        border: none;
        cursor: pointer;
        transition: all 0.3s;
        z-index: 1000;
    }

    .fab-add:hover {
        transform: scale(1.1) rotate(90deg);
    }

    .offcanvas-staff {
        border-left: 1px solid var(--border-color);
        box-shadow: -10px 0 40px rgba(0,0,0,0.05);
    }
</style>
@endpush

@section('content')


<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold m-0">Staff Management</h2>
        <p class="text-muted m-0">Organize and manage your clinical team</p>
    </div>
    <button class="btn btn-primary px-4 py-2 rounded-pill fw-bold shadow-sm d-flex align-items-center gap-2" 
            data-bs-toggle="offcanvas" data-bs-target="#offcanvasAddStaff"
            style="background: linear-gradient(135deg, #0ea5e9, #38bdf8); border: none; transition: all 0.3s;">
        <i class="bi bi-person-plus-fill fs-5"></i>
        <span>Add Staff Member</span>
    </button>
</div>

@if(session('status'))
    <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4">
        <i class="bi bi-check-circle-fill me-2"></i> {{ session('status') }}
    </div>
@endif

<!-- Role-based Tabs -->
<ul class="nav nav-tabs nav-tabs-custom" id="staffTabs" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active" id="all-tab" data-bs-toggle="tab" data-bs-target="#all" type="button" role="tab">All Staff</button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="doctors-tab" data-bs-toggle="tab" data-bs-target="#doctors" type="button" role="tab">Doctors</button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="receptionists-tab" data-bs-toggle="tab" data-bs-target="#receptionists" type="button" role="tab">Receptionists</button>
    </li>
</ul>

<div class="tab-content" id="staffTabsContent">
    <!-- ALL STAFF -->
    <div class="tab-pane fade show active" id="all" role="tabpanel">
        <div class="staff-grid">
            @forelse($staff as $s)
                @include('dashboard.partials.staff-card', ['s' => $s])
            @empty
                <div class="glass-card text-center py-5">
                    <p class="text-muted">No staff members found.</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- DOCTORS -->
    <div class="tab-pane fade" id="doctors" role="tabpanel">
        <div class="staff-grid">
            @forelse($staff->where('role', 'doctor') as $s)
                @include('dashboard.partials.staff-card', ['s' => $s])
            @empty
                <div class="glass-card text-center py-5">
                    <p class="text-muted">No doctors found.</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- RECEPTIONISTS -->
    <div class="tab-pane fade" id="receptionists" role="tabpanel">
        <div class="staff-grid">
            @forelse($staff->where('role', 'receptionist') as $s)
                @include('dashboard.partials.staff-card', ['s' => $s])
            @empty
                <div class="glass-card text-center py-5">
                    <p class="text-muted">No receptionists found.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>

{{-- ── Staff Edit Panels (Rendered once to avoid duplicate IDs in tabs) ── --}}
@foreach($staff as $s)
    <div class="offcanvas offcanvas-end offcanvas-staff" tabindex="-1" id="offcanvasEditStaff{{ $s->id }}">
        <div class="offcanvas-header p-4">
            <h4 class="offcanvas-title fw-bold">Edit Staff</h4>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body p-4">
            <form action="{{ route('admin.staff.update', $s->id) }}" method="POST">
                @csrf @method('PUT')
                <div class="mb-3">
                    <label class="form-label fw-bold small text-uppercase">Full Name</label>
                    <input type="text" name="name" class="form-control form-control-modern" required value="{{ $s->name }}">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold small text-uppercase">Email Address</label>
                    <input type="email" name="email" class="form-control form-control-modern" required value="{{ $s->email }}">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold small text-uppercase">Login ID</label>
                    <input type="text" name="login_id" class="form-control form-control-modern" required value="{{ $s->login_id }}">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold small text-uppercase">New Password (Optional)</label>
                    <input type="password" name="password" class="form-control form-control-modern" placeholder="Leave blank to keep current">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold small text-uppercase">Role</label>
                    <select name="role" class="form-select form-control-modern" onchange="toggleEditSpec({{ $s->id }}, this.value)">
                        <option value="doctor" {{ $s->role === 'doctor' ? 'selected' : '' }}>Doctor</option>
                        <option value="receptionist" {{ $s->role === 'receptionist' ? 'selected' : '' }}>Receptionist</option>
                    </select>
                </div>
                <div class="mb-4" id="editSpecField{{ $s->id }}" style="display: {{ $s->role === 'doctor' ? 'block' : 'none' }}">
                    <label class="form-label fw-bold small text-uppercase">Specialization</label>
                    <input type="text" name="specialization" class="form-control form-control-modern" value="{{ $s->specialization }}">
                </div>
                <button type="submit" class="btn btn-primary w-100 py-3 rounded-4 fw-bold shadow-sm" style="background: linear-gradient(135deg, #0ea5e9, #38bdf8); border: none; color: white;">
                    Save Changes
                </button>
            </form>
        </div>
    </div>
@endforeach

<!-- Slide-in Add Staff Panel -->
<div class="offcanvas offcanvas-end offcanvas-staff" tabindex="-1" id="offcanvasAddStaff">
    <div class="offcanvas-header p-4">
        <h4 class="offcanvas-title fw-bold">Add New Staff</h4>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body p-4">
        <form action="{{ route('admin.staff.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-bold small text-uppercase">Full Name</label>
                <input type="text" name="name" class="form-control form-control-modern" required placeholder="e.g. Dr. John Smith">
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold small text-uppercase">Login ID</label>
                <input type="text" name="login_id" class="form-control form-control-modern" required placeholder="Unique username">
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold small text-uppercase">Email Address</label>
                <input type="email" name="email" class="form-control form-control-modern" required placeholder="staff@clinic.com">
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold small text-uppercase">Password</label>
                <input type="password" name="password" class="form-control form-control-modern" required placeholder="Min 6 characters">
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold small text-uppercase">Role</label>
                <select name="role" class="form-select form-control-modern" id="roleSelect" onchange="toggleSpec(this.value)">
                    <option value="doctor">Doctor</option>
                    <option value="receptionist">Receptionist</option>
                </select>
            </div>
            <div class="mb-4" id="specField">
                <label class="form-label fw-bold small text-uppercase">Specialization</label>
                <input type="text" name="specialization" class="form-control form-control-modern" placeholder="e.g. Cardiologist">
            </div>
            <button type="submit" class="btn w-100 py-3 rounded-4 fw-bold shadow-sm" style="background: linear-gradient(135deg, #0ea5e9, #38bdf8); border: none; color: white;">
                Create Account
            </button>
        </form>
    </div>
</div>

<script>
    function toggleSpec(role) {
        document.getElementById('specField').style.display = (role === 'doctor') ? 'block' : 'none';
    }
    
    function toggleEditSpec(id, role) {
        document.getElementById('editSpecField' + id).style.display = (role === 'doctor') ? 'block' : 'none';
    }
</script>
@endsection
