<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Tag extends Model
{
    use HasSlug;

    protected $fillable = ['name', 'slug'];

    protected $slugSource = 'name';

    public function posts(): BelongsToMany
    {
        return $this->belongsToMany(Post::class);
    }
}
