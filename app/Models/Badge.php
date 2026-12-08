<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Badge extends Model
{
    protected $fillable = ['code', 'name', 'description', 'rule_type', 'rule_threshold', 'is_active'];

    protected function casts(): array
    {
        return [
            'rule_threshold' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function students(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'student_badges')
            ->withPivot('awarded_at')
            ->withTimestamps();
    }
}
