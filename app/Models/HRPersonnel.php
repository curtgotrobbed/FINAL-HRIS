<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HRPersonnel extends Model
{
    protected $table = 'hr_personnel';

    protected $fillable = [
        'user_id',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function verifiedIncidentReports(): HasMany
    {
        return $this->hasMany(IncidentReport::class, 'verified_by');
    }

    public function createdSupervisors(): HasMany
    {
        return $this->hasMany(Supervisor::class, 'created_by');
    }

    public function handledOnboardings(): HasMany
    {
        return $this->hasMany(Onboarding::class, 'handled_by_hr');
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class, 'hr_personnel_id');
    }
}
