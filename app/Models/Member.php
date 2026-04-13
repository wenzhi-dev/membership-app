<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Enums\DocumentType;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Member extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'full_name',
        'email',
        'phone',
        'date_of_birth',
        'gender',
        'referral_code',
        'referred_by',
        'status',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
    ];

    protected static function booted(): void
    {
        static::creating(function (Member $member) {
            if (empty($member->referral_code)) {
                $member->referral_code = self::generateUniqueReferralCode();
            }
        });
    }

    public static function generateUniqueReferralCode(): string
    {
        do {
            $code = 'MEM-' . strtoupper(Str::random(6));
        } while (self::where('referral_code', $code)->exists());

        return $code;
    }

    // --- Relationships ---

    public function addresses(): HasMany
    {
        return $this->hasMany(Address::class);
    }

    public function documents(): MorphMany
    {
        return $this->morphMany(Document::class, 'documentable');
    }

    public function profileImage(): MorphMany
    {
        return $this->morphMany(Document::class, 'documentable')
            ->where('type', DocumentType::PROFILE_IMAGE);
    }

    public function referrer(): BelongsTo
    {
        return $this->belongsTo(Member::class, 'referred_by');
    }

    public function referrals(): HasMany
    {
        return $this->hasMany(Member::class, 'referred_by');
    }

    public function rewardAchievers(): HasMany
    {
        return $this->hasMany(RewardAchiever::class);
    }

    // --- Helpers ---

    public function getProfileImageUrl(): ?string
    {
        $doc = $this->documents()->where('type', DocumentType::PROFILE_IMAGE)->latest()->first();
        return $doc ? asset('storage/' . $doc->file_path) : null;
    }

    public function getStatusBadgeClass(): string
    {
        return match ($this->status) {
            'pending' => 'bg-warning text-dark',
            'approved' => 'bg-success',
            'rejected' => 'bg-danger',
            'terminated' => 'bg-secondary',
            default => 'bg-light text-dark',
        };
    }

    public function getDirectReferralCount(): int
    {
        return $this->referrals()->count();
    }
}
