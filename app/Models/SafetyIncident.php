<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SafetyIncident extends Model
{
    protected $fillable = [
        'project_id', 'title', 'description', 'incident_date',
        'severity', 'type', 'location', 'reported_by',
        'action_taken', 'status',
    ];

    protected $casts = [
        'incident_date' => 'datetime',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }
}
