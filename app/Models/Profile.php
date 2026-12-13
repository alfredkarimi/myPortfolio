<?php

namespace App\Models;

use App\Models\Concerns\HasImageUrl;
use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    use HasImageUrl;

    protected $fillable = [
        'name',
        'title',
        'tagline',
        'bio',
        'about',
        'email',
        'phone',
        'location',
        'availability',
        'years_experience',
        'avatar_path',
        'resume_path',
    ];

    protected function casts(): array
    {
        return [
            'years_experience' => 'integer',
        ];
    }

    protected static ?self $current = null;

    public static function current(): self
    {
        return static::$current ??= static::query()->first() ?? new static;
    }

    public static function flush(): void
    {
        static::$current = null;
    }

    public function avatar(): string
    {
        return $this->imageUrl('avatar_path') ?? asset('images/profile.png');
    }

    public function resume(): ?string
    {
        return $this->imageUrl('resume_path');
    }
}
