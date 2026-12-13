<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Skill extends Model
{
    protected $fillable = [
        'name',
        'category',
        'icon',
        'proficiency',
        'years_experience',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'proficiency' => 'integer',
            'years_experience' => 'integer',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }

    public static function categories(): array
    {
        return static::query()->active()->pluck('category')->unique()->values()->all();
    }
}
