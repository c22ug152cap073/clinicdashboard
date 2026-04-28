<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Medical Report - {{ $patient->name }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Outfit', sans-serif;
            line-height: 1.6;
            color: #333;
            margin: 0;
            padding: 40px;
            background: #fff;
        }
        .report-header {
            text-align: center;
            border-bottom: 2px solid #0ea5e9;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .clinic-name {
            font-size: 24px;
            font-weight: 800;
            color: #0ea5e9;
            margin: 0;
            text-transform: uppercase;
        }
        .report-title {
            font-size: 18px;
            font-weight: 600;
            margin: 5px 0 0;
            color: #64748b;
        }
        .section {
            margin-bottom: 30px;
        }
        .section-title {
            font-size: 14px;
            font-weight: 700;
            color: #0ea5e9;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 5px;
            margin-bottom: 15px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        td {
            padding: 8px 0;
            vertical-align: top;
        }
        .label {
            font-weight: 600;
            width: 150px;
            color: #64748b;
        }
        .content-box {
            background: #f0f9ff;
            padding: 20px;
            border-radius: 12px;
            border: 1px solid #bae6fd;
            min-height: 50px;
            white-space: pre-line;
        }
        .footer {
            margin-top: 50px;
            padding-top: 20px;
            border-top: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            font-size: 12px;
            color: #94a3b8;
        }
        .signature {
            margin-top: 40px;
            text-align: right;
        }
        .sign-line {
            display: inline-block;
            border-top: 1px solid #333;
            width: 200px;
            margin-top: 10px;
        }

        @media print {
            .no-print { display: none; }
            body { padding: 0; }
        }
    </style>
</head>
<body>
    <div class="no-print" style="margin-bottom: 20px; text-align: right;">
        <button onclick="window.print()" style="background: #0ea5e9; color: #fff; border: none; padding: 10px 20px; border-radius: 8px; font-weight: 700; cursor: pointer;">
            🖨️ Save as PDF / Print
        </button>
    </div>

    <div class="report-header">
        <h1 class="clinic-name">{{ config('app.name', 'Clinic Dashboard') }}</h1>
        <p class="report-title">OFFICIAL MEDICAL REPORT</p>
    </div>

    <div class="section">
        <h2 class="section-title">Patient Information</h2>
        <table>
            <tr>
                <td class="label">Patient Name:</td>
                <td>{{ $patient->name }}</td>
                <td class="label">Patient ID:</td>
                <td>#{{ $patient->patient_uid ?: $patient->id }}</td>
            </tr>
            <tr>
                <td class="label">Age:</td>
                <td>{{ $patient->age }}</td>
                <td class="label">Date:</td>
                <td>{{ date('d M, Y') }}</td>
            </tr>
            <tr>
                <td class="label">Phone:</td>
                <td>{{ $patient->phone }} @if($patient->is_phone_verified) <span style="font-size: 10px; color: #16a34a;">(Verified)</span> @endif</td>
                <td class="label">Email:</td>
                <td>{{ $patient->email ?? 'N/A' }} @if($patient->is_email_verified) <span style="font-size: 10px; color: #16a34a;">(Verified)</span> @endif</td>
            </tr>
        </table>
    </div>

    <div class="section">
        <h2 class="section-title">Chief Complaint</h2>
        <div class="content-box">
            {{ $patient->health_problem }}
        </div>
    </div>

    <div class="section">
        <h2 class="section-title">Diagnosis</h2>
        <div class="content-box">
            {{ $patient->diagnosis ?? 'No diagnosis recorded.' }}
        </div>
    </div>



    <div class="section">
        <h2 class="section-title">Recommended Medicines</h2>
        <div class="content-box">
            @if(is_array($patient->medicines))
                {{ implode(', ', $patient->medicines) }}
            @else
                {{ $patient->medicines ?? 'No medicines prescribed.' }}
            @endif
        </div>
    </div>

    <div class="signature">
        <p>Authorized Medical Practitioner</p>
        <span class="sign-line"></span>
        <p style="font-size: 12px; color: #64748b;">(Date & Stamp)</p>
    </div>

    <div class="footer">
        <span>Report Generated: {{ date('Y-m-d H:i') }}</span>
        <span>Electronic Health Record System</span>
    </div>

    <script>
        // Auto-trigger print if requested via URL param
        if (window.location.search.includes('print=true')) {
            window.print();
        }
    </script>
</body>
</html>
