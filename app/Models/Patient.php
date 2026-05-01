<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'patient_uid',
    'name',
    'phone',
    'email',
    'age',
    'health_problem',
    'diagnosis',
    'prescription',
    'medicines',
    'is_completed',
    'is_phone_verified',
    'is_email_verified',
])]
class Patient extends Model
{
    public const STATUS_SUBMITTED = 'submitted';

    public const STATUS_BOOKED = 'booked';

    public const STATUS_CANCELLED = 'cancelled';

    protected $fillable = [
        'patient_uid',
        'name',
        'phone',
        'email',
        'age',
        'health_problem',
        'diagnosis',
        'prescription',
        'medicines',
        'is_completed',
        'status',
        'booking_status',
        'cancellation_reason',
        'notified_patient_on_cancel',
        'doctor_id',
        'booking_session',
        'report_file',
        'is_phone_verified',
        'is_email_verified',
    ];

    protected $casts = [
        'medicines' => 'array',
        'report_file' => 'array',
        'notified_patient_on_cancel' => 'boolean',
        'is_completed' => 'boolean',
        'is_phone_verified' => 'boolean',
        'is_email_verified' => 'boolean',
    ];
}
