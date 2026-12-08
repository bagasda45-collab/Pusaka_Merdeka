<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'area_id',
    'npc_id',
    'slug',
    'title',
    'quest_type',
    'objective_text',
    'description',
    'sort_order',
    'xp_reward',
    'coin_reward',
    'score_reward',
    'reward_item_slug',
    'is_active',
])]
class QuestMission extends Model
{
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }
}
