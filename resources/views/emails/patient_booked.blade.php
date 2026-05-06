<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Appointment Booking Confirmation</title>
</head>
<body style="font-family: 'Outfit', sans-serif; color: #0f172a; background: #f0f9ff; padding: 2rem;">
    <h2 style="color: #0ea5e9;">Thank you for booking your appointment</h2>
    <p>Dear {{ $appointment->patient_name }},</p>
    <p>Thank you for booking your appointment. Please wait for confirmation regarding your consultation.</p>
    <p><strong>Appointment Details:</strong></p>
    <ul>
        <li><strong>Name:</strong> {{ $appointment->patient_name }}</li>
        <li><strong>Branch:</strong> {{ $appointment->branch->name ?? 'N/A' }}</li>
        <li><strong>Date:</strong> {{ $appointment->appointment_date->format('d M Y') }}</li>
        <li><strong>Time:</strong> {{ $appointment->appointment_time }}</li>
        <li><strong>Email:</strong> {{ $appointment->email ?? 'N/A' }}</li>
        <li><strong>Phone:</strong> {{ $appointment->phone }}</li>
        <li><strong>Age:</strong> {{ $appointment->age }}</li>
        <li><strong>Gender:</strong> {{ $appointment->gender }}</li>
        <li><strong>Notes:</strong> {{ $appointment->notes ?? 'None' }}</li>
    </ul>
    <p>Thank you for choosing our clinic.</p>
    <p>Best regards,<br/>ClinicDash Team</p>
</body>
</html>
