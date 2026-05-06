@extends('layouts.admin')

@section('title', 'Clinic Settings — Branch Management')

@section('content')
<div class="settings-page-wrapper">
    <style>
        /* ── Glassmorphism Design System ──────────────────────────── */
        :root {
            --glass-bg: rgba(255, 255, 255, 0.8);
            --glass-border: rgba(255, 255, 255, 0.5);
            --sky-accent: #0ea5e9;
            --sky-soft: rgba(14, 165, 233, 0.08);
            --success-gradient: linear-gradient(135deg, #10b981, #059669);
            --primary-gradient: linear-gradient(135deg, #0ea5e9, #2563eb);
            --card-shadow: 0 10px 40px rgba(0, 0, 0, 0.04);
            --hover-shadow: 0 20px 50px rgba(14, 165, 233, 0.1);
        }

        .settings-page-wrapper {
            background: radial-gradient(circle at top right, rgba(14, 165, 233, 0.1), transparent),
                        radial-gradient(circle at bottom left, rgba(14, 165, 233, 0.05), transparent);
            min-height: calc(100vh - 100px);
            padding: 2.5rem;
            border-radius: 30px;
        }

        .settings-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 3rem;
            flex-wrap: wrap;
            gap: 1.5rem;
            animation: fadeInDown 0.6s ease-out;
        }

        .settings-header h1 {
            font-size: 2.4rem;
            font-weight: 800;
            background: linear-gradient(135deg, #0369a1, #0ea5e9);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin: 0;
            letter-spacing: -0.03em;
        }

        /* ── Modern Branch Card Design ── */
        .branch-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(400px, 1fr));
            gap: 2rem;
        }

        .branch-card {
            background: var(--glass-bg);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid var(--glass-border);
            border-radius: 32px;
            padding: 2.5rem;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            display: flex;
            flex-direction: column;
            box-shadow: var(--card-shadow);
        }

        .branch-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--hover-shadow);
            border-color: rgba(14, 165, 233, 0.3);
        }

        .branch-card-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 2rem;
        }

        .branch-type-tag {
            background: var(--sky-soft);
            color: var(--sky-accent);
            padding: 0.5rem 1.25rem;
            border-radius: 999px;
            font-size: 0.75rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            border: 1px solid rgba(14, 165, 233, 0.1);
        }

        .branch-status-indicator {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: #10b981;
            box-shadow: 0 0 10px rgba(16, 185, 129, 0.4);
        }

        .branch-title {
            font-size: 1.5rem;
            font-weight: 800;
            color: #1e293b;
            margin-bottom: 0.5rem;
            line-height: 1.2;
        }

        .branch-meta {
            display: flex;
            flex-direction: column;
            gap: 0.85rem;
            margin-bottom: 2rem;
        }

        .meta-item {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            color: #64748b;
            font-size: 0.95rem;
            font-weight: 500;
        }

        .meta-item i {
            color: var(--sky-accent);
            font-size: 1.1rem;
        }

        .btn-add-branch {
            background: var(--primary-gradient);
            color: #fff;
            border: none;
            padding: 1rem 2rem;
            border-radius: 20px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 0.8rem;
            box-shadow: 0 10px 25px rgba(14, 165, 233, 0.3);
            transition: all 0.3s;
        }

        .btn-add-branch:hover {
            transform: scale(1.05) translateY(-3px);
            box-shadow: 0 15px 30px rgba(14, 165, 233, 0.4);
            color: #fff;
        }

        .card-actions {
            margin-top: auto;
            padding-top: 1.5rem;
            border-top: 1px solid rgba(0, 0, 0, 0.04);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .btn-action-outline {
            padding: 0.75rem 1.5rem;
            border-radius: 14px;
            font-weight: 700;
            font-size: 0.9rem;
            transition: all 0.2s;
            border: 2px solid transparent;
        }

        .btn-delete {
            color: #ef4444;
            background: rgba(239, 68, 68, 0.05);
        }

        .btn-delete:hover {
            background: #ef4444;
            color: #fff;
        }

        .btn-save {
            background: var(--sky-soft);
            color: var(--sky-accent);
        }

        .btn-save:hover {
            background: var(--sky-accent);
            color: #fff;
        }

        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .empty-state {
            grid-column: 1 / -1;
            background: var(--glass-bg);
            border: 2px dashed rgba(14, 165, 233, 0.2);
            border-radius: 40px;
            padding: 6rem 2rem;
            text-align: center;
        }
    </style>
    </style>

    <div class="settings-header">
        <div>
            <h1>Clinic Settings</h1>
            <p class="text-muted m-0 mt-1" style="font-size: 1.05rem;">Manage your clinic branches, locations, and global contact details</p>
        </div>
        <button type="button" class="btn-add-branch" onclick="duplicateBranchForm()">
            <i class="bi bi-plus-lg" style="font-size: 1.2rem;"></i> Add New Branch
        </button>
    </div>

    @if(session('success'))
    <div class="alert alert-success border-0 shadow-lg rounded-4 mb-5 p-3 px-4 d-flex align-items-center" style="background: rgba(16, 185, 129, 0.1); backdrop-filter: blur(10px);">
        <i class="bi bi-check-circle-fill fs-4 me-3 text-success"></i> 
        <span class="fw-bold text-success">{{ session('success') }}</span>
    </div>
    @endif

    {{-- Dynamic Branch Form Template (Hidden) --}}
    <template id="branchFormTemplate">
        <div class="branch-card new-branch-entry">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="fw-800 m-0" style="color: var(--sky-accent);">New Clinic Branch</h4>
                <button type="button" class="btn-close shadow-none" onclick="this.closest('.branch-card').remove()"></button>
            </div>
            <form action="{{ route('admin.branches.store') }}" method="POST">
                @csrf
                @include('admin.branches.partials.form-fields', ['branch' => null])
                <div class="form-actions">
                    <span class="text-muted small italic">* Fill all required fields to create this branch</span>
                    <div class="d-flex gap-3">
                        <button type="button" class="btn btn-link text-decoration-none text-muted fw-bold" onclick="this.closest('.branch-card').remove()">Discard</button>
                        <button type="submit" class="btn btn-primary px-5 py-3 rounded-4 fw-bold shadow-lg" style="background: var(--primary-gradient); border: none;">Create Branch</button>
                    </div>
                </div>
            </form>
        </div>
    </template>

    <div id="dynamicBranchContainer">
        {{-- Existing Branches --}}
        @forelse($branches as $branch)
        <div class="branch-card">
            <span class="branch-badge">{{ $branch->type }}</span>
            
            <form action="{{ route('admin.branches.update', $branch->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                @include('admin.branches.partials.form-fields', ['branch' => $branch])

                <div class="btn-direction-centered">
                    @if($branch->direction_url)
                        <a href="{{ $branch->direction_url }}" target="_blank" class="btn-direction">
                            <i class="bi bi-geo-alt-fill"></i> Get Direction
                        </a>
                    @else
                        <button type="button" class="btn btn-outline-secondary rounded-4 px-4 py-2 border-dashed opacity-50" disabled>
                            <i class="bi bi-geo-alt"></i> Set Direction URL to Enable
                        </button>
                    @endif
                </div>

                <div class="form-actions mt-5">
                    <button type="button" class="btn btn-outline-danger px-4 py-2 rounded-4 fw-bold border-2" onclick="confirmDelete('{{ $branch->id }}')">
                        <i class="bi bi-trash3-fill me-2"></i> Remove Branch
                    </button>
                    <div class="d-flex gap-3 align-items-center">
                        <span class="text-muted small">Last updated: {{ $branch->updated_at->diffForHumans() }}</span>
                        <button type="submit" class="btn btn-primary px-5 py-3 rounded-4 fw-bold shadow-lg" style="background: var(--primary-gradient); border: none;">Save Changes</button>
                    </div>
                </div>
            </form>

            <form id="delete-form-{{ $branch->id }}" action="{{ route('admin.branches.destroy', $branch->id) }}" method="POST" style="display: none;">
                @csrf
                @method('DELETE')
            </form>
        </div>
        @empty
        <div class="empty-state">
            <div class="mb-4">
                <i class="bi bi-buildings-fill text-sky-accent opacity-25" style="font-size: 5rem;"></i>
            </div>
            <h3 class="fw-bold text-dark">No Branches Found</h3>
            <p class="text-muted mx-auto" style="max-width: 400px;">Your clinic needs at least one branch to manage appointments and staff. Click the button above to add your first location.</p>
        </div>
        @endforelse
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function duplicateBranchForm() {
        const template = document.getElementById('branchFormTemplate');
        const container = document.getElementById('dynamicBranchContainer');
        const clone = template.content.cloneNode(true);
        
        // Ensure new IDs for phone containers if any
        const newId = 'new_' + Date.now();
        const phoneContainer = clone.querySelector('[id^="phone-container-"]');
        if (phoneContainer) {
            phoneContainer.id = 'phone-container-' + newId;
            const addButton = clone.querySelector('.btn-add-phone');
            if (addButton) {
                addButton.setAttribute('onclick', `addPhoneField('${newId}')`);
            }
        }

        container.prepend(clone);
        container.firstElementChild.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    function addPhoneField(branchId) {
        const container = document.getElementById(`phone-container-${branchId}`);
        const newGroup = document.createElement('div');
        newGroup.className = 'phone-input-group';
        newGroup.innerHTML = `
            <input type="text" name="phone_numbers[]" class="form-control-modern flex-grow-1" placeholder="Mobile Number">
            <button type="button" class="btn btn-outline-danger px-3 rounded-4" onclick="this.parentElement.remove()">
                <i class="bi bi-x-lg"></i>
            </button>
        `;
        container.appendChild(newGroup);
    }

    function confirmDelete(id) {
        Swal.fire({
            title: 'Delete Branch?',
            text: "This action cannot be undone. All settings for this location will be lost.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Yes, delete it',
            cancelButtonText: 'Cancel',
            background: 'rgba(255, 255, 255, 0.95)',
            backdrop: `rgba(15, 23, 42, 0.4) blur(4px)`,
            customClass: {
                popup: 'rounded-5 border-0 shadow-lg',
                confirmButton: 'rounded-4 px-4 py-2 fw-bold',
                cancelButton: 'rounded-4 px-4 py-2 fw-bold'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById(`delete-form-${id}`).submit();
            }
        });
    }
</script>
@endsection

