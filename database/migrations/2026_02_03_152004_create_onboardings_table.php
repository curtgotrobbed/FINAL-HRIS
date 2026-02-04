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
        Schema::create('onboardings', function (Blueprint $table) {
            $table->id();

            $table->foreignId('employee_profile_id')->constrained('employee_profiles')->restrictOnDelete();

            $table->foreignId('handled_by_hr')->constrained('hr_personnel')->restrictOnDelete();
            $table->foreignId('handled_by_supervisor')->constrained('supervisors')->restrictOnDelete();

            $table->text('orientation'); // Orientation (STRING)
            $table->string('requirements_checklist'); // RequirementsChecklist (VARCHAR)
            $table->string('training_checklist'); // TrainingChecklist (VARCHAR)

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('onboardings');
    }
};
