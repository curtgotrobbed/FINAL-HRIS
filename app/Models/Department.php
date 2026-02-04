<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Department extends Model
{
    protected $fillable = [
        'department_name',
    ];

    public function positions(): HasMany
    {
        return $this->hasMany(Position::class, 'department_id');
    }

    public function supervisors(): HasMany
    {
        return $this->hasMany(Supervisor::class, 'department_id');
    }

    public function employeeProfiles(): HasMany
    {
        return $this->hasMany(EmployeeProfile::class, 'department_id');
    }

    public function employmentDetails(): HasMany
    {
        return $this->hasMany(EmploymentDetail::class, 'department_id');
    }
}
