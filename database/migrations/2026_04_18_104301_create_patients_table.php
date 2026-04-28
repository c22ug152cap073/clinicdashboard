<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('patients', function (Blueprint $table) {
            $table->id();

            // Basic Info
            $table->string('name');
            $table->string('phone')->unique();
            $table->string('email')->nullable();
            $table->integer('age')->nullable();

            // Medical Info
            $table->text('health_problem')->nullable();
            $table->text('diagnosis')->nullable();
            $table->text('prescription')->nullable();
            $table->json('medicines')->nullable();

            // Appointment / Status
            $table->boolean('is_completed')->default(false);
            $table->string('booking_status')->default('submitted');
            $table->boolean('notified_patient_on_cancel')->default(false);
            $table->unsignedBigInteger('doctor_id')->nullable();
            $table->enum('status', ['pending', 'booked', 'cancelled'])->default('pending');

            // 🔐 OTP Verification Fields (NEW)
            $table->string('otp')->nullable();
            $table->boolean('is_verified')->default(false);
            $table->timestamp('otp_expires_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patients');
    }
};