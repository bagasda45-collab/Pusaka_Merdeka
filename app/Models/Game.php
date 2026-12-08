<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Game extends Model
{
    protected $fillable = [
        'slug',
        'name',
        'category',
        'description',
        'difficulty',
        'xp_reward',
        'coin_reward',
        'is_active',
        'config',
    ];

    protected function casts(): array
    {
        return [
            'xp_reward' => 'integer',
            'coin_reward' => 'integer',
            'is_active' => 'boolean',
            'config' => 'array',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function sessions(): HasMany
    {
        return $this->hasMany(GameSession::class)->latest('played_at');
    }
}
