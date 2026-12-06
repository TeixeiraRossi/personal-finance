<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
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
            'expected_on' => 'date',
            'settled_on' => 'date',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
