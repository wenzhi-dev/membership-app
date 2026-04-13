<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RewardAchiever extends Model
{
    protected $fillable = [
        'member_id',
        'promotion_id',
        'tier',
        'referral_count',
        'reward_amount',
        'awarded_at',
    ];

    protected $casts = [
        'reward_amount' => 'decimal:2',
        'awarded_at' => 'datetime',
    ];

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function promotion(): BelongsTo
    {
        return $this->belongsTo(Promotion::class);
    }
}
