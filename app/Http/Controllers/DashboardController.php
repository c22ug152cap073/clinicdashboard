<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Exports\PatientsExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class DashboardController extends Controller
{
    public function admin(): View
    {
        $settings = \App\Models\Setting::pluck('value', 'key')->toArray();

        // Data for Charts
        $registrationHistory = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $registrationHistory[] = [
                'date' => now()->subDays($i)->format('M d'),
                'count' => Patient::whereDate('created_at', $date)->count()
            ];
        }

        $statusDistribution = [
            'completed' => Patient::where('is_completed', true)->count(),
            'waiting'   => Patient::where('booking_status', 'waiting')->count(),
            'cancelled' => Patient::where('booking_status', 'cancelled')->count(),
        ];

        return view('dashboard.admin', [
            'recentPatients' => Patient::query()->latest()->take(10)->get(),
            'newRegistrations' => Patient::whereColumn('id', 'patient_uid')->latest()->paginate(5, ['*'], 'new_page')->withQueryString(),
            'returningVisits' => Patient::whereColumn('id', '!=', 'patient_uid')->latest()->paginate(5, ['*'], 'ret_page')->withQueryString(),
            'totalPatients' => Patient::count(),
            'totalDoctors' => \App\Models\User::where('role', 'doctor')->count(),
            'newToday' => Patient::whereDate('created_at', today())->count(),
            'visitedPatients' => Patient::where('is_completed', true)->count(),
            'waitingPatients' => Patient::where('booking_status', 'waiting')->count(),
            'cancelledPatients' => Patient::where('booking_status', 'cancelled')->count(),
            'registrationHistory' => $registrationHistory,
            'statusDistribution' => $statusDistribution,
            'settings' => $settings,
        ]);
    }

    public function doctor(Request $request): View
    {
        $doctor = $request->user();

        $perPage = in_array((int) $request->get('per_page'), [5, 10, 15, 25, 50])
                     ? (int) $request->get('per_page')
                     : 10;

        $query = Patient::where('doctor_id', $doctor->id);

        // Smart Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('phone', 'LIKE', "%{$search}%")
                  ->orWhere('health_problem', 'LIKE', "%{$search}%");
            });
        }

        // Status Filter - Default to pending if not specified
        if ($request->filled('status')) {
            if ($request->status === 'completed') {
                $query->where('is_completed', true);
            } elseif ($request->status === 'pending') {
                $query->where('is_completed', false);
            }
        } else {
            $query->where('is_completed', false);
        }

        $data = [
            'user' => $doctor,
            'patients' => Patient::where('doctor_id', $doctor->id)
                ->where('is_completed', false)
                ->latest()
                ->get(),
            'totalAssigned' => Patient::where('doctor_id', $doctor->id)->count(),
            'history' => $query->latest()->paginate($perPage)->withQueryString(),
        ];

        if ($request->ajax()) {
            return view('dashboard.partials.doctor_table', $data);
        }

        return view('dashboard.doctor', $data);
    }

    public function receptionist(Request $request): View
    {
        $nextPatientId = (int) \App\Models\Patient::max('patient_uid') + 1;
        
        // Fetch new online bookings from the unified Appointment system
        $onlineBookings = \App\Models\Appointment::with(['patient', 'branch'])
            ->where('status', \App\Models\Appointment::STATUS_BOOKED)
            ->latest()
            ->get();

        return view('dashboard.receptionist', [
            'user' => $request->user(),
            'nextPatientId' => $nextPatientId,
            'onlineBookings' => $onlineBookings,
            'doctors' => \App\Models\User::where('role', 'doctor')->get(),
        ]);
    }

    public function patientsIndex(Request $request): View
    {
        $query = Patient::query()->latest();

        if ($request->query('type') === 'new') {
            $query->whereColumn('id', 'patient_uid');
        } elseif ($request->query('type') === 'returning') {
            $query->whereColumn('id', '!=', 'patient_uid');
        }

        $perPage = in_array((int) $request->get('per_page'), [5, 10, 15, 25, 50])
                     ? (int) $request->get('per_page')
                     : 15;

        return view('patients.index', [
            'patients' => $query->paginate($perPage)->withQueryString(),
        ]);
    }

    /**
     * Export online bookings to Excel.
     */
    public function exportOnlineBookingsExcel(Request $request)
    {
        $request->merge(['status' => 'pending']); // Force 'pending' for online bookings
        return Excel::download(new PatientsExport($request), 'online_bookings_' . now()->format('Y-m-d') . '.xlsx');
    }

    /**
     * Export online bookings to PDF.
     */
    public function exportOnlineBookingsPdf()
    {
        $patients = Patient::where('booking_status', 'pending')->latest()->get();
        $pdf = Pdf::loadView('admin.patients.pdf', compact('patients'));
        
        return $pdf->download('online_bookings_' . now()->format('Y-m-d') . '.pdf');
    }
}
