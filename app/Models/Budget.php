<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Budget extends Model
{
    protected $fillable = [
        'project_id',
        'category',
        'budgeted_amount',
        'spent_amount',
        'description',
    ];

    protected $casts = [
        'budgeted_amount' => 'decimal:2',
        'spent_amount' => 'decimal:2',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function expenses(): HasMany
    {
        return $this->hasMany(Expense::class, 'category', 'category');
    }

    public function getRemainingAttribute(): float
    {
        return $this->budgeted_amount - $this->spent_amount;
    }

    public function getUtilizationPercentageAttribute(): float
    {
        if ($this->budgeted_amount == 0) return 0;
        return round(($this->spent_amount / $this->budgeted_amount) * 100, 2);
    }
}
