@extends('layouts.admin')

@section('title', 'Edit Patient — ' . $patient->name)

@section('content')
<style>
/* ── Admin Edit Page — Sky Blue & White ───────────────────────────── */
:root {
    --card-bg: #ffffff;
    --card-border: #bae6fd;
    --accent: #0ea5e9;
    --accent-glow: rgba(14,165,233,.18);
    --danger: #ef4444;
    --success: #22c55e;
    --text-primary: #0f172a;
    --text-muted: #64748b;
    --input-bg: #f0f9ff;
}

/* Page header */
.edit-header {
    display: flex; align-items: flex-start; justify-content: space-between;
    flex-wrap: wrap; gap: 1rem; margin-bottom: 2rem;
}
.edit-header-left h1 {
    font-size: 1.6rem; font-weight: 700; margin: 0;
    background: linear-gradient(135deg, #0369a1, #0ea5e9);
    -webkit-background-clip: text; -webkit-text-fill-color: transparent;
}
.edit-header-left p { color: var(--text-muted); font-size: .88rem; margin: .3rem 0 0; }
.btn-back {
    display: inline-flex; align-items: center; gap: .4rem;
    padding: .45rem 1rem; border-radius: 10px;
    background: #f0f9ff; border: 1px solid #bae6fd;
    color: #0369a1; text-decoration: none; font-size: .85rem;
    font-weight: 600; transition: background .2s, color .2s;
}
.btn-back:hover { background: #e0f2fe; color: #0ea5e9; }

/* Section cards */
.section-card {
    background: #fff;
    border: 1px solid #bae6fd;
    border-radius: 20px;
    overflow: hidden;
    margin-bottom: 1.5rem;
    box-shadow: 0 4px 12px rgba(14,165,233,0.06);
}
.section-header {
    display: flex; align-items: center; gap: .75rem;
    padding: 1.1rem 1.5rem;
    border-bottom: 1px solid #e0f2fe;
    background: #f0f9ff;
}
.section-icon {
    width: 36px; height: 36px; border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1rem;
}
.icon-reception { background: #e0f2fe; }
.icon-doctor    { background: #e0f2fe; }
.section-header-text h2 { font-size: 1rem; font-weight: 700; margin: 0; color: #0369a1; }
.section-header-text p  { font-size: .78rem; color: var(--text-muted); margin: 0; }
.section-body { padding: 1.5rem; }

/* Form fields */
.form-row { display: grid; gap: 1.25rem; margin-bottom: 1.25rem; }
.form-row-2 { grid-template-columns: 1fr 1fr; }
.form-row-3 { grid-template-columns: 1fr 1fr 1fr; }
@media (max-width: 640px) {
    .form-row-2, .form-row-3 { grid-template-columns: 1fr; }
}

.field label {
    display: block; font-size: .75rem; font-weight: 700;
    color: #0ea5e9; text-transform: uppercase;
    letter-spacing: .06em; margin-bottom: .4rem;
}
.field input,
.field select,
.field textarea {
    width: 100%; background: #f0f9ff;
    border: 1.5px solid #bae6fd; border-radius: 10px;
    color: var(--text-primary); padding: .6rem .9rem;
    font-size: .9rem; transition: border-color .2s, box-shadow .2s;
    outline: none; resize: vertical;
    font-family: 'Outfit', sans-serif;
}
.field input:focus,
.field select:focus,
.field textarea:focus {
    border-color: #0ea5e9;
    box-shadow: 0 0 0 3px rgba(14,165,233,.15);
    background: #fff;
}
.field select option { background: #fff; }
.field .is-invalid { border-color: var(--danger) !important; }
.field .err { color: #dc2626; font-size: .78rem; margin-top: .3rem; }

/* Checkbox toggle */
.toggle-wrap {
    display: flex; align-items: center; gap: .75rem;
    background: #f0f9ff; border: 1.5px solid #bae6fd;
    border-radius: 12px; padding: .85rem 1rem; cursor: pointer;
    transition: border-color .2s;
}
.toggle-wrap:hover { border-color: #0ea5e9; }
.toggle-wrap input[type=checkbox] { display: none; }
.toggle-pill {
    width: 46px; height: 24px; border-radius: 999px;
    background: #bae6fd; flex-shrink: 0;
    position: relative; transition: background .25s;
}
.toggle-pill::after {
    content: ''; position: absolute;
    top: 3px; left: 3px;
    width: 18px; height: 18px; border-radius: 50%;
    background: #fff; transition: left .25s;
    box-shadow: 0 1px 3px rgba(0,0,0,0.2);
}
.toggle-wrap input:checked ~ .toggle-pill { background: var(--success); }
.toggle-wrap input:checked ~ .toggle-pill::after { left: 25px; }
.toggle-label { font-size: .9rem; font-weight: 600; color: var(--text-primary); }
.toggle-sub   { font-size: .78rem; color: var(--text-muted); }

/* Save bar */
.save-bar {
    display: flex; align-items: center; justify-content: space-between;
    flex-wrap: wrap; gap: 1rem;
    background: #fff; border: 1px solid #bae6fd;
    border-radius: 16px; padding: 1.1rem 1.5rem; margin-top: 1rem;
    box-shadow: 0 2px 8px rgba(14,165,233,0.06);
}
.save-bar-left { font-size: .85rem; color: var(--text-muted); }
.btn-save {
    display: inline-flex; align-items: center; gap: .5rem;
    padding: .65rem 2rem; border-radius: 12px;
    background: linear-gradient(135deg, #0ea5e9, #38bdf8);
    border: none; color: #fff; font-size: .95rem; font-weight: 700;
    cursor: pointer; transition: opacity .2s, transform .15s;
    box-shadow: 0 4px 20px rgba(14,165,233,.35);
}
.btn-save:hover { opacity: .9; transform: translateY(-1px); }

/* Alert */
.alert-success-custom {
    background: #dcfce7; border: 1px solid #86efac;
    color: #15803d; padding: .85rem 1.2rem; border-radius: 12px;
    margin-bottom: 1.25rem; font-size: .9rem; font-weight: 500;
}
.alert-error-custom {
    background: #fee2e2; border: 1px solid #fca5a5;
    color: #991b1b; padding: .85rem 1.2rem; border-radius: 12px;
    margin-bottom: 1.25rem; font-size: .9rem;
}
</style>

{{-- Page header --}}
<div class="edit-header">
    <div class="edit-header-left">
        <h1>Edit Patient Record</h1>
        <p>Patient #{{ $patient->patient_uid ?: $patient->id }} &nbsp;·&nbsp; Registered {{ $patient->created_at->format('d M Y') }}</p>
    </div>
    <a href="{{ route('admin.patients.index') }}" class="btn-back">
        ← All Patients
    </a>
</div>

{{-- Flash messages --}}
@if(session('success'))
<div class="alert-success-custom">✓ {{ session('success') }}</div>
@endif

@if($errors->any())
<div class="alert-error-custom">
    <strong>Please fix the following errors:</strong>
    <ul style="margin:.5rem 0 0;padding-left:1.2rem;">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form action="{{ route('admin.patients.update', $patient->id) }}" method="POST" id="editForm">
    @csrf
    @method('PUT')

    {{-- ══════════════════════════════════════════════════════════════════ --}}
    {{-- SECTION A: Reception Details                                      --}}
    {{-- ══════════════════════════════════════════════════════════════════ --}}
    <div class="section-card">
        <div class="section-header">
            <div class="section-icon icon-reception">🏥</div>
            <div class="section-header-text">
                <h2>Reception Details</h2>
                <p>Patient intake fields managed by the receptionist</p>
            </div>
        </div>
        <div class="section-body">
            {{-- Row 1: Name, Phone, Email --}}
            <div class="form-row form-row-3">
                <div class="field">
                    <label for="name">Full Name *</label>
                    <input type="text" id="name" name="name"
                           value="{{ old('name', $patient->name) }}"
                           class="{{ $errors->has('name') ? 'is-invalid' : '' }}"
                           required>
                    @error('name')<div class="err">{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label for="phone">Phone</label>
                    <div class="input-group">
                        <input type="text" id="phone" name="phone"
                               value="{{ old('phone', $patient->phone) }}"
                               class="{{ $errors->has('phone') ? 'is-invalid' : '' }}"
                               style="border-top-right-radius: 0; border-bottom-right-radius: 0; background:#f0f9ff; border:1.5px solid #bae6fd; border-right:none;">
                        <span class="input-group-text" style="background:#f0f9ff; border:1.5px solid #bae6fd; border-left:none; border-radius:0 10px 10px 0;">
                            @if($patient->is_phone_verified)
                                <i class="bi bi-patch-check-fill text-success" title="Verified"></i>
                            @else
                                <i class="bi bi-patch-exclamation-fill text-warning" title="Not Verified"></i>
                            @endif
                        </span>
                    </div>
                    @error('phone')<div class="err">{{ $message }}</div>@enderror
                    <input type="hidden" name="is_phone_verified" value="{{ $patient->is_phone_verified ? 1 : 0 }}">
                </div>
                <div class="field">
                    <label for="email">Email</label>
                    <div class="input-group">
                        <input type="email" id="email" name="email"
                               value="{{ old('email', $patient->email) }}"
                               class="{{ $errors->has('email') ? 'is-invalid' : '' }}"
                               style="border-top-right-radius: 0; border-bottom-right-radius: 0;">
                        <span class="input-group-text" style="background:#f0f9ff; border:1.5px solid #bae6fd; border-left:none;">
                            @if($patient->is_email_verified)
                                <i class="bi bi-patch-check-fill text-success" title="Verified"></i>
                            @else
                                <i class="bi bi-patch-exclamation-fill text-warning" title="Not Verified"></i>
                            @endif
                        </span>
                    </div>
                    @error('email')<div class="err">{{ $message }}</div>@enderror
                    <input type="hidden" name="is_email_verified" value="{{ $patient->is_email_verified ? 1 : 0 }}">
                </div>
            </div>

            {{-- Row 2: Age, Booking Status, Doctor --}}
            <div class="form-row form-row-3">
                <div class="field">
                    <label for="age">Age</label>
                    <input type="number" id="age" name="age" min="0" max="150"
                           value="{{ old('age', $patient->age) }}"
                           class="{{ $errors->has('age') ? 'is-invalid' : '' }}">
                    @error('age')<div class="err">{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label for="booking_status">Booking Status *</label>
                    <select id="booking_status" name="booking_status">
                        @foreach(['submitted','booked','waiting','cancelled'] as $s)
                            <option value="{{ $s }}"
                                @selected(old('booking_status', $patient->booking_status) === $s)>
                                {{ ucfirst($s) }}
                            </option>
                        @endforeach
                    </select>
                    @error('booking_status')<div class="err">{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label for="doctor_id">Assigned Doctor</label>
                    <select id="doctor_id" name="doctor_id">
                        <option value="">— Unassigned —</option>
                        @foreach($doctors as $doctor)
                            <option value="{{ $doctor->id }}"
                                @selected(old('doctor_id', $patient->doctor_id) == $doctor->id)>
                                Dr. {{ $doctor->name }}
                                @if($doctor->specialization) ({{ $doctor->specialization }}) @endif
                            </option>
                        @endforeach
                    </select>
                    @error('doctor_id')<div class="err">{{ $message }}</div>@enderror
                </div>
            </div>

            {{-- Row 3: Health Problem --}}
            <div class="form-row">
                <div class="field">
                    <label for="health_problem">Health Problem / Chief Complaint</label>
                    <textarea id="health_problem" name="health_problem" rows="4"
                              class="{{ $errors->has('health_problem') ? 'is-invalid' : '' }}">{{ old('health_problem', $patient->health_problem) }}</textarea>
                    @error('health_problem')<div class="err">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════════════════════════ --}}
    {{-- SECTION B: Doctor Notes                                           --}}
    {{-- ══════════════════════════════════════════════════════════════════ --}}
    <div class="section-card">
        <div class="section-header">
            <div class="section-icon icon-doctor">🩺</div>
            <div class="section-header-text">
                <h2>Doctor Notes</h2>
                <p>Clinical details filled in by the attending doctor</p>
            </div>
        </div>
        <div class="section-body">
            {{-- Row 1: Diagnosis & Prescription side by side --}}
            <div class="form-row">
                <div class="field">
                    <label for="diagnosis">Diagnosis</label>
                    <textarea id="diagnosis" name="diagnosis" rows="5"
                              class="{{ $errors->has('diagnosis') ? 'is-invalid' : '' }}">{{ old('diagnosis', $patient->diagnosis) }}</textarea>
                    @error('diagnosis')<div class="err">{{ $message }}</div>@enderror
                </div>
            </div>

            {{-- Medicines --}}
            <div class="form-row" style="margin-bottom:1.25rem;">
                <div class="field">
                    <label for="medicines">Medicines</label>
                    <input type="text" id="medicines" name="medicines"
                           placeholder="e.g. Paracetamol 500mg, Amoxicillin 250mg"
                           value="{{ old('medicines', is_array($patient->medicines) ? implode(', ', $patient->medicines) : $patient->medicines) }}"
                           class="{{ $errors->has('medicines') ? 'is-invalid' : '' }}">
                    <div style="font-size:.75rem;color:var(--text-muted);margin-top:.35rem;">Separate medicines with commas</div>
                    @error('medicines')<div class="err">{{ $message }}</div>@enderror
                </div>
            </div>

            {{-- Completed toggle --}}
            <label class="toggle-wrap" for="is_completed">
                <input type="checkbox" id="is_completed" name="is_completed" value="1"
                       @if(old('is_completed', $patient->is_completed)) checked @endif>
                <span class="toggle-pill"></span>
                <span>
                    <div class="toggle-label">Mark as Completed</div>
                    <div class="toggle-sub">Indicates the consultation is finished</div>
                </span>
            </label>
        </div>
    </div>

    {{-- Save bar --}}
    <div class="save-bar">
        <span class="save-bar-left">All changes are saved immediately to the database.</span>
        <div style="display:flex;gap:.75rem;align-items:center;">
            {{-- Option 1: Print the digital prescription/report page --}}
            <a href="{{ route('admin.patients.report', $patient->id) }}?print=true" target="_blank" class="btn-back" style="color: #0ea5e9; border-color: #bae6fd;">
                <i class="bi bi-printer-fill me-1"></i>
                Print Medical Report
            </a>

            {{-- Option 2: Download the uploaded PDF (scans, labs, etc.) if it exists --}}
            @if($patient->report_file && count((array)$patient->report_file) > 0)
                {{-- Single Download (Latest) --}}
                <a href="{{ asset('storage/' . collect((array)$patient->report_file)->last()) }}" target="_blank" class="btn-back" style="background: #e0f2fe; color: #0369a1; border-color: #bae6fd;">
                    <i class="bi bi-file-earmark-pdf-fill me-1"></i>
                    Download Lab Report
                </a>

                {{-- ZIP Download --}}
                <a href="{{ route('doctor.patient.download-zip', $patient->id) }}" class="btn-back" style="color: #64748b; border-color: #dee2e6;">
                    <i class="bi bi-file-earmark-zip-fill me-1"></i>
                    Download Lab Report (ZIP)
                </a>
            @endif

            <a href="{{ route('admin.patients.index') }}" class="btn-back">Discard</a>
            <button type="submit" class="btn-save">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                Save All Changes
            </button>
        </div>
    </div>
</form>

<script>
/* Make toggle-wrap label work properly with the custom toggle */
document.querySelectorAll('.toggle-wrap').forEach(function(wrap) {
    wrap.addEventListener('click', function(e) {
        if (e.target.tagName === 'INPUT') return;
        var cb = wrap.querySelector('input[type=checkbox]');
        cb.checked = !cb.checked;
    });
});
</script>
@endsection
