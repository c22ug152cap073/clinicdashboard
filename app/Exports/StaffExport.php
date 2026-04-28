<?php
namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class StaffExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    public function query()
    {
        return User::whereIn('role', ['doctor', 'receptionist'])->orderBy('role', 'asc')->orderBy('name', 'asc');
    }

    public function headings(): array
    {
        return [
            'Name',
            'Login ID',
            'Email',
            'Role',
            'Specialization',
        ];
    }

    public function map($user): array
    {
        return [
            $user->name,
            $user->login_id,
            $user->email,
            ucfirst($user->role),
            $user->specialization ?: '—',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']], 'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '0EA5E9']]],
        ];
    }
}
