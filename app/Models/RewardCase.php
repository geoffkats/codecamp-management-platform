<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RewardCase extends Model
{
    protected $fillable = [
        'user_id',
        'source',
        'status',
        'reward_type',
        'xp_amount',
        'multiplier',
        'message',
        'opened_at',
    ];

    protected function casts(): array
    {
        return [
            'xp_amount' => 'integer',
            'multiplier' => 'decimal:2',
            'opened_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isOpen(): bool
    {
        return $this->status === 'opened';
    }
}
