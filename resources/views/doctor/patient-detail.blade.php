@extends('layouts.admin')

@section('title', 'Clinical Review: ' . $patient->name)

@section('content')
<style>
    .clinical-split-container {
        display: grid;
        grid-template-columns: 350px 1fr;
        gap: 2rem;
        height: calc(100vh - 160px);
    }
    .profile-sidebar {
        background: #fff;
        border: 1px solid #bae6fd;
        border-radius: 24px;
        padding: 2rem;
        overflow-y: auto;
    }
    .medical-form-area {
        background: #fff;
        border: 1px solid #bae6fd;
        border-radius: 24px;
        padding: 2.5rem;
        overflow-y: auto;
    }
    .form-group-modern {
        margin-bottom: 2rem;
    }
    .status-badge-live {
        padding: 0.5rem 1.25rem;
        border-radius: 99px;
        font-weight: 800;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }
    .badge-pending { background: #fef3c7; color: #d97706; }
    .badge-completed { background: #dcfce7; color: #16a34a; }

    .medicine-tag {
        display: inline-block;
        padding: 0.25rem 0.75rem;
        background: #f1f5f9;
        border-radius: 8px;
        font-size: 0.85rem;
        margin-right: 0.5rem;
        margin-bottom: 0.5rem;
    }
    .report-link-modern {
        transition: all 0.2s;
        border: 1px solid transparent;
    }
    .report-link-modern:hover {
        background: #f0f9ff !important;
        border-color: #bae6fd !important;
        transform: translateX(4px);
    }
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold m-0">Clinical Review</h2>
        <p class="text-muted m-0">In-depth medical assessment for {{ $patient->name }}</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('doctor.patient.report', $patient->id) }}?print=true" target="_blank" class="btn btn-outline-primary rounded-pill px-4 fw-bold shadow-sm">
            <i class="bi bi-printer-fill me-1"></i> Print Page
        </a>
        <span class="status-badge-live {{ $patient->is_completed ? 'badge-completed' : 'badge-pending' }}">
            ● {{ $patient->is_completed ? 'Completed' : 'Review In Progress' }}
        </span>
        <button type="button" onclick="document.getElementById('clinicalNotesForm').submit()" class="btn rounded-pill px-4 fw-bold shadow-sm" style="background: linear-gradient(135deg, #0ea5e9, #38bdf8); color: white; border: none;">
            Save Changes
        </button>
    </div>
</div>

