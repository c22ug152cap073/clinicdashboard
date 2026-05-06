<div class="row g-4">
    <div class="col-md-6">
        <label class="form-label-modern">Clinic / Branch Name</label>
        <input type="text" name="name" class="form-control-modern" 
               value="{{ old('name', $branch->name ?? '') }}" placeholder="e.g., Central Medical Clinic" required>
    </div>
    <div class="col-md-3">
        <label class="form-label-modern">Branch Type</label>
        <select name="type" class="form-control-modern form-select" required>
            <option value="Head Office" {{ (old('type', $branch->type ?? '') == 'Head Office') ? 'selected' : '' }}>Head Office</option>
            <option value="Branch" {{ (old('type', $branch->type ?? '') == 'Branch') ? 'selected' : '' }}>Branch</option>
            <option value="Laboratory" {{ (old('type', $branch->type ?? '') == 'Laboratory') ? 'selected' : '' }}>Laboratory</option>
        </select>
    </div>
    <div class="col-md-3">
        <label class="form-label-modern">Email Support</label>
        <input type="email" name="email" class="form-control-modern" 
               value="{{ old('email', $branch->email ?? '') }}" placeholder="admin@clinic.com">
    </div>

    <div class="col-md-8">
        <label class="form-label-modern">Full Address</label>
        <textarea name="address" class="form-control-modern" rows="4" required 
                  placeholder="Street name, Building, City, ZIP code">{{ old('address', $branch->address ?? '') }}</textarea>
    </div>

    <div class="col-md-4">
        <label class="form-label-modern">Mobile Numbers (Dynamic)</label>
        <div id="phone-container-{{ $branch->id ?? 'new' }}">
            @php 
                $phones = old('phone_numbers', $branch->phone_numbers ?? ['']);
                if(empty($phones)) $phones = [''];
            @endphp
            @foreach($phones as $phone)
            <div class="phone-input-group">
                <input type="text" name="phone_numbers[]" class="form-control-modern flex-grow-1" 
                       value="{{ $phone }}" placeholder="+1 (555) 000-0000">
                @if(!$loop->first)
                <button type="button" class="btn btn-outline-danger px-3 rounded-3" onclick="this.parentElement.remove()">
                    <i class="bi bi-x"></i>
                </button>
                @endif
            </div>
            @endforeach
        </div>
        <button type="button" class="btn-add-phone" onclick="addPhoneField('{{ $branch->id ?? 'new' }}')">
            <i class="bi bi-plus"></i> Add Another Mobile
        </button>
    </div>

    <div class="col-12">
        <label class="form-label-modern">Google Maps Direction URL</label>
        <input type="url" name="direction_url" class="form-control-modern" 
               value="{{ old('direction_url', $branch->direction_url ?? '') }}" 
               placeholder="https://maps.google.com/...">
    </div>
</div>
