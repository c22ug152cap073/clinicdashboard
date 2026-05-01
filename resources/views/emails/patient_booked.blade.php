<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Appointment Booking Confirmation</title>
</head>
<body style="font-family: 'Outfit', sans-serif; color: #0f172a; background: #f0f9ff; padding: 2rem;">
    <h2 style="color: #0ea5e9;">Thank you for booking your appointment</h2>
    <p>Dear {{ $patient->name }},</p>
    <p>Thank you for booking your appointment, please wait for confirmation for the consultation.</p>
    <p>Details submitted:</p>
    <ul>
        <li><strong>Name:</strong> {{ $patient->name }}</li>
        <li><strong>Email:</strong> {{ $patient->email }}</li>
        <li><strong>Phone:</strong> {{ $patient->phone }}</li>
        <li><strong>Age:</strong> {{ $patient->age }}</li>
        <li><strong>Health Problem:</strong> {{ $patient->health_problem }}</li>
    </ul>
    <p>Thank you for choosing our clinic.</p>
    <p>Best regards,<br/>ClinicDash Team</p>
</body>
</html>
