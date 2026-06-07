<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Equipment extends Model
{
    protected $fillable = [
        'name', 'type', 'model', 'serial_number', 'project_id',
        'status', 'quantity', 'purchase_cost', 'purchase_date', 'notes',
        'image_path',
    ];

    protected $casts = [
        'purchase_date' => 'datetime',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }
}
