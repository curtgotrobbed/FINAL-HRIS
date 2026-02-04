<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;


class PersonalDetail extends Model
{
    protected $fillable = [
        'employee_profile_id',
        'name',
        'age',
        'address',
        'marital_status',
        'educational_attainment',
        'contact_number',
        'government_numbers',
    ];

    public function employeeProfile(): BelongsTo
    {
        return $this->belongsTo(EmployeeProfile::class);
    }
}
