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
    'gender',
    'branch_id',
    'appointment_date',
    'appointment_time',
])]
class Patient extends Model
{
    public const STATUS_SUBMITTED = 'submitted';

    public const STATUS_BOOKED = 'booked';

    public const STATUS_CANCELLED = 'cancelled';

    protected $fillable = [
        'patient_uid',
        'appointment_id',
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
        'gender',
        'branch_id',
        'appointment_date',
        'appointment_time',
    ];

    protected $casts = [
        'medicines' => 'array',
        'report_file' => 'array',
        'notified_patient_on_cancel' => 'boolean',
        'is_completed' => 'boolean',
        'is_phone_verified' => 'boolean',
        'is_email_verified' => 'boolean',
        'appointment_date' => 'date',
    ];

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }

    /**
     * Find an existing patient by phone or email.
     */
    public static function findByContact($phone, $email = null)
    {
        $query = self::where('phone', $phone);
        if ($email) {
            $query->orWhere('email', $email);
        }
        return $query->first();
    }
}
