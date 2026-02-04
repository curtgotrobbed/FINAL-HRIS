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
        Schema::create('schedules', function (Blueprint $table) {
            $table->id();

            $table->foreignId('employee_profile_id')->constrained('employee_profiles')->restrictOnDelete();

            $table->foreignId('assigned_by')
                ->constrained('supervisors')
                ->restrictOnDelete();

            $table->time('shift_start_time');
            $table->time('shift_end_time');
            $table->date('work_date');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('schedules');
    }
};
