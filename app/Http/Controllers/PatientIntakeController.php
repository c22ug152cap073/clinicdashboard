<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PatientIntakeController extends Controller
{
    public function create(): View
    {
        return view('patients.intake');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:32'],
            'email' => ['required', 'email', 'max:255', 'unique:patients,email'],
            'age' => ['required', 'integer', 'min:0', 'max:150'],
            'health_problem' => ['required', 'string', 'max:5000'],
        ]);

        $validated['booking_status'] = 'pending';
        $validated['notified_patient_on_cancel'] = false;

        $patient = Patient::query()->create($validated);
        
        if ($request->hasFile('report_files')) {
            $reports = [];
            foreach ($request->file('report_files') as $file) {
                $reports[] = $file->store('reports', 'public');
            }
            $patient->update(['report_file' => $reports]);
        }

        try {
            // Send booking confirmation email to Patient
            \Illuminate\Support\Facades\Mail::to($patient->email)->send(new \App\Mail\PatientBooked($patient));

            // Notify Receptionist about new request
            $receptionistEmail = \App\Models\Setting::where('key', 'email_support')->value('value') ?? 'reception@clinic.com';
            \Illuminate\Support\Facades\Mail::to($receptionistEmail)->send(new \App\Mail\NewAppointmentNotification($patient));
        } catch (\Exception $e) {
            \Log::error("Mail sending failed: " . $e->getMessage());
        }

        return redirect()
            ->route('patients.create')
            ->with('status', 'Thank you. Your details have been submitted.');
    }
}
