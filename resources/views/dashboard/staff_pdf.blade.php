<!DOCTYPE html>
<html>
<head>
    <title>Clinic Staff Directory</title>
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
        .badge-doctor { background-color: #dcfce7; color: #15803d; }
        .badge-receptionist { background-color: #fef3c7; color: #92400e; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Clinic Staff Directory</h1>
        <p>Generated on {{ now()->format('d M Y, h:i A') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Login ID</th>
                <th>Role</th>
                <th>Specialization</th>
            </tr>
        </thead>
        <tbody>
            @foreach($staff as $s)
            <tr>
                <td style="font-weight: bold;">{{ $s->name }}</td>
                <td>{{ $s->login_id }}</td>
                <td>
                    <span class="badge badge-{{ $s->role }}">
                        {{ ucfirst($s->role) }}
                    </span>
                </td>
                <td>{{ $s->specialization ?: '—' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        &copy; {{ date('Y') }} Clinic Management System. All rights reserved.
    </div>
</body>
</html>
