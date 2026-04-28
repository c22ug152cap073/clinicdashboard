@extends('layouts.admin')

@section('title', 'Book Appointment — Terminal')

@section('content')
<style>
    /* Reception Dashboard Specific Styles */
    .reception-card-modern {
        background: #fff;
        border: 1px solid #bae6fd;
        border-radius: 32px;
        overflow: hidden;
        box-shadow: 0 4px 16px rgba(14, 165, 233, 0.08);
    }

    .reception-header-band {
        background: linear-gradient(135deg, #0ea5e9 0%, #0369a1 100%);
        padding: 2rem;
        color: white;
    }

    .reception-body {
        padding: 2.5rem;
    }

    .nav-pills-custom {
        background: #f0f9ff;
        padding: 6px;
        border-radius: 18px;
        border: 1px solid #bae6fd;
        margin-bottom: 2.5rem;
    }

    .nav-pills-custom .nav-link {
        border-radius: 14px;
        padding: 0.8rem 1.5rem;
        font-weight: 700;
        color: #64748b;
        transition: all 0.2s;
        border: none;
    }

    .nav-pills-custom .nav-link.active {
        background: linear-gradient(135deg, #0ea5e9, #38bdf8);
        color: #fff;
        box-shadow: 0 4px 12px rgba(14, 165, 233, 0.3);
    }

    .patient-id-pill {
        display: inline-block;
        padding: 0.4rem 1.2rem;
        background: #e0f2fe;
        color: #0369a1;
        border-radius: 99px;
        font-weight: 800;
        font-size: 0.85rem;
        margin-bottom: 1.5rem;
    }

    .report-badge-modern {
        background: #f0f9ff;
        color: #0ea5e9;
        border: 1px solid #bae6fd;
        padding: 0.3rem 0.8rem;
        border-radius: 12px;
        font-size: 0.75rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        text-decoration: none !important;
    }

    .report-badge-modern:hover {
        background: #0ea5e9;
        color: #fff;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(14, 165, 233, 0.2);
    }

    .no-report-badge {
        background: #f1f5f9;
        color: #94a3b8;
        padding: 0.3rem 0.8rem;
        border-radius: 12px;
        font-size: 0.75rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }
</style>



<div class="reception-card-modern">
    <div class="reception-header-band d-flex justify-content-between align-items-center">
        <div>
            <h4 class="fw-bold m-0">Book Appointment Terminal</h4>
            <p class="small m-0 opacity-75">Staff: {{ $user->name }}</p>
        </div>
        <div class="text-end">
            <h5 class="fw-bold m-0" id="liveClock">{{ now()->format('h:i A') }}</h5>
            <p class="small m-0 opacity-75">{{ now()->format('D, d M Y') }}</p>
        </div>
    </div>

    <div class="reception-body">
        @if(session('status'))
        <div class="alert alert-success border-0 shadow-sm mb-4 rounded-4">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('status') }}
        </div>
        @endif

        @if(session('error'))
        <div class="alert alert-danger border-0 shadow-sm mb-4 rounded-4">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
        </div>
        @endif

        @php
        $requestedType = request()->get('type');
        $defaultType = in_array($requestedType, ['new', 'old', 'online']) ? $requestedType : 'new';
        $pType = old('patient_type', $defaultType);
        @endphp

        {{-- ── Patient Type Tabs ────────────────────────────────── --}}
        @if(!session('show_assignment') && !session('no_doctor_available'))
        <ul class="nav nav-pills nav-pills-custom justify-content-center" id="pills-tab" role="tablist">
            <li class="nav-item flex-grow-1" role="presentation">
                <button class="nav-link w-100 {{ $pType === 'new' ? 'active' : '' }}"
                    onclick="setPatientType('new')" type="button">
                    <i class="bi bi-person-plus-fill me-2"></i> New Registration
                </button>
            </li>
            <li class="nav-item flex-grow-1" role="presentation">
                <button class="nav-link w-100 {{ $pType === 'old' ? 'active' : '' }}"
                    onclick="setPatientType('old')" type="button">
                    <i class="bi bi-person-check-fill me-2"></i> Returning Patient
                </button>
            </li>
            <li class="nav-item flex-grow-1" role="presentation">
                <button class="nav-link w-100 {{ $pType === 'online' ? 'active' : '' }}"
                    onclick="setPatientType('online')" type="button">
                    <i class="bi bi-globe2 me-2"></i> Online Bookings
                    @if($onlineBookings->count() > 0)
                    <span class="badge rounded-pill bg-danger ms-2">{{ $onlineBookings->count() }}</span>
                    @endif
                </button>
            </li>
        </ul>
        @endif

        <form method="post" action="{{ route('receptionist.patient.store') }}" id="reception-patient-form" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="patient_type" id="patient_type" value="{{ $pType }}">

            @if(!session('show_assignment') && !session('no_doctor_available'))


            <!-- NEW PATIENT SECTION -->
            <div id="newPatientSection" style="display: {{ $pType === 'new' ? 'block' : 'none' }};">
                <div class="text-center">
                    <span class="patient-id-pill" id="nextIdLabel">NEXT PATIENT ID: #{{ $nextPatientId }}</span>
                </div>

                <div class="mb-4">
                    <label for="name" class="form-label-modern">Full Name</label>
                    <div class="input-group-modern">
                        <i class="bi bi-person-fill"></i>
                        <input type="text" class="form-control form-control-modern @error('name') is-invalid @enderror"
                            id="name" name="name" value="{{ old('name') }}" placeholder="Enter patient's legal name" required>
                    </div>
                    @error('name')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-5">
                        <label for="phone" class="form-label-modern">Phone Number</label>
                        <div class="input-group-modern">
                            <i class="bi bi-telephone-fill"></i>
                            <input type="text" class="form-control form-control-modern @error('phone') is-invalid @enderror"
                                id="phone" name="phone" value="{{ old('phone') }}" placeholder="+1 234 567 890" required>
                        </div>
                        @error('phone')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-5">
                        <label for="email" class="form-label-modern">Email Address</label>
                        <div class="input-group-modern">
                            <i class="bi bi-envelope-fill"></i>
                            <input type="email" class="form-control form-control-modern @error('email') is-invalid @enderror"
                                id="email" name="email" value="{{ old('email') }}" placeholder="patient@example.com" required>
                        </div>
                        @error('email')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-2">
                        <label for="age" class="form-label-modern">Age</label>
                        <div class="input-group-modern">
                            <i class="bi bi-calendar-event-fill"></i>
                            <input type="number" class="form-control form-control-modern @error('age') is-invalid @enderror"
                                id="age" name="age" value="{{ old('age') }}" placeholder="Age" required>
                        </div>
                        @error('age')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="mb-4" id="symptomsSection_new">
                    <label for="symptoms_new" class="form-label-modern">Chief Complaint / Symptoms</label>
                    <textarea class="form-control form-control-modern @error('health_problem') is-invalid @enderror"
                        id="symptoms_new" name="health_problem" rows="2"
                        placeholder="Describe today's symptoms in detail..." style="background-color: #f8fafc;">{{ old('health_problem') }}</textarea>
                    @error('health_problem')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <!-- OLD PATIENT SECTION -->
            <div id="oldPatientSection" style="display: {{ $pType === 'old' ? 'block' : 'none' }};">
                        <div class="row g-2 mb-3">
                            <div class="col-md-3">
                                <label for="patient_id" class="form-label-modern">Registered Patient ID</label>
                                <div class="input-group-modern">
                                    <i class="bi bi-person-vcard-fill" style="font-size: 0.9rem; left: 0.75rem;"></i>
                                    <input type="text" class="form-control form-control-modern @error('patient_id') is-invalid @enderror"
                                        id="patient_id" name="patient_id" value="{{ old('patient_id') }}" placeholder="ID (e.g. 101)" style="padding-left: 2.2rem;">
                                </div>
                                @error('patient_id')<div class="invalid-feedback d-block" style="font-size: 0.7rem;">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-5">
                                <label class="form-label-modern">Verification Name</label>
                                <div class="input-group-modern">
                                    <i class="bi bi-check-circle-fill text-muted" id="verification_icon" style="font-size: 0.9rem; left: 0.75rem;"></i>
                                    <input type="text" class="form-control form-control-modern" readonly id="verification_name_input"
                                        placeholder="Searching..." style="background-color: #f8fafc; border-style: dashed; padding-left: 2.2rem;">
                                </div>
                            </div>
                        </div>
                        <div class="mb-3" id="symptomsSection_old" style="max-width: 800px;">
                            <label for="symptoms_old" class="form-label-modern">Current Symptoms</label>
                            <textarea class="form-control form-control-modern @error('health_problem') is-invalid @enderror"
                                id="symptoms_old" name="health_problem" rows="2"
                                placeholder="Describe today's symptoms..." style="background-color: #f8fafc;">{{ old('health_problem') }}</textarea>
                        </div>
                    </div>

                    {{-- ONLINE BOOKINGS SECTION --}}
                    <div id="onlinePatientSection" style="display: {{ $pType === 'online' ? 'block' : 'none' }};">
                        <div class="table-responsive bg-white rounded-4 border p-2">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="small fw-bold text-muted ps-3">Patient Name</th>
                                        <th class="small fw-bold text-muted">Contact Info</th>
                                        <th class="small fw-bold text-muted">Health Problem</th>
                                        <th class="small fw-bold text-muted text-end pe-3">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($onlineBookings as $booking)
                                    <tr>
                                        <td class="ps-3 fw-bold">
                                            {{ $booking->name }}
                                            <div class="small text-muted">Age: {{ $booking->age }}</div>
                                        </td>
                                        <td>
                                            <div class="small fw-semibold">{{ $booking->phone }}</div>
                                            <div class="small text-muted">{{ $booking->email }}</div>
                                        </td>
                                        <td>
                                            <div class="small text-muted" style="max-width: 250px;">{{ $booking->health_problem }}</div>
                                        </td>
                                        <td>
                                            @php $reports = (array)$booking->report_file; @endphp
                                            @if(count($reports) > 0)
                                            <div class="d-flex flex-column gap-2">
                                                @foreach($reports as $index => $file)
                                                <a href="{{ asset('storage/' . $file) }}" target="_blank" class="report-badge-modern">
                                                    <i class="bi bi-file-earmark-pdf-fill"></i>
                                                    <span>Report #{{ $index + 1 }}</span>
                                                    <i class="bi bi-eye ms-auto opacity-50"></i>
                                                </a>
                                                @endforeach
                                            </div>
                                            @else
                                            <div class="no-report-badge">
                                                <i class="bi bi-slash-circle"></i>
                                                <span>No Reports</span>
                                            </div>
                                            @endif
                                        </td>
                                        <td class="pe-3 text-end">
                                            <div class="d-flex gap-2 justify-content-end">
                                                <button type="button" class="btn btn-sm rounded-pill px-3 fw-bold text-white shadow-sm"
                                                    style="background: linear-gradient(135deg, #0ea5e9, #38bdf8); border: none; font-size: 0.75rem;"
                                                    onclick="preFillTriage({{ json_encode($booking) }})">
                                                    Assign Physician
                                                </button>

                                                <button type="button" class="btn btn-sm btn-outline-danger rounded-pill px-3 fw-bold shadow-sm"
                                                    style="font-size: 0.75rem; border-width: 2px;"
                                                    onclick="cancelWithReason({{ $booking->id }}, '{{ $booking->name }}')">
                                                    Cancel
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-4 text-muted small">
                                            <i class="bi bi-inbox fs-4 d-block mb-2 opacity-50"></i>
                                            No pending online bookings.
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="d-grid mt-5">
                        <button type="submit" name="decision" value="book" class="btn btn-primary btn-lg py-3 fw-bold shadow-sm rounded-4">
                            Search Available Doctors & Triage
                        </button>
                    </div>
                    @endif

                    @if(session('show_assignment'))
                    <!-- DOCTOR ASSIGNMENT VIEW -->
                    <div class="bg-light rounded-4 p-4 mb-4 border-start shadow-sm" style="border-left: 5px solid #0ea5e9 !important;">
                        <div class="d-flex align-items-center mb-4">
                            <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 48px; height: 48px;">
                                <i class="bi bi-check2 fs-4"></i>
                            </div>
                            <div>
                                <h4 class="fw-bold m-0">Review & Assign Physician</h4>
                                <p class="text-muted small m-0">Match the patient with an available doctor</p>
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-4">
                                <div class="p-3 bg-white border rounded-4 h-100">
                                    <small class="form-label-modern">Patient</small>
                                    <div class="fw-bold" style="color:#0ea5e9;">#{{ old('patient_id') ?: 'NEW' }} — {{ old('name') ?: session('patient_name') }}</div>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <div class="p-3 bg-white border rounded-4 h-100">
                                    <small class="form-label-modern">Clinical Note</small>
                                    <div class="small text-muted">{{ Str::limit(old('health_problem'), 100) }}</div>
                                </div>
                            </div>
                        </div>

                        <label class="form-label-modern mb-3">Available On-Duty Doctors</label>
                        <div class="list-group gap-2 mb-4">
                            @foreach(session('availableDoctors') as $doctor)
                            @php
                            $docId = is_array($doctor) ? $doctor['id'] : $doctor->id;
                            $docName = is_array($doctor) ? $doctor['name'] : $doctor->name;
                            $docSpec = is_array($doctor) ? ($doctor['specialization'] ?? 'General') : ($doctor->specialization ?? 'General');
                            $docRec = is_array($doctor) ? ($doctor['is_recommended'] ?? false) : ($doctor->is_recommended ?? false);
                            @endphp
                            <label class="list-group-item list-group-item-action p-3 rounded-4 border {{ $docRec ? 'border-info' : '' }}" style="{{ $docRec ? 'background:#f0f9ff;' : '' }}">
                                <div class="d-flex align-items-center gap-3">
                                    <input class="form-check-input" type="radio" name="doctor_id" value="{{ $docId }}" required>
                                    <div class="flex-grow-1">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <h6 class="fw-bold m-0">Dr. {{ $docName }}</h6>
                                            @if($docRec) <span class="badge rounded-pill small" style="background:#0ea5e9; color:#fff;">Recommended</span> @endif
                                        </div>
                                        <small class="text-muted">{{ $docSpec }}</small>
                                    </div>
                                </div>
                            </label>
                            @endforeach
                        </div>

                        <div class="d-grid gap-3">
                            <button type="submit" name="decision" value="final_confirm" class="btn btn-lg py-3 fw-bold rounded-4 shadow-sm" style="background:linear-gradient(135deg,#0ea5e9,#38bdf8); color:#fff;">
                                ✅ CONST (Start Consultation)
                            </button>
                            <button type="button" class="btn btn-link text-muted fw-bold text-decoration-none" onclick="window.location.reload();">
                                ← Back to Details
                            </button>
                        </div>
                    </div>

                    {{-- State Preservation --}}
                    <input type="hidden" name="name" value="{{ old('name') }}">
                    <input type="hidden" name="phone" value="{{ old('phone') }}">
                    <input type="hidden" name="email" value="{{ old('email') }}">
                    <input type="hidden" name="age" value="{{ old('age') }}">
                    <input type="hidden" name="patient_id" value="{{ old('patient_id') }}">
                    <input type="hidden" name="health_problem" value="{{ old('health_problem') }}">
                    <input type="hidden" name="patient_type" value="{{ old('patient_type') }}">
                    @endif

                    @if(session('no_doctor_available'))
                    <div class="bg-danger-subtle rounded-4 p-4 mb-4 border-2 border-danger border-start shadow-sm">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-danger text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 48px; height: 48px;">
                                <i class="bi bi-exclamation-octagon fs-4"></i>
                            </div>
                            <h4 class="fw-bold m-0 text-danger">No Doctor Available</h4>
                        </div>
                        <p class="mb-4">All clinicians are currently busy. Move to waiting list?</p>
                        <div class="d-grid gap-2">
                            <button type="submit" name="decision" value="wait_call" class="btn btn-warning btn-lg py-3 fw-bold rounded-4">⏳ WAIT + CALL</button>
                            <button type="submit" name="decision" value="cancel" class="btn btn-outline-danger py-2 rounded-4">Discard Entry</button>
                        </div>
                    </div>
                    @endif
        </form>
    </div>
