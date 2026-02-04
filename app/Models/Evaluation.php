<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class Evaluation extends Model
{
    protected $table = 'evaluations';

    protected $fillable = [
        'employee_profile_id',
        'evaluator_id',
        'evaluation_date',
        'job_knowledge',
        'quality_of_work',
        'quantity_of_work',
        'reliability',
        'initiative_and_creativity',
        'judgment',
        'cooperation',
        'attendance',
        'planning_and_organizing',
        'directing_and_controlling',
        'decision_making',
        'comments',
    ];

    protected $casts = [
        'evaluation_date' => 'date',
    ];

    public function employeeProfile(): BelongsTo
    {
        return $this->belongsTo(EmployeeProfile::class);
    }

    public function evaluator(): BelongsTo
    {
        return $this->belongsTo(Supervisor::class, 'evaluator_id');
    }

    public function notification(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(Notification::class, 'evaluation_id');
    }
}
