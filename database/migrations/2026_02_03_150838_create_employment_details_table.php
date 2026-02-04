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
        Schema::create('employment_details', function (Blueprint $table) {
            $table->id();

            $table->foreignId('employee_profile_id')
                ->constrained('employee_profiles')
                ->restrictOnDelete();

            $table->foreignId('department_id')
                ->constrained('departments')
                ->restrictOnDelete();

            $table->foreignId('position_id')
                ->constrained('positions')
                ->restrictOnDelete();

            $table->date('date_hired');
            $table->date('date_separated')->nullable();

            // Employment classification
            $table->enum('employment_status', [
                    'full_time',
                    'part_time',
                    'contractual',
                    'probation'])
                ->default('full_time');

            // 🔑 History tracking fields
            $table->date('effective_start');
            $table->date('effective_end')->nullable();
            $table->boolean('is_current')->default(true);

            $table->timestamps();

            // Optional but very useful for queries
            $table->index(['employee_profile_id', 'is_current']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employment_details');
    }
};
