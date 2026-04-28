<?php
namespace App\Exports;

use App\Models\Patient;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class DoctorPatientsExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    protected $request;
    protected $doctorId;

    public function __construct($request, $doctorId)
    {
        $this->request = $request;
        $this->doctorId = $doctorId;
    }

    public function query()
    {
        $query = Patient::query()->where('doctor_id', $this->doctorId)->latest();

        if ($search = $this->request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('health_problem', 'like', "%{$search}%");
            });
        }

        if ($status = $this->request->get('status')) {
            $isCompleted = ($status === 'completed');
            $query->where('is_completed', $isCompleted);
        }

        if ($type = $this->request->get('type')) {
            if ($type === 'new') {
                $query->whereColumn('id', 'patient_uid');
            } elseif ($type === 'returning') {
                $query->whereColumn('id', '!=', 'patient_uid');
            }
        }

        return $query;
    }

    public function headings(): array
    {
        return [
            'ID',
            'Name',
            'Phone',
            'Age',
            'Health Problem',
            'Status',
            'Created At',
        ];
    }

    public function map($patient): array
    {
        return [
            $patient->patient_uid ?: $patient->id,
            $patient->name,
            $patient->phone ?: '—',
            $patient->age ?: '—',
            $patient->health_problem,
            $patient->is_completed ? 'Reviewed' : 'Pending',
            $patient->created_at->format('d M Y'),
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']], 'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '0EA5E9']]],
        ];
    }
}
