<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;
use App\Exports\DoctorPatientsExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\View\View;

class DoctorController extends Controller
{
    public function index(Request $request): View
    {
        $query = Patient::where('doctor_id', $request->user()->id)->latest();

        // Smart Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('phone', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%")
                  ->orWhere('health_problem', 'LIKE', "%{$search}%");
            });
        }

        // Status Filter
        if ($request->filled('status')) {
            if ($request->status === 'completed') {
                $query->where('is_completed', true);
            } elseif ($request->status === 'pending') {
                $query->where('is_completed', false);
            }
        }

        // Type Filter (New vs Returning)
        if ($request->filled('type')) {
            if ($request->type === 'new') {
                $query->whereColumn('id', 'patient_uid');
            } elseif ($request->type === 'returning') {
                $query->whereColumn('id', '!=', 'patient_uid');
            }
        }

        $perPage = in_array((int) $request->get('per_page'), [5, 10, 15, 25, 50])
                     ? (int) $request->get('per_page')
                     : 15;

        $patients = $query->where('is_completed', true)->paginate($perPage)->withQueryString();

        return view('doctor.patients', [
            'patients' => $patients,
            'totalCompleted' => Patient::where('doctor_id', $request->user()->id)->where('is_completed', true)->count(),
        ]);
    }

    public function show(Request $request, $id): View
    {
        $patient = Patient::where('id', $id)
            ->where('doctor_id', $request->user()->id)
            ->firstOrFail();

        return view('doctor.patient-detail', [
            'patient' => $patient,
        ]);
    }

    public function update(Request $request, $id)
    {
        $patient = Patient::where('id', $id)
            ->where('doctor_id', $request->user()->id)
            ->firstOrFail();

        $validated = $request->validate([
            'health_problem' => 'nullable|string|max:5000',
            'diagnosis' => 'nullable|string',
            'medicines' => 'nullable|string',
            'is_completed' => 'nullable|boolean',
            'report_files' => ($patient->report_file ? 'nullable' : 'required') . '|array',
            'report_files.*' => 'file|mimes:pdf|max:10240', // Max 10MB per file
        ]);

        $data = [
            'health_problem' => $request->health_problem,
            'diagnosis' => $request->diagnosis,
            'is_completed' => $request->has('is_completed'),
        ];
        
        $currentReports = is_array($patient->report_file) ? $patient->report_file : ($patient->report_file ? [$patient->report_file] : []);

        if ($request->hasFile('report_files')) {
            foreach ($request->file('report_files') as $file) {
                $currentReports[] = $file->store('reports', 'public');
            }
        }

        $data['report_file'] = $currentReports;

        if (isset($request->medicines)) {
            $data['medicines'] = array_map('trim', explode(',', $request->medicines));
        }

        $patient->update($data);

        return redirect()->route('doctor.patient.show', $id)->with('success', 'Patient record updated successfully.');
    }

    public function downloadZip($id)
    {
        $patient = Patient::findOrFail($id);
        $files = $patient->report_file;

        if (empty($files) || !is_array($files)) {
            return redirect()->back()->with('error', 'No files found for this patient.');
        }

        $zip = new \ZipArchive();
        $fileName = 'patient_' . $patient->id . '_reports.zip';
        $zipPath = storage_path('app/public/' . $fileName);

        if ($zip->open($zipPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) === TRUE) {
            foreach ($files as $file) {
                $filePath = storage_path('app/public/' . $file);
                if (file_exists($filePath)) {
                    $zip->addFile($filePath, basename($file));
                }
            }
            $zip->close();
        }

        return response()->download($zipPath)->deleteFileAfterSend(true);
    }

    /**
     * Export doctor's patients to Excel.
     */
    public function exportExcel(Request $request)
    {
        return Excel::download(new DoctorPatientsExport($request, auth()->id()), 'my_patients_' . now()->format('Y-m-d') . '.xlsx');
    }

    /**
     * Export doctor's patients to PDF.
     */
    public function exportPdf(Request $request)
    {
        $query = Patient::query()->where('doctor_id', auth()->id())->latest();

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('health_problem', 'like', "%{$search}%");
            });
        }

        if ($status = $request->get('status')) {
            $isCompleted = ($status === 'completed');
            $query->where('is_completed', $isCompleted);
        }

        if ($type = $request->get('type')) {
            if ($type === 'new') {
                $query->whereColumn('id', 'patient_uid');
            } elseif ($type === 'returning') {
                $query->whereColumn('id', '!=', 'patient_uid');
            }
        }

        $patients = $query->get();
        $pdf = Pdf::loadView('doctor.patients_pdf', compact('patients'));
        
        return $pdf->download('my_patients_' . now()->format('Y-m-d') . '.pdf');
    }

    public function report(Request $request, $id): View
    {
        $patient = Patient::where('id', $id)
            ->where('doctor_id', $request->user()->id)
            ->firstOrFail();

        return view('doctor.report', ['patient' => $patient]);
    }
}
