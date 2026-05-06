<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Branch;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PatientIntakeController extends Controller
{
    public function create(): View
    {
        $branches = Branch::all();
        return view('patients.intake', compact('branches'));
    }

    public function store(Request $request): RedirectResponse
    {
        // Normalize phone: remove non-numeric characters for consistent duplicate checking
        if ($request->filled('phone')) {
            $normalizedPhone = preg_replace('/[^0-9+]/', '', $request->phone);
            $request->merge(['phone' => $normalizedPhone]);
        }

        $validated = $request->validate([
            'patient_name'     => ['required', 'string', 'max:255'],
            'phone'            => ['required', 'string', 'max:32'],
            'email'            => ['nullable', 'email', 'max:255'],
            'age'              => ['required', 'integer', 'min:0', 'max:150'],
            'gender'           => ['required', 'string', 'in:Male,Female,Other'],
            'branch_id'        => ['required', 'exists:branches,id'],
            'appointment_date' => ['required', 'date', 'after_or_equal:today'],
            'appointment_time' => ['required', 'date_format:H:i'],
            'notes'            => ['nullable', 'string', 'max:5000'],
        ]);

        // Check for scheduling conflicts (same branch, same date, same time)
        if (Appointment::hasConflict($validated['branch_id'], $validated['appointment_date'], $validated['appointment_time'])) {
            return back()->withInput()->withErrors(['appointment_time' => 'This slot is already booked. Please choose another time.']);
        }

        // Prevent duplicate pending bookings for the same person (same day)
        $duplicate = Appointment::where('phone', $validated['phone'])
            ->where('appointment_date', $validated['appointment_date'])
            ->whereIn('status', [Appointment::STATUS_BOOKED, Appointment::STATUS_WAITING])
            ->exists();

        if ($duplicate) {
            return back()->withInput()->withErrors(['phone' => 'You already have an appointment booked for this date.']);
        }

        if ($validated['email']) {
            $duplicateEmail = Appointment::where('email', $validated['email'])
                ->where('appointment_date', $validated['appointment_date'])
                ->whereIn('status', [Appointment::STATUS_BOOKED, Appointment::STATUS_WAITING])
                ->exists();
            if ($duplicateEmail) {
                return back()->withInput()->withErrors(['email' => 'An appointment with this email is already booked for this date.']);
            }
        }

        // Link to existing patient or create new one
        $patient = \App\Models\Patient::findByContact($validated['phone'], $validated['email']);
        if (!$patient) {
            $patient = \App\Models\Patient::create([
                'patient_uid' => (int) \App\Models\Patient::max('patient_uid') + 1,
                'name' => $validated['patient_name'],
                'phone' => $validated['phone'],
                'email' => $validated['email'],
                'age' => $validated['age'],
                'gender' => $validated['gender'],
                'status' => 'pending',
            ]);
        }

        $validated['patient_id'] = $patient->id;
        $validated['patient_uid'] = $patient->patient_uid; // Store UID in appointment for quick lookup
        $validated['status'] = Appointment::STATUS_BOOKED;

        $appointment = Appointment::create($validated);

        // Send email notifications
        if ($appointment->email) {
            try {
                \Illuminate\Support\Facades\Mail::to($appointment->email)
                    ->send(new \App\Mail\PatientBooked($appointment));

                $receptionistEmail = \App\Models\Setting::where('key', 'email_support')
                    ->value('value') ?? 'reception@clinic.com';

                \Illuminate\Support\Facades\Mail::to($receptionistEmail)
                    ->send(new \App\Mail\NewAppointmentNotification($appointment));
            } catch (\Exception $e) {
                \Log::error('Mail sending failed: ' . $e->getMessage());
            }
        }

        return redirect()
            ->route('patients.create')
            ->with('status', 'Your appointment has been booked successfully! We will contact you shortly.');
    }
}
