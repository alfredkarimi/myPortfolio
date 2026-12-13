<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasSlug;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'icon',
        'features',
        'starting_price',
        'cta_label',
        'cta_url',
        'sort_order',
        'is_active',
    ];

    protected $slugSource = 'title';

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }

    public function featureList(): array
    {
        return collect(preg_split('/\r\n|\r|\n/', (string) $this->features))
            ->map(fn ($feature) => trim($feature))
            ->filter()
            ->values()
            ->all();
    }
}
