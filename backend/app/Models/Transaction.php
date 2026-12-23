<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    protected $attributes = [
        'settled_amount' => null,
        'settled_on' => null,
    ];

    protected $fillable = [
        'description',
        'type',
        'expected_amount',
        'settled_amount',
        'expected_on',
        'settled_on',
    ];

    protected function casts(): array
    {
        return [
            'settled_amount' => 'decimal:2',
            'expected_amount' => 'decimal:2',
            'expected_on' => 'date:Y-m-d',
            'settled_on' => 'date:Y-m-d',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
