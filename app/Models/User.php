<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail; // ✅ ADD THIS
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable([
    'name',
    'email',
    'login_id',
    'password',
    'role',
    'specialization',
    'available_morning',
    'available_afternoon',
    'available_evening',

    // ✅ ADD THESE (for phone verification)
    'phone',
    'otp',
    'otp_expires_at',
    'phone_verified',
])]
#[Hidden([
    'password',
    'remember_token',
    'otp' // ✅ hide OTP
])]
class User extends Authenticatable implements MustVerifyEmail // ✅ ADD THIS
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',

            // ✅ ADD THESE
            'otp_expires_at' => 'datetime',
            'phone_verified' => 'boolean',
        ];
    }
}