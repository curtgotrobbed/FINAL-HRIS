<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Onboarding extends Model
{
    protected $table = 'onboardings';

    protected $fillable = [
        'employee_profile_id',
        'handled_by_hr',
        'handled_by_supervisor',
        'orientation',
        'requirements_checklist',
        'training_checklist',
    ];

    public function employeeProfile(): BelongsTo
    {
        return $this->belongsTo(EmployeeProfile::class);
    }

    public function handledByHR(): BelongsTo
    {
        return $this->belongsTo(HRPersonnel::class, 'handled_by_hr');
    }

    public function handledBySupervisor(): BelongsTo
    {
        return $this->belongsTo(Supervisor::class, 'handled_by_supervisor');
    }
}
