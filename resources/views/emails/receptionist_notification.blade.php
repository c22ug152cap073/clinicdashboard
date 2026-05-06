<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>New Appointment Request</title>
</head>
<body style="font-family: 'Outfit', sans-serif; color: #0f172a; background: #f0f9ff; padding: 2rem;">
    <h2 style="color: #0ea5e9;">New Appointment Request</h2>
    <p>A new appointment request has been submitted through the portal.</p>
    <p><strong>Appointment Details:</strong></p>
    <ul>
        <li><strong>Patient Name:</strong> {{ $appointment->patient_name }}</li>
        <li><strong>Branch:</strong> {{ $appointment->branch->name ?? 'N/A' }}</li>
        <li><strong>Date:</strong> {{ $appointment->appointment_date->format('d M Y') }}</li>
        <li><strong>Time:</strong> {{ $appointment->appointment_time }}</li>
        <li><strong>Email:</strong> {{ $appointment->email ?? 'N/A' }}</li>
        <li><strong>Phone:</strong> {{ $appointment->phone }}</li>
        <li><strong>Age:</strong> {{ $appointment->age }}</li>
        <li><strong>Gender:</strong> {{ $appointment->gender }}</li>
        <li><strong>Notes:</strong> {{ $appointment->notes ?? 'None' }}</li>
    </ul>
    <p>Please log in to the Book Appointment Terminal to review and assign a physician.</p>
    <p>Best regards,<br/>ClinicDash System</p>
</body>
</html>
