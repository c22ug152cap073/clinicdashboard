<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Appointment Update</title>
</head>
<body style="font-family: 'Outfit', sans-serif; color: #0f172a; background: #f0f9ff; padding: 2rem;">
    @if($status === 'confirmed')
        <h2 style="color: #0ea5e9;">Appointment Confirmed</h2>
        <p>Dear {{ $patient->name }},</p>
        <p>Your appointment has been confirmed. Please find the details below:</p>
        <div style="background: white; padding: 1.5rem; border-radius: 12px; border: 1px solid #bae6fd; margin: 1rem 0;">
            <p style="margin: 0;"><strong>Physician:</strong> Dr. {{ $doctor->name }}</p>
            <p style="margin: 0.5rem 0 0;"><strong>Specialization:</strong> {{ $doctor->specialization ?? 'General Practitioner' }}</p>
            <p style="margin: 0.5rem 0 0;"><strong>Location:</strong> Main Clinic</p>
        </div>
        <p>Please arrive 10 minutes before your scheduled consultation.</p>
    @else
        <h2 style="color: #dc2626;">Appointment Cancelled</h2>
        <p>Dear {{ $patient->name }},</p>
        <p>We regret to inform you that your appointment request has been cancelled.</p>
        @if($reason)
            <div style="background: #fef2f2; padding: 1rem; border-radius: 8px; border: 1px solid #fecaca; color: #991b1b; margin: 1rem 0;">
                <strong>Reason:</strong> {{ $reason }}
            </div>
        @endif
        <p>If you have any questions or would like to reschedule, please contact our support team.</p>
    @endif
    
    <p>Thank you for choosing ClinicDash.</p>
    <p>Best regards,<br/>ClinicDash Team</p>
</body>
</html>
