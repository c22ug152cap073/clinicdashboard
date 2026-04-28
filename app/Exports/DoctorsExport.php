<?php
namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class DoctorsExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    public function query()
    {
        return User::where('role', 'doctor')->orderBy('name', 'asc');
    }

    public function headings(): array
    {
        return [
            'Name',
            'Email',
            'Specialization',
            'Availability Status',
        ];
    }

    public function map($doctor): array
    {
        return [
            $doctor->name,
            $doctor->email,
            $doctor->specialization ?: 'General Practitioner',
            $doctor->is_available ? 'Available' : 'Unavailable',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']], 'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '0EA5E9']]],
        ];
    }
}
