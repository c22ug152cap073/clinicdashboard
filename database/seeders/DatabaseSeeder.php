<?php

namespace Database\Seeders;

use App\Models\Patient;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::query()->updateOrCreate(
            ['login_id' => 'admin'],
            [
                'name' => 'Clinic Administrator',
                'email' => null,
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        User::query()->updateOrCreate(
            ['login_id' => 'doctor'],
            [
                'name' => 'Dr. James Wilson',
                'email' => null,
                'password' => Hash::make('password'),
                'role' => 'doctor',
                'specialization' => 'General Practitioner',
                'is_available' => true,
            ]
        );

        User::query()->updateOrCreate(
            ['login_id' => 'cardio_doc'],
            [
                'name' => 'Dr. Sarah Heart',
                'email' => null,
                'password' => Hash::make('password'),
                'role' => 'doctor',
                'specialization' => 'Cardiologist',
                'is_available' => true,
            ]
        );

        User::query()->updateOrCreate(
            ['login_id' => 'neuro_doc'],
            [
                'name' => 'Dr. Alan Brain',
                'email' => null,
                'password' => Hash::make('password'),
                'role' => 'doctor',
                'specialization' => 'Neurologist',
                'is_available' => true,
            ]
        );

        User::query()->updateOrCreate(
            ['login_id' => 'ortho_doc'],
            [
                'name' => 'Dr. Emma Bone',
                'email' => null,
                'password' => Hash::make('password'),
                'role' => 'doctor',
                'specialization' => 'Orthopedic',
                'is_available' => true,
            ]
        );

        User::query()->updateOrCreate(
            ['login_id' => 'reception'],
            [
                'name' => 'Sample Receptionist',
                'email' => null,
                'password' => Hash::make('password'),
                'role' => 'receptionist',
                'is_available' => true,
            ]
        );

        Patient::query()->updateOrCreate(
            ['name' => 'John Doe', 'phone' => '555-0123'],
            [
                'email' => 'john@example.com',
                'age' => 34,
                'health_problem' => 'Headache and mild fever for two days',
                'booking_status' => Patient::STATUS_SUBMITTED,
                'notified_patient_on_cancel' => false,
            ]
        );

        Patient::query()->updateOrCreate(
            ['name' => 'Maria Santos', 'phone' => '555-0456'],
            [
                'email' => 'maria@example.com',
                'age' => 27,
                'health_problem' => 'Persistent cough and sore throat',
                'booking_status' => Patient::STATUS_SUBMITTED,
                'notified_patient_on_cancel' => false,
            ]
        );

        Patient::query()->updateOrCreate(
            ['name' => 'David Chen', 'phone' => '555-0789'],
            [
                'email' => 'david@example.com',
                'age' => 42,
                'health_problem' => 'Knee pain after recent injury',
                'booking_status' => Patient::STATUS_SUBMITTED,
                'notified_patient_on_cancel' => false,
            ]
        );
    }
}
