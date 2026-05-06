<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('patients', function (Blueprint $table) {
            if (!Schema::hasColumn('patients', 'gender')) {
                $table->string('gender')->nullable()->after('age');
            }
            if (!Schema::hasColumn('patients', 'branch_id')) {
                $table->foreignId('branch_id')->nullable()->after('gender')->constrained('branches')->nullOnDelete();
            }
            if (!Schema::hasColumn('patients', 'appointment_date')) {
                $table->date('appointment_date')->nullable()->after('branch_id');
            }
            if (!Schema::hasColumn('patients', 'appointment_time')) {
                $table->time('appointment_time')->nullable()->after('appointment_date');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('patients', function (Blueprint $table) {
            $table->dropForeign(['branch_id']);
            $table->dropColumn(['gender', 'branch_id', 'appointment_date', 'appointment_time']);
        });
    }
};
