<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChallengeTemplate extends Model
{
    protected $fillable = [
        'title',
        'description',
        'period_type',
        'action_type',
        'target_count',
        'xp_reward',
        'coin_reward',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'target_count' => 'integer',
            'xp_reward' => 'integer',
            'coin_reward' => 'integer',
            'is_active' => 'boolean',
        ];
    }
}
