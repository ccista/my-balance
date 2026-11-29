<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Event extends Model
{
    protected $fillable = [
        'action_id',
        'occurred_at',
        'rating',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'occurred_at' => 'datetime',
            'rating' => 'integer',
        ];
    }

    public function action(): BelongsTo
    {
        return $this->belongsTo(Action::class);
    }
}
