<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>New Appointment Request</title>
</head>
<body style="font-family: 'Outfit', sans-serif; color: #0f172a; background: #f0f9ff; padding: 2rem;">
    <h2 style="color: #0ea5e9;">New Appointment Request</h2>
    <p>A new patient has submitted an intake form through the terminal.</p>
    <p><strong>Patient Details:</strong></p>
    <ul>
        <li><strong>Name:</strong> {{ $patient->name }}</li>
        <li><strong>Email:</strong> {{ $patient->email }}</li>
        <li><strong>Phone:</strong> {{ $patient->phone }}</li>
        <li><strong>Age:</strong> {{ $patient->age }}</li>
        <li><strong>Symptoms:</strong> {{ $patient->health_problem }}</li>
    </ul>
    <p>Please log in to the Book Appointment Terminal to review and assign a physician.</p>
    <p>Best regards,<br/>ClinicDash System</p>
</body>
</html>
