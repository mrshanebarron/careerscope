<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Assessment extends Model
{
    protected $guarded = [];

    protected $casts = [
        'answers' => 'array',
        'suggestions' => 'array',
        'breakdown' => 'array',
        'action_plan' => 'array',
        'gap_analysis' => 'array',
        'is_premium' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getRiskColorAttribute(): string
    {
        return match ($this->risk_status) {
            'safe' => 'green',
            'needs_improvement' => 'yellow',
            'high_risk' => 'red',
            default => 'gray',
        };
    }

    public function getRiskLabelAttribute(): string
    {
        return match ($this->risk_status) {
            'safe' => 'Strong Position',
            'needs_improvement' => 'Needs Improvement',
            'high_risk' => 'High Risk',
            default => 'Unknown',
        };
    }
}
