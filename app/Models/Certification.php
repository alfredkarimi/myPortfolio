<?php

namespace App\Models;

use App\Models\Concerns\HasImageUrl;
use Illuminate\Database\Eloquent\Model;

class Certification extends Model
{
    use HasImageUrl;

    protected $fillable = [
        'name',
        'issuer',
        'issued_at',
        'expires_at',
        'credential_id',
        'credential_url',
        'image',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'issued_at' => 'date',
            'expires_at' => 'date',
            'sort_order' => 'integer',
        ];
    }
}
