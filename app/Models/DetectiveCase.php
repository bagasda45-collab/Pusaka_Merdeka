<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetectiveCase extends Model
{
    protected $fillable = [
        'level_number', 'slug', 'title', 'pancasila_value', 'difficulty',
        'opening_story', 'problem_description', 'location_name', 'location_theme',
        'xp_reward', 'coin_reward', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'level_number' => 'integer',
            'xp_reward' => 'integer',
            'coin_reward' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
