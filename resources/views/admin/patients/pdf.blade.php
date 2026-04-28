<!DOCTYPE html>
<html>
<head>
    <title>Patient Records Report</title>
    <style>
        body { font-family: 'Helvetica', 'Arial', sans-serif; color: #1e293b; font-size: 12px; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #0ea5e9; padding-bottom: 10px; }
        .header h1 { color: #0ea5e9; margin: 0; font-size: 24px; }
        .header p { margin: 5px 0; color: #64748b; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th { background-color: #f0f9ff; color: #0369a1; text-align: left; padding: 10px; border: 1px solid #bae6fd; text-transform: uppercase; font-size: 10px; letter-spacing: 0.5px; }
        td { padding: 10px; border: 1px solid #e0f2fe; }
        .footer { text-align: center; font-size: 10px; color: #94a3b8; margin-top: 30px; }
        .badge { padding: 3px 8px; border-radius: 10px; font-size: 10px; font-weight: bold; }
        .badge-submitted { background-color: #e0f2fe; color: #0369a1; }
        .badge-booked { background-color: #dcfce7; color: #15803d; }
        .badge-waiting { background-color: #fef3c7; color: #92400e; }
        .badge-cancelled { background-color: #fee2e2; color: #991b1b; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Patient Records Report</h1>
        <p>Generated on {{ now()->format('d M Y, h:i A') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Phone</th>
                <th>Age</th>
                <th>Status</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @foreach($patients as $patient)
            <tr>
                <td>#{{ $patient->patient_uid ?: $patient->id }}</td>
                <td style="font-weight: bold;">{{ $patient->name }}</td>
                <td>{{ $patient->phone ?: '—' }}</td>
                <td>{{ $patient->age ?: '—' }}</td>
                <td>
                    <span class="badge badge-{{ $patient->booking_status ?? 'submitted' }}">
                        {{ ucfirst($patient->booking_status ?? 'submitted') }}
                    </span>
                </td>
                <td>{{ $patient->created_at->format('d M Y') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        &copy; {{ date('Y') }} Clinic Management System. All rights reserved.
    </div>
</body>
</html>
