<?php

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Appointment;
use App\Models\Branch;

$branch = Branch::first();
if (!$branch) {
    echo "ERROR: No branches found in database.\n";
    exit(1);
}

$appointment = Appointment::create([
    'patient_name'     => 'Test Patient',
    'phone'            => '03001234567',
    'email'            => null,
    'age'              => 30,
    'gender'           => 'Male',
    'branch_id'        => $branch->id,
    'appointment_date' => '2026-05-10',
    'appointment_time' => '10:00',
    'notes'            => 'Test notes for verification',
]);

echo "✅ Appointment created successfully!\n";
echo "   ID     : " . $appointment->id . "\n";
echo "   Name   : " . $appointment->patient_name . "\n";
echo "   Branch : " . $appointment->branch->name . "\n";
echo "   Date   : " . $appointment->appointment_date->format('d M Y') . "\n";
echo "   Time   : " . $appointment->appointment_time . "\n";
echo "   Status : " . $appointment->status . "\n";

// Test status update
$appointment->updateStatus('waiting');
echo "   Status after update: " . $appointment->fresh()->status . "\n";

// Cleanup
$appointment->delete();
echo "   (Test record cleaned up)\n";
