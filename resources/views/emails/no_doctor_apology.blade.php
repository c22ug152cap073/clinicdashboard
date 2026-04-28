<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; line-height: 1.6; color: #334155; }
        .container { max-width: 600px; margin: 20px auto; padding: 20px; border: 1px solid #e2e8f0; border-radius: 12px; }
        .header { text-align: center; margin-bottom: 30px; }
        .logo { color: #0ea5e9; font-size: 24px; font-weight: bold; }
        .content { background: #f8fafc; padding: 25px; border-radius: 8px; }
        .footer { text-align: center; margin-top: 30px; font-size: 12px; color: #94a3b8; }
        .btn { display: inline-block; padding: 10px 20px; background-color: #0ea5e9; color: white; text-decoration: none; border-radius: 6px; font-weight: bold; margin-top: 15px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">Clinic Portal</div>
            <h2>Appointment Apology</h2>
        </div>
        
        <div class="content">
            <p>Dear <strong>{{ $patient->name }}</strong>,</p>
            
            <p>We are writing to sincerely apologize. We received your appointment request, but unfortunately, **no doctors are currently available** to take new consultations at this time.</p>
            
            <p>As a result, we have had to cancel your current booking request. We value your health and encourage you to try booking again later or visit us during our next available window.</p>
            
            <p><strong>Request Details:</strong><br>
            Patient ID: #{{ $patient->patient_uid ?: 'Pending' }}<br>
            Status: Cancelled (No Doctor Available)</p>
            
            <a href="{{ url('/') }}" class="btn">Return to Website</a>
        </div>
        
        <div class="footer">
            &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
        </div>
    </div>
</body>
</html>