</div>

<script>
    function setPatientType(type) {
        document.getElementById('patient_type').value = type;
        document.getElementById('newPatientSection').style.display = (type === 'new' ? 'block' : 'none');
        document.getElementById('oldPatientSection').style.display = (type === 'old' ? 'block' : 'none');
        document.getElementById('onlinePatientSection').style.display = (type === 'online' ? 'block' : 'none');

        // Enable/Disable fields to prevent duplicate submission
        const symptomsNew = document.getElementById('symptoms_new');
        const symptomsOld = document.getElementById('symptoms_old');
        if (symptomsNew) symptomsNew.disabled = (type !== 'new');
        if (symptomsOld) symptomsOld.disabled = (type !== 'old');

        // Hide the main submit button if on online tab (actions are in the table)
        const mainSubmit = document.querySelector('button[value="book"]');
        if (mainSubmit) mainSubmit.style.display = (type === 'online' ? 'none' : 'block');

        // Update active state of tabs
        document.querySelectorAll('.nav-pills-custom .nav-link').forEach(btn => {
            btn.classList.remove('active');
            if ((type === 'new' && btn.innerText.includes('New')) ||
                (type === 'old' && btn.innerText.includes('Returning')) ||
                (type === 'online' && btn.innerText.includes('Online'))) {
                btn.classList.add('active');
            }
        });
    }

    function preFillTriage(data) {
        // Switch to 'new' type logic for assignment but keep data
        setPatientType('new');

        // Populate fields (Corrected IDs to match HTML)
        document.getElementById('name').value = data.name;
        document.getElementById('phone').value = data.phone;
        document.getElementById('email').value = data.email;
        document.getElementById('age').value = data.age;
        document.getElementById('symptoms_new').value = data.health_problem;

        // Store the original ID to mark it as triaged/booked later
        let bookingIdInput = document.getElementById('patient_id_hidden');
        if (!bookingIdInput) {
            bookingIdInput = document.createElement('input');
            bookingIdInput.type = 'hidden';
            bookingIdInput.name = 'booking_id';
            bookingIdInput.id = 'patient_id_hidden';
            document.getElementById('reception-patient-form').appendChild(bookingIdInput);
        }
        bookingIdInput.value = data.id;

        Swal.fire({
            title: 'Data Loaded',
            text: 'Online booking data has been loaded into the form. Please assign a doctor.',
            icon: 'success',
            timer: 2000,
            showConfirmButton: false
        });
    }

    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('reception-patient-form');

        // Initial state set
        setPatientType(document.getElementById('patient_type').value);

        form.addEventListener('submit', function(e) {
            if (this.querySelector('button[value="final_confirm"]')) return; // Skip validation for final step

            const type = document.getElementById('patient_type').value;
            const symptoms = type === 'new' ? document.getElementById('symptoms_new').value : document.getElementById('symptoms_old').value;

            if (type !== 'online' && !symptoms.trim()) {
                e.preventDefault();
                return Swal.fire('Symptoms Required', 'Please enter a chief complaint.', 'warning');
            }
        });



        // 🔔 New Online Appointment Polling
        let lastAppointmentId = 0;

        // Initial check to set the baseline
        fetch("{{ route('receptionist.check-new') }}")
            .then(res => res.json())
            .then(data => {
                lastAppointmentId = data.latest_id;
            });

        setInterval(() => {
            fetch("{{ route('receptionist.check-new') }}")
                .then(res => res.json())
                .then(data => {
                    if (data.latest_id > 0 && data.latest_id > lastAppointmentId) {
                        lastAppointmentId = data.latest_id;

                        // Play a subtle sound if possible or just show Swal
                        Swal.fire({
                            title: 'New Online Appointment!',
                            text: `Patient "${data.latest_name}" just submitted an online form.`,
                            icon: 'info',
                            toast: true,
                            position: 'top-end',
                            showConfirmButton: true,
                            confirmButtonText: 'View Patients',
                            timer: 10000,
                            timerProgressBar: true,
                            background: '#e0f2fe',
                            color: '#0369a1',
                            iconColor: '#0ea5e9'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.location.href = "{{ route('admin.patients.index') }}";
                            }
                        });
                    }
                })
                .catch(err => console.error("Poll Error:", err));
        }, 20000); // Check every 20 seconds

        // Live Clock
        setInterval(() => {
            const now = new Date();
            const timeStr = now.toLocaleTimeString([], {
                hour: '2-digit',
                minute: '2-digit',
                hour12: true
            });
            const clockEl = document.getElementById('liveClock');
            if (clockEl) clockEl.textContent = timeStr;
        }, 1000);
    });

    function cancelWithReason(id, name) {
        Swal.fire({
            title: 'Cancel Appointment',
            text: `Reason for cancelling ${name}'s appointment:`,
            input: 'textarea',
            inputPlaceholder: 'Type your reason here...',
            inputAttributes: {
                'aria-label': 'Type your reason here'
            },
            showCancelButton: true,
            confirmButtonText: 'Confirm Cancellation',
            confirmButtonColor: '#dc3545',
            showLoaderOnConfirm: true,
            preConfirm: (reason) => {
                if (!reason) {
                    Swal.showValidationMessage('Please provide a reason');
                    return false;
                }

                return fetch(`{{ url('/receptionist/cancel-online') }}/${id}`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            reason: reason
                        })
                    })
                    .then(response => {
                        if (!response.ok) {
                            throw new Error(response.statusText);
                        }
                        return response.json();
                    })
                    .catch(error => {
                        Swal.showValidationMessage(`Request failed: ${error}`);
                    });
            },
            allowOutsideClick: () => !Swal.isLoading()
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire('Cancelled!', 'Appointment has been cancelled and patient notified.', 'success')
                    .then(() => window.location.reload());
            }
        });
    }

    // Returning Patient Lookup Logic
    let lookupTimeout = null;
    const patientIdInput = document.getElementById('patient_id');
    const verificationInput = document.getElementById('verification_name_input');
    const verificationIcon = document.getElementById('verification_icon');

    if (patientIdInput) {
        patientIdInput.addEventListener('input', function() {
            const id = this.value.trim();

            // Clear previous results
            verificationInput.value = '';
            verificationInput.placeholder = 'Searching...';
            verificationIcon.classList.remove('text-success', 'text-danger');
            verificationIcon.classList.add('text-muted');

            if (lookupTimeout) clearTimeout(lookupTimeout);

            if (id.length < 1) {
                verificationInput.placeholder = 'Verified automatically on search';
                return;
            }

            lookupTimeout = setTimeout(() => {
                fetch(`{{ url('/receptionist/patient/lookup') }}/${id}`)
                    .then(res => res.json())
                    .then(data => {
                        if (data.name) {
                            verificationInput.value = data.name;
                            verificationIcon.classList.remove('text-muted', 'text-danger');
                            verificationIcon.classList.add('text-success');

                            // Success haptic-like feedback or toast if needed
                        } else {
                            verificationInput.value = '';
                            verificationInput.placeholder = 'Patient not found';
                            verificationIcon.classList.remove('text-muted', 'text-success');
                            verificationIcon.classList.add('text-danger');
                        }
                    })
                    .catch(() => {
                        verificationInput.value = '';
                        verificationInput.placeholder = 'Lookup error';
                    });
            }, 500); // 500ms debounce
        });
    }
</script>
@endsection