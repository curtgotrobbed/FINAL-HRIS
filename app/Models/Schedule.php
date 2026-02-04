<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Schedule extends Model
{
    protected $table = 'schedules';

    protected $fillable = [
        'employee_profile_id',
        'assigned_by',
        'shift_start_time',
        'shift_end_time',
        'work_date',
    ];

    protected $casts = [
        'work_date' => 'date',
    ];

    public function employeeProfile(): BelongsTo
    {
        return $this->belongsTo(EmployeeProfile::class);
    }

    public function assignedBy(): BelongsTo
    {
        return $this->belongsTo(Supervisor::class, 'assigned_by');
    }
}
