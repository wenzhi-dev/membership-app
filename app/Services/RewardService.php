<?php

namespace App\Services;

use App\Models\Member;
use App\Models\Promotion;
use App\Models\RewardAchiever;

class RewardService
{
    protected array $tiers = [
        ['name' => 'Tier 1', 'threshold' => 10, 'amount' => 100.00],
        ['name' => 'Tier 2', 'threshold' => 50, 'amount' => 500.00],
        ['name' => 'Tier 3', 'threshold' => 100, 'amount' => 1000.00],
    ];

    protected float $tier4Amount = 150.00;
    protected int $tier4Interval = 10;
    protected int $tier4StartAfter = 100;

    /**
     * Process rewards for all members during an active promotion.
     */
    public function processRewardsForPromotion(Promotion $promotion): int
    {
        $awardsGiven = 0;

        // Get all members who have referrals during the promotion period
        $members = Member::withCount(['referrals' => function ($query) use ($promotion) {
            $query->whereBetween('created_at', [
                $promotion->start_date->startOfDay(),
                $promotion->end_date->endOfDay(),
            ]);
        }])->having('referrals_count', '>', 0)->get();

        foreach ($members as $member) {
            $referralCount = $member->referrals_count;
            $awardsGiven += $this->processRewardsForMember($member, $promotion, $referralCount);
        }

        return $awardsGiven;
    }

    /**
     * Process rewards for a single member based on their referral count.
     */
    protected function processRewardsForMember(Member $member, Promotion $promotion, int $referralCount): int
    {
        $awardsGiven = 0;

        // Check milestone tiers (1-3)
        foreach ($this->tiers as $tier) {
            if ($referralCount >= $tier['threshold']) {
                $exists = RewardAchiever::where('member_id', $member->id)
                    ->where('promotion_id', $promotion->id)
                    ->where('tier', $tier['name'])
                    ->exists();

                if (!$exists) {
                    RewardAchiever::create([
                        'member_id' => $member->id,
                        'promotion_id' => $promotion->id,
                        'tier' => $tier['name'],
                        'referral_count' => $referralCount,
                        'reward_amount' => $tier['amount'],
                        'awarded_at' => now(),
                    ]);
                    $awardsGiven++;
                }
            }
        }

        // Check Tier 4 (incremental: every 10 beyond 100)
        if ($referralCount > $this->tier4StartAfter) {
            $extraReferrals = $referralCount - $this->tier4StartAfter;
            $tier4Count = intdiv($extraReferrals, $this->tier4Interval);

            // Count existing Tier 4 awards for this member+promotion
            $existingTier4Count = RewardAchiever::where('member_id', $member->id)
                ->where('promotion_id', $promotion->id)
                ->where('tier', 'like', 'Tier 4%')
                ->count();

            // Award any new Tier 4 milestones
            for ($i = $existingTier4Count; $i < $tier4Count; $i++) {
                $milestoneCount = $this->tier4StartAfter + (($i + 1) * $this->tier4Interval);

                RewardAchiever::create([
                    'member_id' => $member->id,
                    'promotion_id' => $promotion->id,
                    'tier' => 'Tier 4 (' . $milestoneCount . ')',
                    'referral_count' => $referralCount,
                    'reward_amount' => $this->tier4Amount,
                    'awarded_at' => now(),
                ]);
                $awardsGiven++;
            }
        }

        return $awardsGiven;
    }
}
