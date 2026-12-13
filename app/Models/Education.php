<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Education extends Model
{
    protected $table = 'educations';

    protected $fillable = [
        'institution',
        'degree',
        'field',
        'start_date',
        'end_date',
        'description',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'sort_order' => 'integer',
        ];
    }

    public function period(): string
    {
        $start = $this->start_date?->format('Y') ?? '';
        $end = $this->end_date?->format('Y') ?? 'Present';

        return trim($start.' — '.$end, ' —');
    }
}
