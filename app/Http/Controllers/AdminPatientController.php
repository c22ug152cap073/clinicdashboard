<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use App\Exports\PatientsExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminPatientController extends Controller
{
    /**
     * Paginated, searchable list of all patients.
     */
    public function index(Request $request): View
    {
        $query = Patient::query()->latest();

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('health_problem', 'like', "%{$search}%");
            });
        }

        if ($status = $request->get('status')) {
            $query->where('booking_status', $status);
        }

        if ($type = $request->get('type')) {
            if ($type === 'new') {
                $query->whereColumn('id', 'patient_uid');
            } elseif ($type === 'returning') {
                $query->whereColumn('id', '!=', 'patient_uid');
            }
        }

        $perPage  = in_array((int) $request->get('per_page'), [5, 10, 15, 25, 50])
                     ? (int) $request->get('per_page')
                     : 15;
        $patients = $query->paginate($perPage)->withQueryString();
        $doctors  = User::where('role', 'doctor')->orderBy('name')->get();

        return view('admin.patients.index', compact('patients', 'doctors'));
    }

    /**
     * Dedicated view for patients with 'booked' status.
     */
    public function booked(Request $request): View
    {
        $query = Patient::where('booking_status', 'booked')->latest();

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $perPage  = in_array((int) $request->get('per_page'), [5, 10, 15, 25, 50])
                     ? (int) $request->get('per_page')
                     : 15;
        $patients = $query->paginate($perPage)->withQueryString();
        $doctors  = User::where('role', 'doctor')->orderBy('name')->get();

        return view('admin.patients.booked', compact('patients', 'doctors'));
    }

    /**
     * Show the admin edit form for a patient.
     */
    public function edit($id): View
    {
        $patient = Patient::findOrFail($id);
        $doctors = User::where('role', 'doctor')->orderBy('name')->get();

        return view('admin.patients.edit', compact('patient', 'doctors'));
    }

    /**
     * Save all changes made by the admin.
     */
    public function update(Request $request, $id): RedirectResponse
    {
        $patient = Patient::findOrFail($id);

        $validated = $request->validate([
            // Reception section
            'name'           => 'required|string|max:255',
            'phone'          => 'nullable|string|max:20',
            'email'          => 'nullable|email|max:255',
            'age'            => 'nullable|integer|min:0|max:150',
            'health_problem' => 'nullable|string|max:5000',
            'booking_status' => 'required|in:submitted,booked,waiting,cancelled',
            'doctor_id'      => 'nullable|exists:users,id',

            // Doctor section
            'diagnosis'      => 'nullable|string|max:5000',
            'prescription'   => 'nullable|string|max:5000',
            'medicines'      => 'nullable|string|max:2000',
            'is_completed'   => 'nullable|boolean',
            'is_phone_verified' => 'nullable|boolean',
            'is_email_verified' => 'nullable|boolean',
        ]);

        // Convert comma-separated medicines string → array
        if (!empty($validated['medicines'])) {
            $validated['medicines'] = array_map(
                'trim',
                explode(',', $validated['medicines'])
            );
        } else {
            $validated['medicines'] = null;
        }

        // Checkbox comes in as "1" or absent; coerce to bool
        $validated['is_completed'] = $request->boolean('is_completed');
        $validated['is_phone_verified'] = $request->boolean('is_phone_verified');
        $validated['is_email_verified'] = $request->boolean('is_email_verified');

        $oldStatus = $patient->booking_status;
        $patient->update($validated);

        // If status changed to 'booked' or 'cancelled', notify the patient
        if ($oldStatus !== $patient->booking_status && in_array($patient->booking_status, ['booked', 'cancelled'])) {
            if ($patient->email) {
                $doctor = $patient->doctor_id ? User::find($patient->doctor_id) : null;
                $status = ($patient->booking_status === 'booked') ? 'confirmed' : 'cancelled';
                \Illuminate\Support\Facades\Mail::to($patient->email)->send(new \App\Mail\AppointmentStatusUpdated($patient, $status, $doctor));
            }
        }

        return redirect()
            ->route('admin.patients.edit', $id)
            ->with('success', 'Patient record updated successfully.');
    }

    /**
     * Delete a patient record.
     */
    /*
    public function destroy($id): RedirectResponse
    {
        $patient = Patient::findOrFail($id);
        $patient->delete();

        return redirect()
            ->route('admin.patients.index')
            ->with('success', 'Patient record deleted.');
    }
    */

    /**
     * View the medical report for a patient.
     */
    public function report($id): View
    {
        $patient = Patient::findOrFail($id);
        return view('doctor.report', compact('patient'));
    }

    /**
     * Export patients to Excel.
     */
    public function exportExcel(Request $request)
    {
        return Excel::download(new PatientsExport($request), 'patients_records_' . now()->format('Y-m-d') . '.xlsx');
    }

    /**
     * Export patients to PDF.
     */
    public function exportPdf(Request $request)
    {
        $query = Patient::query()->latest();

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('health_problem', 'like', "%{$search}%");
            });
        }

        if ($status = $request->get('status')) {
            $query->where('booking_status', $status);
        }

        if ($type = $request->get('type')) {
            if ($type === 'new') {
                $query->whereColumn('id', 'patient_uid');
            } elseif ($type === 'returning') {
                $query->whereColumn('id', '!=', 'patient_uid');
            }
        }

        $patients = $query->get();
        $pdf = Pdf::loadView('admin.patients.pdf', compact('patients'));
        
        return $pdf->download('patients_records_' . now()->format('Y-m-d') . '.pdf');
    }
}
