<style>
    .form-label-modern {
        font-size: 0.72rem;
        font-weight: 800;
        color: var(--sky-accent);
        text-transform: uppercase;
        letter-spacing: 0.1em;
        margin-bottom: 0.75rem;
        display: block;
    }

    .form-control-glass {
        background: rgba(255, 255, 255, 0.5);
        border: 2px solid rgba(14, 165, 233, 0.1);
        border-radius: 16px;
        padding: 1rem 1.25rem;
        font-size: 1rem;
        font-weight: 500;
        transition: all 0.3s;
        color: #1e293b;
    }

    .form-control-glass:focus {
        background: #fff;
        border-color: var(--sky-accent);
        box-shadow: 0 0 0 5px rgba(14, 165, 233, 0.1);
        outline: none;
    }

    .form-control-glass::placeholder {
        color: #94a3b8;
        font-weight: 400;
    }

    .btn-add-phone {
        background: rgba(14, 165, 233, 0.05);
        color: var(--sky-accent);
        border: 2px dashed rgba(14, 165, 233, 0.2);
        border-radius: 16px;
        padding: 0.8rem;
        font-size: 0.85rem;
        font-weight: 700;
        width: 100%;
        margin-top: 1rem;
        transition: all 0.3s;
    }

    .btn-add-phone:hover {
        background: rgba(14, 165, 233, 0.1);
        border-color: var(--sky-accent);
        transform: translateY(-2px);
    }

    .phone-input-group {
        display: flex;
        gap: 0.75rem;
        margin-bottom: 0.75rem;
        animation: slideIn 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }

    @keyframes slideIn {
        from { opacity: 0; transform: translateX(-20px); }
        to { opacity: 1; transform: translateX(0); }
    }
</style>

<div class="row g-4">
    <div class="col-md-6">
        <label class="form-label-modern">Clinic / Branch Name</label>
        <input type="text" name="name" class="form-control-glass w-100" 
               value="{{ old('name', $branch->name ?? '') }}" placeholder="e.g., ClinicDash Premium Center" required>
    </div>
    <div class="col-md-3">
        <label class="form-label-modern">Branch Type</label>
        <select name="type" class="form-control-glass w-100" required>
            <option value="Main Clinic" {{ (old('type', $branch->type ?? '') == 'Main Clinic') ? 'selected' : '' }}>Main Clinic</option>
            <option value="Branch" {{ (old('type', $branch->type ?? '') == 'Branch') ? 'selected' : '' }}>Branch</option>
            <option value="Laboratory" {{ (old('type', $branch->type ?? '') == 'Laboratory') ? 'selected' : '' }}>Laboratory</option>
        </select>
    </div>
    <div class="col-md-3">
        <label class="form-label-modern">Official Email</label>
        <input type="email" name="email" class="form-control-glass w-100" 
               value="{{ old('email', $branch->email ?? '') }}" placeholder="contact@clinic.com">
    </div>

    <div class="col-md-7">
        <label class="form-label-modern">Physical Address</label>
        <textarea name="address" class="form-control-glass w-100" rows="4" required 
                  placeholder="Street, Building, City, ZIP Code">{{ old('address', $branch->address ?? '') }}</textarea>
    </div>

    <div class="col-md-5">
        <label class="form-label-modern">Contact Numbers</label>
        <div id="phone-container-{{ $branch->id ?? 'new' }}">
            @php 
                $phones = old('phone_numbers', $branch->phone_numbers ?? ['']);
                if(empty($phones)) $phones = [''];
            @endphp
            @foreach($phones as $phone)
            <div class="phone-input-group">
                <input type="text" name="phone_numbers[]" class="form-control-glass flex-grow-1" 
                       value="{{ $phone }}" placeholder="Mobile Number">
                @if(!$loop->first)
                <button type="button" class="btn btn-outline-danger px-3 rounded-4 border-2" onclick="this.parentElement.remove()">
                    <i class="bi bi-x-lg"></i>
                </button>
                @endif
            </div>
            @endforeach
        </div>
        <button type="button" class="btn-add-phone" onclick="addPhoneField('{{ $branch->id ?? 'new' }}')">
            <i class="bi bi-plus-lg me-2"></i> Add Another Mobile Number
        </button>
    </div>

    <div class="col-12">
        <label class="form-label-modern">Google Maps Navigation Link</label>
        <div class="input-group">
            <span class="input-group-text bg-transparent border-0 ps-0 text-sky-accent"><i class="bi bi-link-45deg fs-4"></i></span>
            <input type="url" name="direction_url" class="form-control-glass w-100" 
                   value="{{ old('direction_url', $branch->direction_url ?? '') }}" 
                   placeholder="https://maps.google.com/?q=...">
        </div>
        <p class="text-muted small mt-3 ms-1"><i class="bi bi-info-circle-fill me-2 opacity-50"></i> This link will be used for the "Get Direction" button on the patient portal.</p>
    </div>
</div>
