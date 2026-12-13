<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

trait HasSlug
{
    public static function bootHasSlug(): void
    {
        static::saving(function ($model) {
            if (blank($model->slug)) {
                $source = $model->slugSource ?? 'title';
                $model->slug = $model->generateUniqueSlug($model->{$source});
            }
        });
    }

    protected function generateUniqueSlug(string $value): string
    {
        $base = Str::slug($value) ?: Str::random(6);
        $slug = $base;
        $count = 2;

        while (static::query()
            ->where('slug', $slug)
            ->when($this->exists, fn ($query) => $query->whereKeyNot($this->getKey()))
            ->exists()) {
            $slug = $base.'-'.$count++;
        }

        return $slug;
    }
}
