@extends('layouts.admin')

@section('title', 'Book Appointment — Terminal')

@section('content')
<style>
    /* Reception Dashboard Specific Styles */
    .reception-card-modern {
        background: #fff;
        border: none;
        border-radius: 40px;
        overflow: hidden;
        box-shadow: 0 20px 50px rgba(14, 165, 233, 0.1);
    }

    .reception-header-band {
        background: linear-gradient(135deg, #0ea5e9 0%, #2563eb 100%);
        padding: 2.5rem;
        color: white;
        position: relative;
        overflow: hidden;
    }

    .reception-header-band::after {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 300px;
        height: 300px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        filter: blur(50px);
    }

    .reception-body {
        padding: 3rem;
        background: #fafafa;
    }

    .nav-pills-custom {
        background: #ffffff;
        padding: 8px;
        border-radius: 24px;
        border: 1px solid #e2e8f0;
        margin-bottom: 3rem;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
    }

    .nav-pills-custom .nav-link {
        border-radius: 18px;
        padding: 1rem 1.5rem;
        font-weight: 700;
        color: #94a3b8;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        border: none;
    }

    .nav-pills-custom .nav-link.active {
        background: linear-gradient(135deg, #0ea5e9, #3b82f6);
        color: #fff;
        box-shadow: 0 10px 20px rgba(14, 165, 233, 0.3);
        transform: translateY(-2px);
    }

    .form-label-modern {
        font-weight: 800;
        text-uppercase: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.05em;
        color: #64748b;
        margin-bottom: 0.75rem;
        display: block;
    }

    .input-group-modern {
        position: relative;
        transition: all 0.3s;
    }

    .form-control-modern {
        border: 2px solid #f1f5f9;
        border-radius: 18px;
        padding: 1rem 1.25rem 1rem 3.25rem;
        font-size: 0.95rem;
        font-weight: 600;
        color: #1e293b;
        transition: all 0.3s;
        background: #fff;
    }

    .form-control-modern:focus {
        border-color: #0ea5e9;
        box-shadow: 0 0 0 4px rgba(14, 165, 233, 0.1);
        background: #fff;
    }

    .form-control-modern::placeholder {
        color: #cbd5e1;
    }

    .input-group-modern i {
        position: absolute;
        left: 1.25rem;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        font-size: 1.2rem;
        transition: color 0.3s;
        z-index: 10;
    }

    .input-group-modern:focus-within i {
        color: #0ea5e9;
    }

    /* Session Button Styling */
    .session-btn-custom {
        border: 2px solid #f1f5f9;
        background: #fff;
        border-radius: 20px;
        padding: 1.2rem;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        cursor: pointer;
        display: block;
        text-align: center;
    }

    .btn-check:checked + .session-btn-custom {
        background: linear-gradient(135deg, #0ea5e9, #2563eb);
        border-color: transparent;
        color: #fff !important;
        box-shadow: 0 10px 25px rgba(14, 165, 233, 0.4);
        transform: scale(1.05);
    }

    .session-btn-custom:hover:not(.btn-check:checked + .session-btn-custom) {
        border-color: #0ea5e9;
        background: #f0f9ff;
        transform: translateY(-3px);
    }

    .patient-id-pill {
        display: inline-block;
        padding: 0.6rem 1.5rem;
        background: linear-gradient(135deg, #e0f2fe, #f0f9ff);
        color: #0369a1;
        border: 1px solid #bae6fd;
        border-radius: 99px;
        font-weight: 800;
        font-size: 0.9rem;
        margin-bottom: 2rem;
        box-shadow: 0 4px 10px rgba(14, 165, 233, 0.05);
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
            <h4 class="fw-bold m-0">Patient Check-in Terminal</h4>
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
            
            @if(session('suggested_sessions'))
            <div class="mt-3 p-3 bg-white bg-opacity-50 rounded-3">
                <p class="small fw-bold mb-2 text-danger">Available sessions today:</p>
                <div class="d-flex gap-2">
                    @foreach(session('suggested_sessions') as $suggested)
                    <button type="button" class="btn btn-sm btn-danger rounded-pill px-3" onclick="setSession('{{ strtolower($suggested) }}')">
                        Switch to {{ $suggested }}
                    </button>
                    @endforeach
                </div>
            </div>
            @endif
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
                <button class="nav-link w-100 tab-btn {{ $pType === 'new' ? 'active' : '' }}"
                    data-type="new" onclick="setPatientType('new')" type="button">
                    <i class="bi bi-person-plus-fill me-2"></i> New Registration
                </button>
            </li>
            <li class="nav-item flex-grow-1" role="presentation">
                <button class="nav-link w-100 tab-btn {{ $pType === 'old' ? 'active' : '' }}"
                    data-type="old" onclick="setPatientType('old')" type="button">
                    <i class="bi bi-person-check-fill me-2"></i> Returning Patient
                </button>
            </li>
            <li class="nav-item flex-grow-1" role="presentation">
                <button class="nav-link w-100 tab-btn {{ $pType === 'online' ? 'active' : '' }}"
                    data-type="online" onclick="setPatientType('online')" type="button">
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

            {{-- Consultation Session was here, moved to Step 2 --}}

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
                    <div class="col-md-4">
                        <label for="phone" class="form-label-modern">Phone Number</label>
                        <div class="input-group-modern">
                            <i class="bi bi-telephone-fill"></i>
                            <input type="text" class="form-control form-control-modern @error('phone') is-invalid @enderror"
                                id="phone" name="phone" value="{{ old('phone') }}" placeholder="+1 234 567 890" required>
                        </div>
                        @error('phone')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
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
                    <div class="col-md-2">
                        <label for="gender" class="form-label-modern">Gender</label>
                        <div class="input-group-modern">
                            <i class="bi bi-gender-ambiguous"></i>
                            <select name="gender" id="gender" class="form-control form-control-modern @error('gender') is-invalid @enderror" required style="padding-left: 3.25rem;">
                                <option value="Male" {{ old('gender') === 'Male' ? 'selected' : '' }}>Male</option>
                                <option value="Female" {{ old('gender') === 'Female' ? 'selected' : '' }}>Female</option>
                                <option value="Other" {{ old('gender') === 'Other' ? 'selected' : '' }}>Other</option>
                            </select>
                        </div>
                        @error('gender')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="mb-4" id="symptomsSection_new">
                    <label for="symptoms_new" class="form-label-modern">Symptoms</label>
                    <div class="input-group-modern">
                        <i class="bi bi-chat-dots-fill" style="top: 1.5rem; transform: none;"></i>
                        <textarea class="form-control form-control-modern @error('health_problem') is-invalid @enderror"
                            id="symptoms_new" name="health_problem" rows="3"
                            placeholder="Describe today's symptoms in detail..." style="padding-top: 1.25rem;">{{ old('health_problem') }}</textarea>
                    </div>
                    @error('health_problem')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>

            </div>

            <!-- OLD PATIENT SECTION -->
            <div id="oldPatientSection" style="display: {{ $pType === 'old' ? 'block' : 'none' }};">
                        <div class="row g-3 mb-4">
                            <div class="col-md-4">
                                <label for="patient_id" class="form-label-modern">Registered Patient ID</label>
                                <div class="input-group-modern">
                                    <i class="bi bi-person-vcard-fill"></i>
                                    <input type="text" class="form-control form-control-modern @error('patient_id') is-invalid @enderror"
                                        id="patient_id" name="patient_id" value="{{ old('patient_id') }}" placeholder="Enter ID (e.g. 101)">
                                </div>
                                @error('patient_id')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-8">
                                <label class="form-label-modern">Verification Name</label>
                                <div class="input-group-modern">
                                    <i class="bi bi-check-circle-fill text-muted" id="verification_icon"></i>
                                    <input type="text" class="form-control form-control-modern" readonly id="verification_name_input"
                                        placeholder="Verified automatically" style="background-color: #f8fafc; border-style: dashed;">
                                </div>
                            </div>
                        </div>
                        <div class="mb-4" id="symptomsSection_old">
                            <label for="symptoms_old" class="form-label-modern">Current Symptoms</label>
                            <div class="input-group-modern">
                                <i class="bi bi-chat-dots-fill" style="top: 1.5rem; transform: none;"></i>
                                <textarea class="form-control form-control-modern @error('health_problem') is-invalid @enderror"
                                    id="symptoms_old" name="health_problem" rows="3"
                                    placeholder="Describe today's symptoms..." style="padding-top: 1.25rem;">{{ old('health_problem') }}</textarea>
                            </div>
                        </div>
                        <div id="quickAvailability" class="mb-4" style="display:none;">
                            <label class="small fw-bold text-muted mb-2 text-uppercase" style="letter-spacing:0.05em;">Quick Session Guide</label>
                            <div id="doctorSuggestionsList" class="d-flex flex-wrap gap-2"></div>
                        </div>
                    </div>

                    {{-- ONLINE BOOKINGS SECTION --}}
                    <div id="onlinePatientSection" style="display: {{ $pType === 'online' ? 'block' : 'none' }};">
                        <div class="table-responsive bg-white rounded-4 border p-2">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="small fw-bold text-muted ps-3">ID</th>
                                        <th class="small fw-bold text-muted">Patient Name</th>
                                        <th class="small fw-bold text-muted">Contact Info</th>
                                        <th class="small fw-bold text-muted">Symptoms</th>
                                        <th class="small fw-bold text-muted">Scheduling Date</th>
                                        <th class="small fw-bold text-muted text-end pe-3">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($onlineBookings as $booking)
                                    <tr>
                                        <td class="ps-3 small fw-bold text-muted">
                                            #{{ $booking->id }}
                                        </td>
                                        <td class="fw-bold">
                                            {{ $booking->patient_name }}
                                            <div class="small text-muted" style="font-size: 0.7rem;">Age: {{ $booking->age }} | {{ $booking->gender }}</div>
                                        </td>
                                        <td>
                                            <div class="small fw-semibold">{{ $booking->phone }}</div>
                                            <div class="small text-muted" style="font-size: 0.7rem;">{{ $booking->email ?? 'No Email' }}</div>
                                        </td>
                                        <td>
                                            <div class="small text-truncate" style="max-width: 150px;" title="{{ $booking->notes }}">
                                                {{ $booking->notes ?: 'No symptoms described' }}
                                            </div>
                                        </td>
                                        <td>
                                            <div class="small fw-bold text-primary">{{ $booking->branch->name ?? 'Main Clinic' }}</div>
                                            <div class="small text-muted" style="font-size: 0.7rem;">
                                                <i class="bi bi-calendar-event me-1"></i>{{ $booking->appointment_date->format('d M Y') }}
                                                <i class="bi bi-clock ms-2 me-1"></i>{{ date('H:i', strtotime($booking->appointment_time)) }}
                                            </div>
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
                                                    onclick="cancelAppointment({{ $booking->id }}, '{{ $booking->patient_name }}')">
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
                        <button type="submit" name="decision" value="book" class="btn btn-lg py-3 fw-bold shadow-sm rounded-4 text-white" 
                            style="background: linear-gradient(135deg, #0ea5e9, #2563eb); border: none; font-size: 1.1rem; letter-spacing: 0.02em;">
                            <i class="bi bi-search me-2"></i> Find Available Doctors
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
                                <h4 class="fw-bold m-0">Select Doctor for Consultation</h4>
                                <p class="text-muted small m-0">Assign this patient to a physician</p>
                            </div>
                        </div>

                        @if(session('error'))
                        <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4 d-flex align-items-center">
                            <i class="bi bi-exclamation-triangle-fill fs-4 me-3"></i>
                            <div>
                                <div class="fw-bold">Assignment Error</div>
                                <div class="small">{{ session('error') }}</div>
                                <div class="mt-1 small opacity-75">Please select an alternative doctor from the list below.</div>
                            </div>
                        </div>
                        @endif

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
                            
                            // Availability data for JS
                            $morning = is_array($doctor) ? ($doctor['available_morning'] ?? false) : ($doctor->available_morning ?? false);
                            $afternoon = is_array($doctor) ? ($doctor['available_afternoon'] ?? false) : ($doctor->available_afternoon ?? false);
                            $evening = is_array($doctor) ? ($doctor['available_evening'] ?? false) : ($doctor->available_evening ?? false);
                            @endphp
                            <label class="list-group-item list-group-item-action p-3 rounded-4 border {{ $docRec ? 'border-info' : '' }}" 
                                   style="{{ $docRec ? 'background:#f0f9ff;' : '' }}"
                                   onclick="showSessions({{ $morning ? 'true' : 'false' }}, {{ $afternoon ? 'true' : 'false' }}, {{ $evening ? 'true' : 'false' }})">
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

                        <!-- MANUAL SESSION SELECTION (Always Visible) -->
                        <div id="dynamicSessionSection" class="mb-4">
                            <label class="form-label-modern mb-3">Consultation Session (Manual Assignment)</label>
                            <div class="d-flex gap-2">
                                <div class="flex-grow-1" id="wrap-morning">
                                    <input type="radio" class="btn-check" name="booking_session" id="sess_morning" value="morning" {{ old('booking_session', 'morning') === 'morning' ? 'checked' : '' }}>
                                    <label class="btn btn-outline-primary w-100 py-2 rounded-3 fw-bold" for="sess_morning">Morning</label>
                                </div>
                                <div class="flex-grow-1" id="wrap-afternoon">
                                    <input type="radio" class="btn-check" name="booking_session" id="sess_afternoon" value="afternoon" {{ old('booking_session') === 'afternoon' ? 'checked' : '' }}>
                                    <label class="btn btn-outline-primary w-100 py-2 rounded-3 fw-bold" for="sess_afternoon">Afternoon</label>
                                </div>
                                <div class="flex-grow-1" id="wrap-evening">
                                    <input type="radio" class="btn-check" name="booking_session" id="sess_evening" value="evening" {{ old('booking_session') === 'evening' ? 'checked' : '' }}>
                                    <label class="btn btn-outline-primary w-100 py-2 rounded-3 fw-bold" for="sess_evening">Evening</label>
                                </div>
                            </div>
                            <small class="text-muted mt-2 d-block" id="availability-hint">Select a doctor to see their recommended sessions.</small>
                        </div>

                        <div class="d-grid gap-3">
                            <button type="submit" name="decision" value="final_confirm" class="btn btn-lg py-3 fw-bold rounded-4 shadow-sm" style="background:linear-gradient(135deg,#0ea5e9,#38bdf8); color:#fff;">
                                ✅ Confirm Appointment & Notify Doctor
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
                    <input type="hidden" name="booking_id" value="{{ old('booking_id') }}">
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
                        <p class="mb-4">All clinicians are currently busy. Would you like to add this patient to the waiting list?</p>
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
        // Update hidden input
        const typeInput = document.getElementById('patient_type');
        if (typeInput) typeInput.value = type;
        
        // Toggle Sections
        const newSec = document.getElementById('newPatientSection');
        const oldSec = document.getElementById('oldPatientSection');
        const onlineSec = document.getElementById('onlinePatientSection');
        const sessSec = document.getElementById('sessionSelectionSection');
        
        if (newSec) newSec.style.display = (type === 'new' ? 'block' : 'none');
        if (oldSec) oldSec.style.display = (type === 'old' ? 'block' : 'none');
        if (onlineSec) onlineSec.style.display = (type === 'online' ? 'block' : 'none');
        if (sessSec) sessSec.style.display = (type === 'online' ? 'none' : 'block');

        // Enable/Disable fields to ensure only relevant fields are submitted
        const newFields = ['name', 'phone', 'email', 'age', 'symptoms_new'];
        newFields.forEach(id => {
            const el = document.getElementById(id);
            if (el) el.disabled = (type !== 'new');
        });

        const oldFields = ['patient_id', 'symptoms_old'];
        oldFields.forEach(id => {
            const el = document.getElementById(id);
            if (el) el.disabled = (type !== 'old');
        });

        // Toggle Main Submit Button
        const mainSubmit = document.querySelector('button[value="book"]');
        if (mainSubmit) mainSubmit.style.display = (type === 'online' ? 'none' : 'block');

        // Update Tab Active UI
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.classList.toggle('active', btn.getAttribute('data-type') === type);
        });
    }

    function showSessions(morning, afternoon, evening) {
        const hint = document.getElementById('availability-hint');
        if (hint) {
            let availableText = "Doctor is available in: ";
            let parts = [];
            if (morning) parts.push("Morning");
            if (afternoon) parts.push("Afternoon");
            if (evening) parts.push("Evening");
            hint.innerHTML = '<i class="bi bi-info-circle me-1"></i> ' + availableText + '<span class="fw-bold text-primary">' + parts.join(", ") + "</span>";
        }

        const mWrap = document.getElementById('wrap-morning');
        const aWrap = document.getElementById('wrap-afternoon');
        const eWrap = document.getElementById('wrap-evening');

        const mBtn = mWrap.querySelector('label');
        const aBtn = aWrap.querySelector('label');
        const eBtn = eWrap.querySelector('label');

        // Reset highlights
        [mBtn, aBtn, eBtn].forEach(b => {
            if(b) {
                b.classList.remove('btn-primary');
                b.classList.add('btn-outline-primary');
                b.style.opacity = "0.4";
            }
        });

        // Highlight available
        if (morning && mBtn) { mBtn.style.opacity = "1"; }
        if (afternoon && aBtn) { aBtn.style.opacity = "1"; }
        if (evening && eBtn) { eBtn.style.opacity = "1"; }

        // Select first available automatically if none checked or current is unavailable
        const currentChecked = document.querySelector('input[name="booking_session"]:checked');
        let shouldReset = !currentChecked;
        if (currentChecked) {
            if (currentChecked.value === 'morning' && !morning) shouldReset = true;
            if (currentChecked.value === 'afternoon' && !afternoon) shouldReset = true;
            if (currentChecked.value === 'evening' && !evening) shouldReset = true;
        }

        if (shouldReset) {
            if (morning) document.getElementById('sess_morning').checked = true;
            else if (afternoon) document.getElementById('sess_afternoon').checked = true;
            else if (evening) document.getElementById('sess_evening').checked = true;
        }
    }

    // Initialize on page load
    document.addEventListener('DOMContentLoaded', function() {
        setPatientType('{{ $pType }}');
    });

    function preFillTriage(data) {
        // Switch to 'new' type logic for assignment but keep data
        setPatientType('new');

        // Populate fields
        document.getElementById('name').value = data.patient_name;
        document.getElementById('phone').value = data.phone;
        document.getElementById('email').value = data.email || '';
        document.getElementById('age').value = data.age;
        document.getElementById('symptoms_new').value = data.notes || '';

        // Store the original Appointment ID to mark it as triaged/booked later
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
            title: 'Appointment Loaded',
            text: `Data for "${data.patient_name}" has been loaded. Please assign a doctor to continue.`,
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
                                window.location.href = "{{ route('receptionist.dashboard', ['type' => 'online']) }}";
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

    function cancelAppointment(id, name) {
        Swal.fire({
            title: 'Cancel Appointment?',
            text: `Are you sure you want to cancel ${name}'s appointment?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, Cancel It',
            cancelButtonText: 'No, Keep It',
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#0ea5e9',
            showLoaderOnConfirm: true,
            preConfirm: () => {
                return fetch(`{{ url('/receptionist/cancel-online') }}/${id}`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ reason: 'Cancelled by receptionist' })
                    })
                    .then(response => {
                        if (!response.ok) throw new Error(response.statusText);
                        return response.json();
                    })
                    .catch(error => {
                        Swal.showValidationMessage(`Request failed: ${error}`);
                    });
            },
            allowOutsideClick: () => !Swal.isLoading()
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire('Cancelled!', 'Appointment has been cancelled.', 'success')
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

                            // If we want to show doctor session info in real-time lookup
                            const quickAvail = document.getElementById('quickAvailability');
                            const suggestList = document.getElementById('doctorSuggestionsList');
                            
                            if (data.doctors && data.doctors.length > 0) {
                                quickAvail.style.display = 'block';
                                suggestList.innerHTML = '';
                                
                                data.doctors.slice(0, 3).forEach(doc => {
                                    const div = document.createElement('div');
                                    div.className = 'p-2 rounded-3 border bg-white shadow-sm small';
                                    div.style.minWidth = '180px';
                                    
                                    let sessions = [];
                                    if (doc.available_morning) sessions.push('<span class="badge bg-success-subtle text-success">Morn</span>');
                                    if (doc.available_afternoon) sessions.push('<span class="badge bg-info-subtle text-info">Aft</span>');
                                    if (doc.available_evening) sessions.push('<span class="badge bg-warning-subtle text-warning">Eve</span>');
                                    
                                    div.innerHTML = `
                                        <div class="fw-bold text-dark">Dr. ${doc.name}</div>
                                        <div class="text-muted mb-1" style="font-size:0.7rem;">${doc.specialization}</div>
                                        <div class="d-flex gap-1">${sessions.join('') || '<span class="text-danger">None</span>'}</div>
                                    `;
                                    suggestList.appendChild(div);
                                });
                            } else {
                                quickAvail.style.display = 'none';
                            }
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

    // Session helper
    function setSession(session) {
        const radio = document.getElementById('session_' + session);
        if (radio) {
            radio.checked = true;
            Swal.fire({
                title: 'Session Switched',
                text: `Form updated to ${session.charAt(0).toUpperCase() + session.slice(1)} session.`,
                icon: 'success',
                timer: 1500,
                showConfirmButton: false
            });
        }
    }
</script>
@endsection