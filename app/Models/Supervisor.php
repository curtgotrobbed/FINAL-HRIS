<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Supervisor extends Model
{
     protected $fillable = [
        'user_id',
        'created_by',
        'department_id',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function createdByHR(): BelongsTo
    {
        return $this->belongsTo(HRPersonnel::class, 'created_by');
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function employeeProfiles(): HasMany
    {
        return $this->hasMany(EmployeeProfile::class);
    }

    public function assignedSchedules(): HasMany
    {
        return $this->hasMany(Schedule::class, 'assigned_by');
    }

    public function evaluationsGiven(): HasMany
    {
        return $this->hasMany(Evaluation::class, 'evaluator_id');
    }

    public function incidentReportsFiled(): HasMany
    {
        return $this->hasMany(IncidentReport::class, 'reported_by');
    }

    public function onboardingsVerified(): HasMany
    {
        return $this->hasMany(Onboarding::class, 'handled_by_supervisor');
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class, 'supervisor_id');
    }
}
