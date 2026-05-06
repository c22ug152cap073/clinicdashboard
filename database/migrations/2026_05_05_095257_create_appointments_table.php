<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();

            // Patient Info
            $table->string('patient_name');
            $table->string('phone');
            $table->string('email')->nullable();
            $table->unsignedTinyInteger('age');
            $table->enum('gender', ['Male', 'Female', 'Other']);

            // Booking Details
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->date('appointment_date');
            $table->time('appointment_time');

            // Additional Info
            $table->text('notes')->nullable();

            // Status: default booked, supports dynamic updates
            $table->enum('status', [
                'booked',
                'waiting',
                'in_consultation',
                'completed',
                'cancelled',
            ])->default('booked');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
