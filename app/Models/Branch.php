<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Branch extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'address',
        'lat',
        'lng',
        'phone',
        'phone_numbers',
        'email',
        'direction_url',
        'color'
    ];

    protected $casts = [
        'phone_numbers' => 'array'
    ];
}
