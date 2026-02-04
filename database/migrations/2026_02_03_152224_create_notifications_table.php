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
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();

            $table->foreignId('hr_personnel_id')
                ->nullable()
                ->constrained('hr_personnel')
                ->nullOnDelete();

            $table->foreignId('supervisor_id')
                ->nullable()
                ->constrained('supervisors')
                ->nullOnDelete();

            $table->foreignId('evaluation_id')
                ->nullable()
                ->constrained('evaluations')
                ->nullOnDelete();

            $table->foreignId('onboarding_id')
                ->nullable()
                ->constrained('onboardings')
                ->nullOnDelete();

            $table->foreignId('incident_report_id')
                ->nullable()
                ->constrained('incident_reports')
                ->nullOnDelete();

            $table->string('message');
            $table->timestamp('created_at')->useCurrent();
            $table->tinyInteger('is_read')->default(0);
            $table->timestamp('updated_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
