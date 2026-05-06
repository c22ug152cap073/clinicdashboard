<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    public const STATUS_BOOKED          = 'booked';
    public const STATUS_WAITING         = 'waiting';
    public const STATUS_IN_CONSULTATION = 'in_consultation';
    public const STATUS_COMPLETED       = 'completed';
    public const STATUS_CANCELLED       = 'cancelled';

    public const STATUSES = [
        self::STATUS_BOOKED,
        self::STATUS_WAITING,
        self::STATUS_IN_CONSULTATION,
        self::STATUS_COMPLETED,
        self::STATUS_CANCELLED,
    ];

    protected $fillable = [
        'patient_id',
        'patient_name',
        'phone',
        'email',
        'age',
        'gender',
        'branch_id',
        'doctor_id',
        'appointment_date',
        'appointment_time',
        'notes',
        'status',
        'patient_uid', // Added for tracking person across records
    ];

    protected $attributes = [
        'status' => self::STATUS_BOOKED,
    ];

    protected $casts = [
        'appointment_date' => 'date',
    ];

    // ── Relationships ──────────────────────────────────────────────────────────

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function doctor()
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }

    // ── Scopes ─────────────────────────────────────────────────────────────────

    public function scopeByStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    public function scopeUpcoming($query)
    {
        return $query->whereDate('appointment_date', '>=', now()->toDateString());
    }

    // ── Helpers ────────────────────────────────────────────────────────────────

    /**
     * Check if there's a conflict for the given branch, date, and time.
     */
    public static function hasConflict($branchId, $date, $time, $excludeId = null): bool
    {
        $query = self::where('branch_id', $branchId)
            ->whereDate('appointment_date', $date)
            ->whereTime('appointment_time', $time)
            ->where('status', '!=', self::STATUS_CANCELLED);

        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        return $query->exists();
    }

    public function updateStatus(string $status): bool
    {
        if (!in_array($status, self::STATUSES)) {
            return false;
        }
        return $this->update(['status' => $status]);
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_BOOKED          => 'primary',
            self::STATUS_WAITING         => 'warning',
            self::STATUS_IN_CONSULTATION => 'info',
            self::STATUS_COMPLETED       => 'success',
            self::STATUS_CANCELLED       => 'danger',
            default                      => 'secondary',
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_BOOKED          => 'Booked',
            self::STATUS_WAITING         => 'Waiting',
            self::STATUS_IN_CONSULTATION => 'In Consultation',
            self::STATUS_COMPLETED       => 'Completed',
            self::STATUS_CANCELLED       => 'Cancelled',
            default                      => ucfirst($this->status),
        };
    }
}
