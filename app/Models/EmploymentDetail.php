<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;

class EmploymentDetail extends Model
{
    protected $fillable = [
        'employee_profile_id',
        'department_id',
        'position_id',
        'date_hired',
        'date_separated',
        'employment_status',

        // History tracking fields
        'effective_start',
        'effective_end',
        'is_current',
    ];

    protected $casts = [
        'date_hired' => 'date',
        'date_separated' => 'date',
        'effective_start' => 'date',
        'effective_end' => 'date',
        'is_current' => 'boolean',
    ];

    // Each employment detail belongs to one employee profile
    public function employeeProfile(): BelongsTo
    {
        return $this->belongsTo(EmployeeProfile::class);
    }

    // Each employment detail belongs to one department
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    // Each employment detail belongs to one position
    public function position(): BelongsTo
    {
        return $this->belongsTo(Position::class);
    }

     // Query scope to get only the current (active) employment record
    public function scopeCurrent(Builder $query): Builder
    {
        return $query->where('is_current', true);
    }

    // Query scope to get past (historical) employment records
    public function scopeHistory(Builder $query): Builder
    {
        return $query->where('is_current', false);
    }
}
