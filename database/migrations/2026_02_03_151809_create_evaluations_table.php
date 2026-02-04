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
        Schema::create('evaluations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_profile_id')->constrained('employee_profiles')->restrictOnDelete();

            $table->foreignId('supervisor_id')->constrained('supervisors')->restrictOnDelete(); // Evaluator_ID (FK)

            $table->date('evaluation_date');

            $table->tinyInteger('job_knowledge');
            $table->tinyInteger('quality_of_work');
            $table->tinyInteger('quantity_of_work');
            $table->tinyInteger('reliability');
            $table->tinyInteger('initiative_and_creativity');
            $table->tinyInteger('judgment');
            $table->tinyInteger('cooperation');
            $table->tinyInteger('attendance');
            $table->tinyInteger('planning_and_organizing');
            $table->tinyInteger('directing_and_controlling');
            $table->tinyInteger('decision_making');

            $table->text('comments')->nullable();
            $table->timestamp('created_at')->useCurrent(); // CreatedAt (TIMESTAMP)
            $table->timestamp('updated_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('evaluations');
    }
};
