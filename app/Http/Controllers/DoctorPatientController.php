<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DoctorPatientController extends Controller
{
    /**
     * Show a paginated list of patients assigned to the logged‑in doctor with optional filters.
     */
    public function index(Request $request): View
    {
        // Base query: patients belonging to the authenticated doctor
        $query = Patient::where('doctor_id', auth()->id());

        // ------- Filters -------
        // Name / email search (case‑insensitive)
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%");
            });
        }

        // Status filter (pending, booked, completed)
        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        // Age range filter
        if ($ageMin = $request->input('age_min')) {
            $query->where('age', '>=', (int) $ageMin);
        }
        if ($ageMax = $request->input('age_max')) {
            $query->where('age', '<=', (int) $ageMax);
        }
        // ----------------------

        // Order by latest activity
        $perPage  = in_array((int) $request->get('per_page'), [5, 10, 15, 25, 50])
                     ? (int) $request->get('per_page')
                     : 10;
        $patients = $query->orderBy('created_at', 'desc')->paginate($perPage);
        // Preserve filter values in pagination links
        $patients->appends($request->except('page'));

        return view('doctor.patients', compact('patients'));
    }

    /**
     * Show details for a single patient.
     */
    public function show($id)
    {
        $patient = Patient::findOrFail($id);
        return view('doctor.patient-detail', compact('patient'));
    }
}
