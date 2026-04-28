<div class="staff-card-modern">
    <div class="staff-actions">
        <button class="btn btn-sm btn-light rounded-pill px-3 shadow-sm border" 
                data-bs-toggle="offcanvas" data-bs-target="#offcanvasEditStaff{{ $s->id }}">
            <i class="bi bi-pencil-fill text-primary"></i>
        </button>
        <form action="{{ route('admin.staff.destroy', $s->id) }}" method="POST" onsubmit="return confirm('Remove this staff member?')">
            @csrf @method('DELETE')
            <button class="btn btn-sm btn-light rounded-pill px-3 shadow-sm border">
                <i class="bi bi-trash3-fill text-danger"></i>
            </button>
        </form>
    </div>

    <div class="staff-avatar-wrapper">
        {{ substr($s->name, 0, 1) }}
    </div>

    <span class="staff-role-badge badge-{{ $s->role }}">
        {{ ucfirst($s->role) }}
    </span>

    <h5 class="fw-bold mb-1">{{ $s->name }}</h5>
    <p class="text-muted small mb-3">
        @if($s->role === 'doctor')
            {{ $s->specialization ?: 'General Physician' }}
        @else
            Clinic Operations
        @endif
    </p>

    <div class="d-flex align-items-center gap-2 pt-3 border-top mt-auto">
        <i class="bi bi-person-badge text-muted"></i>
        <code class="small text-primary">{{ $s->login_id }}</code>
    </div>
</div>
