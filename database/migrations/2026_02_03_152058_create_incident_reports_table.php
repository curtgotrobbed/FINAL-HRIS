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
        Schema::create('incident_reports', function (Blueprint $table) {
            $table->id();

            $table->foreignId('employee_profile_id')
                ->constrained('employee_profiles')
                ->restrictOnDelete();

            $table->foreignId('reported_by')
                ->constrained('supervisors')
                ->restrictOnDelete();
            $table->foreignId('verified_by')
                ->constrained('hr_personnel')
                ->restrictOnDelete();

            $table->text('description');
            $table->string('type_of_offense');
            $table->string('remarks')->nullable();

            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('verified_at')->nullable();
            $table->timestamp('updated_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('incident_reports');
    }
};
