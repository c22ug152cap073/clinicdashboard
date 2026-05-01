<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Exports\DoctorsExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\User;

class ReceptionPatientController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $rules = [
            'patient_type' => 'required|in:new,old,online',
            'health_problem' => 'required|string|max:5000',
            'booking_session' => 'nullable|string|in:morning,afternoon,evening',
        ];

        if ($request->input('patient_type') === 'new') {
            $rules['name'] = 'required|string|max:255';
            $rules['phone'] = 'required|string|max:20';
            $rules['email'] = 'required|email|max:255|unique:patients,email';
            $rules['age'] = 'required|integer|min:0|max:150';
        } else {
            $rules['patient_id'] = 'required|string|max:255';
        }

        $validated = $request->validate($rules);
        $decision = $request->input('decision');

        // Handle Cancellation
        if ($decision === 'cancel') {
            return redirect()->route('receptionist.dashboard')->with('status', 'Patient registration cancelled.');
        }

        // Handle WAIT + CALL
        if ($decision === 'wait_call') {
            if ($request->input('patient_type') === 'old') {
                $oldRecord = $this->resolvePatientByIdOrUid($validated['patient_id']);
                $patient = Patient::create([
                    'patient_uid'    => $oldRecord->patient_uid ?: $oldRecord->id,
                    'name'           => $oldRecord->name,
                    'phone'          => $oldRecord->phone,
                    'email'          => $oldRecord->email,
                    'age'            => $oldRecord->age,
                    'health_problem' => $validated['health_problem'],
                    'status'         => 'pending',
                    'booking_status' => 'waiting',
                    'booking_session' => $validated['booking_session'] ?? 'morning',
                    'is_completed'   => false,
                ]);

                // Handle Report Uploads
                if ($request->hasFile('report_files')) {
                    $reports = [];
                    foreach ($request->file('report_files') as $file) {
                        $reports[] = $file->store('reports', 'public');
                    }
                    $patient->update(['report_file' => $reports]);
                }

                if ($patient->email) {
                    try {
                        \Illuminate\Support\Facades\Mail::to($patient->email)->send(new \App\Mail\PatientBooked($patient));
                    } catch (\Exception $e) {
                        \Log::error("Mail sending failed for patient {$patient->id}: " . $e->getMessage());
                    }
                }
            } else {
                $nextUid = (int) \App\Models\Patient::max('patient_uid') + 1;
                $newPatient = Patient::create([
                    'patient_uid' => $nextUid,
                    'name' => $validated['name'],
                    'phone' => $validated['phone'],
                    'email' => $validated['email'],
                    'age' => $validated['age'],
                    'health_problem' => $validated['health_problem'],
                    'booking_session' => $validated['booking_session'] ?? 'morning',
                    'status' => 'pending',
                    'booking_status' => 'waiting'
                ]);

                if ($request->hasFile('report_files')) {
                    $reports = [];
                    foreach ($request->file('report_files') as $file) {
                        $reports[] = $file->store('reports', 'public');
                    }
                    $newPatient->update(['report_file' => $reports]);
                }

                if ($newPatient->email) {
                    try {
                        \Illuminate\Support\Facades\Mail::to($newPatient->email)->send(new \App\Mail\PatientBooked($newPatient));
                    } catch (\Exception $e) {
                        \Log::error("Mail sending failed for patient {$newPatient->id}: " . $e->getMessage());
                    }
                }
            }

            return redirect()->route('receptionist.dashboard')
                ->with('status', 'Patient added to waiting list. Please call to confirm when a doctor is available.');
        }

        // STEP 2: FINALIZE ASSIGNMENT
        if ($decision === 'final_confirm') {
            $request->validate([
                'doctor_id' => 'required|exists:users,id',
            ]);

            $doctorId = $request->input('doctor_id');

            if ($request->input('patient_type') === 'old') {
                $oldRecord = $this->resolvePatientByIdOrUid($validated['patient_id']);
                $patient = Patient::create([
                    'patient_uid'    => $oldRecord->patient_uid ?: $oldRecord->id,
                    'name'           => $oldRecord->name,
                    'phone'          => $oldRecord->phone,
                    'email'          => $oldRecord->email,
                    'age'            => $oldRecord->age,
                    'health_problem' => $validated['health_problem'],
                    'doctor_id'      => $doctorId,
                    'booking_session' => $validated['booking_session'] ?? 'morning',
                    'status'         => 'booked',
                    'booking_status' => 'booked',
                    'is_completed'   => false,
                ]);

                if ($request->hasFile('report_files')) {
                    $reports = [];
                    foreach ($request->file('report_files') as $file) {
                        $reports[] = $file->store('reports', 'public');
                    }
                    $patient->update(['report_file' => $reports]);
                }

                if ($patient->email) {
                    try {
                        $doctor = \App\Models\User::find($doctorId);
                        \Illuminate\Support\Facades\Mail::to($patient->email)->send(new \App\Mail\AppointmentStatusUpdated($patient, 'confirmed', $doctor));
                    } catch (\Exception $e) {
                        \Log::error("Mail sending failed for patient {$patient->id}: " . $e->getMessage());
                    }
                }
            } else {
                // Check if this was an online booking
                if ($request->filled('booking_id')) {
                    $newPatient = Patient::findOrFail($request->booking_id);
                    $newPatient->update([
                        'patient_uid' => $newPatient->patient_uid ?: $newPatient->id,
                        'name' => $validated['name'],
                        'phone' => $validated['phone'],
                        'email' => $validated['email'],
                        'age' => $validated['age'],
                        'health_problem' => $validated['health_problem'],
                        'doctor_id' => $doctorId,
                        'booking_session' => $validated['booking_session'] ?? 'morning',
                        'status' => 'booked',
                        'booking_status' => 'booked'
                    ]);
                } else {
                    $nextUid = (int) \App\Models\Patient::max('patient_uid') + 1;
                    $newPatient = Patient::create([
                        'patient_uid'    => $nextUid,
                        'name'           => $validated['name'],
                        'phone'          => $validated['phone'],
                        'email'          => $validated['email'],
                        'age'            => $validated['age'],
                        'health_problem' => $validated['health_problem'],
                        'doctor_id' => $doctorId,
                        'booking_session' => $validated['booking_session'] ?? 'morning',
                        'status' => 'booked',
                        'booking_status' => 'booked'
                    ]);
                }

                if ($request->hasFile('report_files')) {
                    $reports = [];
                    foreach ($request->file('report_files') as $file) {
                        $reports[] = $file->store('reports', 'public');
                    }
                    // For online bookings (update case), merge with existing if any
                    if (isset($newPatient)) {
                        $existing = is_array($newPatient->report_file) ? $newPatient->report_file : [];
                        $newPatient->update(['report_file' => array_merge($existing, $reports)]);
                    }
                }

                if ($newPatient->email) {
                    try {
                        $doctor = \App\Models\User::find($doctorId);
                        \Illuminate\Support\Facades\Mail::to($newPatient->email)->send(new \App\Mail\AppointmentStatusUpdated($newPatient, 'confirmed', $doctor));
                    } catch (\Exception $e) {
                        \Log::error("Mail sending failed for patient {$newPatient->id}: " . $e->getMessage());
                    }
                }
            }

            $doctor = \App\Models\User::find($doctorId);

            return redirect()->route('receptionist.dashboard')->with('status', 'Patient successfully assigned to Dr. ' . $doctor->name);
        }

        // STEP 1: SHOW DOCTOR ASSIGNMENT OPTIONS
        $symptoms = strtolower($validated['health_problem']);

        // Find ALL available doctors based on session
        $session = $request->input('booking_session', 'morning');
        $sessionField = 'available_' . $session;

        $availableDoctors = \App\Models\User::where('role', 'doctor')
            ->where('is_available', true)
            ->where($sessionField, true)
            ->get();

        if ($availableDoctors->isEmpty()) {
            // Find ALTERNATIVE session for ANY doctor
            $alternatives = [];
            foreach (['morning', 'afternoon', 'evening'] as $s) {
                if ($s === $session) continue;
                $count = \App\Models\User::where('role', 'doctor')
                    ->where('is_available', true)
                    ->where('available_' . $s, true)
                    ->count();
                if ($count > 0) {
                    $alternatives[] = ucfirst($s);
                }
            }

            // Also check for ANY doctor available NOW in current session (already checked, but maybe we can suggest a different specialization if we were filtering?)
            // Actually $availableDoctors is already the list of ALL doctors in this session.
            
            return redirect()->route('receptionist.dashboard')
                ->with('error', 'No doctors available in ' . ucfirst($session) . ' session.')
                ->with('suggested_sessions', $alternatives)
                ->with('no_doctor_available', true)
                ->withInput();
        }

        // Suggest a doctor based on specialization mapping
        $mapping = [
            'heart' => 'Cardiologist',
            'headache' => 'Neurologist',
            'fever' => 'General Practitioner',
            'cough' => 'General Practitioner',
            'bone' => 'Orthopedic',
        ];

        $suggestedSpec = 'General Practitioner';
        foreach ($mapping as $keyword => $spec) {
            if (str_contains($symptoms, $keyword)) {
                $suggestedSpec = $spec;
                break;
            }
        }

        // Recommendation logic (just for the UI highlight)
        $availableDoctors = $availableDoctors->map(function ($doc) use ($suggestedSpec) {
            $doc->is_recommended = ($doc->specialization === $suggestedSpec);
            return $doc;
        })->sortByDesc('is_recommended');

        // Resolve patient name for old patients
        $patientName = null;
        if ($request->input('patient_type') === 'old') {
            $oldPatient = $this->resolvePatientByIdOrUid($validated['patient_id']);
            $patientName = $oldPatient?->name;
        }

        return redirect()->back()
            ->withInput()
            ->with('show_assignment', true)
            ->with('patient_name', $patientName)
            ->with('availableDoctors', $availableDoctors);
    }

    private function resolvePatientByIdOrUid(string $patientId): Patient
    {
        $patient = Patient::where('id', $patientId)
            ->orWhere('patient_uid', $patientId)
            ->first();

        if (!$patient) {
            abort(404, 'Patient not found');
        }

        return $patient;
    }

    /**
     * AJAX Lookup for returning patients — also returns doctor availability
     */
    public function lookup(Request $request, $id): JsonResponse
    {
        $patient = Patient::where('id', $id)->orWhere('patient_uid', $id)->first();

        if (!$patient) {
            return response()->json(['error' => 'Patient not found'], 404);
        }

        // Find the most recent COMPLETED or BOOKED visit for history
        $history = Patient::where('name', $patient->name)
            ->where('phone', $patient->phone)
            ->whereNotNull('diagnosis')
            ->latest()
            ->first();

        // Find available doctors
        $availableDoctors = \App\Models\User::where('role', 'doctor')
            ->where('is_available', true)
            ->get();

        // Suggest specialization based on PROVIDED symptoms (preferring today's symptoms over history)
        $symptoms = strtolower($request->query('symptoms') ?? $patient->health_problem ?? '');
        $mapping = [
            'heart' => 'Cardiologist',
            'headache' => 'Neurologist',
            'fever' => 'General Practitioner',
            'cough' => 'General Practitioner',
            'bone' => 'Orthopedic',
        ];
        $suggestedSpec = 'General Practitioner';
        foreach ($mapping as $keyword => $spec) {
            if (str_contains($symptoms, $keyword)) {
                $suggestedSpec = $spec;
                break;
            }
        }

        $doctors = $availableDoctors->map(function ($doc) use ($suggestedSpec) {
            return [
                'id' => $doc->id,
                'name' => $doc->name,
                'specialization' => $doc->specialization ?? 'General',
                'is_recommended' => ($doc->specialization === $suggestedSpec),
                'available_morning' => (bool)$doc->available_morning,
                'available_afternoon' => (bool)$doc->available_afternoon,
                'available_evening' => (bool)$doc->available_evening,
            ];
        })->sortByDesc('is_recommended')->values();

        return response()->json([
            'id' => $patient->id,
            'patient_uid' => $patient->patient_uid ?: $patient->id,
            'name' => $patient->name,
            'phone' => $patient->phone,
            'age' => $patient->age,
            'history' => [
                'diagnosis' => $history?->diagnosis ?? 'No previous diagnosis found.',
                'prescription' => $history?->prescription ?? 'No previous prescription found.',
                'last_visit' => $history?->created_at?->format('d M Y') ?? 'N/A',
            ],
            'doctors_available' => $doctors->count() > 0,
            'doctors' => $doctors,
        ]);
    }

    /**
     * List all doctors for availability management
     */
    public function doctorsIndex(Request $request)
    {
        $perPage = in_array((int) $request->get('per_page'), [5, 10, 15, 25, 50])
            ? (int) $request->get('per_page')
            : 10;
        $doctors = \App\Models\User::where('role', 'doctor')->paginate($perPage)->withQueryString();
        return view('dashboard.receptionist-doctors', compact('doctors'));
    }

    /**
     * Toggle doctor availability status
     */
    public function toggleAvailability(Request $request)
    {
        $request->validate([
            'doctor_id' => 'required|exists:users,id',
            'is_available' => 'required|boolean',
            'session' => 'nullable|string|in:morning,afternoon,evening'
        ]);

        $doctor = \App\Models\User::findOrFail($request->doctor_id);

        if ($doctor->role !== 'doctor') {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $session = $request->input('session');
        $isAvailable = $request->is_available;

        if ($session) {
            $field = 'available_' . $session;
            $doctor->update([$field => $isAvailable]);
            
            // If all sessions are off, we could also toggle is_available, but let's keep it simple
            // and assume is_available is the master switch if needed. 
            // For now, we'll just update the session.
        } else {
            // General toggle
            $doctor->update(['is_available' => $isAvailable]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Status updated for ' . $doctor->name,
            'is_available' => $doctor->is_available,
            'available_morning' => $doctor->available_morning,
            'available_afternoon' => $doctor->available_afternoon,
            'available_evening' => $doctor->available_evening,
        ]);
    }

    /**
     * Store a new doctor
     */
    public function storeDoctor(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'login_id' => 'required|string|unique:users,login_id',
            'password' => 'required|string|min:6',
            'specialization' => 'required|string|max:255',
        ]);

        \App\Models\User::create([
            'name' => $request->name,
            'login_id' => $request->login_id,
            'email' => $request->login_id . '@clinic.com', // Dummy email for compatibility
            'password' => \Illuminate\Support\Facades\Hash::make($request->password),
            'role' => 'doctor',
            'specialization' => $request->specialization,
            'is_available' => true,
        ]);

        return redirect()->back()->with('success', 'New doctor added successfully: Dr. ' . $request->name);
    }

    public function checkNewAppointments()
    {
        // Get the latest patient with status 'pending' (submitted online)
        $latest = Patient::where('booking_status', 'pending')->latest()->first();
        $count = Patient::where('booking_status', 'pending')->count();

        return response()->json([
            'latest_id' => $latest ? $latest->id : 0,
            'latest_name' => $latest ? $latest->name : '',
            'count' => $count
        ]);
    }

    public function cancelOnlineBooking(Request $request, $id)
    {
        $patient = Patient::findOrFail($id);

        $reason = $request->input('reason', 'Cancelled by clinic.');

        $patient->update([
            'booking_status' => 'cancelled',
            'cancellation_reason' => $reason
        ]);

        if ($patient->email) {
            try {
                // Pass the reason to the mail if possible
                \Illuminate\Support\Facades\Mail::to($patient->email)->send(new \App\Mail\AppointmentStatusUpdated($patient, 'cancelled', null, $reason));
            } catch (\Exception $e) {
                \Log::error("Cancellation mail failed: " . $e->getMessage());
            }
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true]);
        }

        return redirect()->back()->with('status', 'Online booking for ' . $patient->name . ' has been cancelled and patient notified.');
    }

    /**
     * Export doctors to Excel.
     */
    public function exportDoctorsExcel()
    {
        return Excel::download(new DoctorsExport(), 'doctors_availability_' . now()->format('Y-m-d') . '.xlsx');
    }

    /**
     * Export doctors to PDF.
     */
    public function exportDoctorsPdf()
    {
        $doctors = User::where('role', 'doctor')->orderBy('name', 'asc')->get();
        $pdf = Pdf::loadView('dashboard.doctors_pdf', compact('doctors'));
        
        return $pdf->download('doctors_availability_' . now()->format('Y-m-d') . '.pdf');
    }
}