<div class="clinical-split-container">
    {{-- Left Sidebar: Patient Summary --}}
    <div class="profile-sidebar shadow-sm">
        <div class="text-center mb-4">
            <div style="width: 80px; height: 80px; border-radius: 20px; background: #e0f2fe; margin: 0 auto 1rem; display: flex; align-items: center; justify-content: center; font-size: 2rem; font-weight: 800; color: #0ea5e9;">
                {{ substr($patient->name, 0, 1) }}
            </div>
            <h5 class="fw-bold m-0">{{ $patient->name }}</h5>
            <p class="text-muted small">UID: #{{ $patient->patient_uid ?: $patient->id }}</p>
        </div>

        <div class="mb-4">
            <label class="form-label-modern">Demographics</label>
            <div class="p-3 bg-light rounded-4">
                <div class="d-flex justify-content-between mb-2">
                    <span class="small text-muted">Age:</span>
                    <span class="small fw-bold">{{ $patient->age }} Years</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="small text-muted">Sex:</span>
                    <span class="small fw-bold">{{ $patient->sex ?? 'Not Specified' }}</span>
                </div>
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label-modern">Contact Details</label>
            <div class="p-3 rounded-4" style="background: #f0f9ff;">
                <p class="small m-0"><i class="bi bi-telephone-fill me-2" style="color: #0ea5e9;"></i> {{ $patient->phone ?: 'No phone' }}</p>
                <p class="small m-0 mt-2"><i class="bi bi-envelope-fill me-2" style="color: #0ea5e9;"></i> {{ $patient->email ?: 'No email' }}</p>
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label-modern">History & Symptoms</label>
            <p class="small text-muted p-3 border rounded-4 bg-light-subtle">
                {{ $patient->health_problem ?: 'No clinical symptoms recorded yet.' }}
            </p>
        </div>

        <div class="d-grid gap-2">
            @php $reportCount = count((array)$patient->report_file); @endphp
            @if($reportCount > 0)
                @if($reportCount === 1)
                    {{-- Single Download (Only one file exists) --}}
                    <a href="{{ asset('storage/' . collect((array)$patient->report_file)->first()) }}" target="_blank" class="btn w-100 rounded-pill fw-bold small py-2 shadow-sm" style="background: linear-gradient(135deg, #0ea5e9, #38bdf8); color: white; border: none;">
                        <i class="bi bi-file-earmark-pdf-fill me-2"></i> Download Lab Report
                    </a>
                @elseif($reportCount > 1)
                    {{-- ZIP Download (Multiple files exist) --}}
                    <a href="{{ route('doctor.patient.download-zip', $patient->id) }}" class="btn w-100 rounded-pill fw-bold small py-2 border-2" style="border-color: #bae6fd; color: #0369a1; background: #f0f9ff;">
                        <i class="bi bi-file-earmark-zip-fill me-2"></i> Download Lab Report (ZIP)
                    </a>
                @endif
                    
                <div class="mt-2">
                    <p class="small fw-bold text-muted mb-2 text-uppercase" style="font-size: 0.65rem;">Individual Reports</p>
                    @foreach((array)$patient->report_file as $index => $file)
                        <a href="{{ asset('storage/' . $file) }}" target="_blank" class="d-flex align-items-center gap-2 p-2 rounded-3 text-decoration-none bg-light-subtle report-link-modern mb-1">
                            <i class="bi bi-file-earmark-pdf text-danger"></i>
                            <span class="small fw-semibold text-truncate" style="max-width: 180px;">Report #{{ $index + 1 }}</span>
                            <i class="bi bi-download ms-auto text-muted"></i>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="alert alert-warning small py-2 rounded-4 mb-0 text-center">
                    <i class="bi bi-exclamation-circle me-1"></i> Lab Report Required
                </div>
            @endif
        </div>
    </div>

    {{-- Right Area: Clinical Form --}}
    <div class="medical-form-area shadow-sm">
        <form id="clinicalNotesForm" action="{{ route('doctor.patient.update', $patient->id) }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-group-modern">
                <label class="form-label-modern">1. Clinical Observation (Symptoms)</label>
                <textarea name="health_problem" class="form-control form-control-modern w-100" rows="3" placeholder="Update or expand on patient symptoms...">{{ old('health_problem', $patient->health_problem) }}</textarea>
            </div>

            <div class="form-group-modern">
                <label class="form-label-modern">2. Formal Diagnosis</label>
                <textarea name="diagnosis" class="form-control form-control-modern w-100" rows="3" placeholder="What is your medical diagnosis?">{{ old('diagnosis', $patient->diagnosis) }}</textarea>
            </div>

            <div class="row g-4">
                <div class="col-md-12">
                    <div class="form-group-modern">
                        <label class="form-label-modern">3. Recommended Medicines List</label>
                        <textarea name="medicines" class="form-control form-control-modern w-100" rows="4" placeholder="Tab A (1-0-1), Syrup B (5ml), etc.">{{ old('medicines', is_array($patient->medicines) ? implode(', ', $patient->medicines) : $patient->medicines) }}</textarea>
                        <small class="text-muted mt-2 d-block">Tip: Separate with commas for better formatting (e.g. Paracetamol, Amoxicillin).</small>
                    </div>
                </div>
            </div>

            <div class="row g-4 mb-4">
                <div class="col-md-6">
                    <div class="form-group-modern mb-0">
                        <label class="form-label-modern">4. Laboratory Reports <span class="text-muted">(Multiple Allowed)</span></label>
                        
                        {{-- Persistent Download/Status Area --}}
                        <div class="p-3 rounded-4 mb-3 border-2" style="background: #f8fafc; border: 2px dashed #e2e8f0;">
                            @php $reportCount = count((array)$patient->report_file); @endphp
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="small fw-bold text-muted text-uppercase">Current Reports</span>
                                <span class="badge {{ $reportCount > 0 ? 'bg-info' : 'bg-secondary' }} rounded-pill">{{ $reportCount }} Files</span>
                            </div>

                            <div class="d-flex flex-wrap gap-2">
                                @if($reportCount > 0)
                                    @if($reportCount === 1)
                                        <a href="{{ asset('storage/' . collect((array)$patient->report_file)->first()) }}" target="_blank" class="btn btn-sm btn-info rounded-pill px-4 fw-bold text-white shadow-sm">
                                            <i class="bi bi-file-earmark-pdf-fill me-1"></i> Download Report
                                        </a>
                                    @else
                                        <a href="{{ route('doctor.patient.download-zip', $patient->id) }}" class="btn btn-sm btn-primary rounded-pill px-4 fw-bold text-white shadow-sm">
                                            <i class="bi bi-file-earmark-zip-fill me-1"></i> Download All (ZIP)
                                        </a>
                                    @endif
                                @else
                                    <button type="button" class="btn btn-sm btn-light rounded-pill px-4 fw-bold text-muted border disabled w-100">
                                        <i class="bi bi-cloud-slash me-1"></i> No Reports Available
                                    </button>
                                @endif
                            </div>
                        </div>

                        <div class="input-group mb-2">
                            <input type="file" name="report_files[]" class="form-control form-control-modern" accept=".pdf" multiple>
                        </div>
                        <small class="text-muted mt-1 d-block">You can select multiple PDF files at once.</small>
                    </div>
                </div>
                <div class="col-md-6 d-flex align-items-end">
                    <div class="form-check form-switch mb-3 bg-light p-3 rounded-4 w-100">
                        <input class="form-check-input ms-0 me-3" type="checkbox" name="is_completed" value="1" id="is_completed" @checked($patient->is_completed)>
                        <label class="form-check-label fw-bold" for="is_completed">Clinical Review Completed</label>
                    </div>
                </div>
            </div>

            <div class="d-flex flex-wrap gap-3 pt-4 border-top">
                <button type="submit" class="btn btn-lg px-5 rounded-pill fw-bold shadow" style="background: linear-gradient(135deg, #0ea5e9, #38bdf8); color: white; border: none;">
                    Update Medical Record
                </button>
                

            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    document.getElementById('clinicalNotesForm').addEventListener('submit', function() {
        Swal.fire({
            title: 'Updating Records',
            text: 'Storing clinical data and generating report...',
            allowOutsideClick: false,
            didOpen: () => { Swal.showLoading(); }
        });
    });
</script>
@endpush
@endsection