<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DailyLog extends Model
{
    protected $fillable = [
        'project_id', 'log_date', 'created_by', 'weather_conditions',
        'workers_on_site', 'work_description', 'equipment_used',
        'materials_received', 'issues_notes', 'plans_for_tomorrow',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
