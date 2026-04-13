<?php

namespace Database\Seeders;

use App\Models\Member;
use App\Models\Promotion;
use App\Models\RewardAchiever;
use Illuminate\Database\Seeder;

class RewardAchieverSeeder extends Seeder
{
    public function run(): void
    {
        $promotion = Promotion::where('name', 'New Year 2026 Kickoff')->first();
        $alice = Member::where('email', 'alice@example.com')->first();
        $bob = Member::where('email', 'bob@example.com')->first();

        if ($promotion && $alice) {
            RewardAchiever::create([
                'member_id' => $alice->id,
                'promotion_id' => $promotion->id,
                'tier' => 'Tier 1',
                'referral_count' => 11,
                'reward_amount' => 100.00,
                'awarded_at' => '2026-02-15 08:00:00',
            ]);
        }

        if ($promotion && $bob) {
            RewardAchiever::create([
                'member_id' => $bob->id,
                'promotion_id' => $promotion->id,
                'tier' => 'Tier 1',
                'referral_count' => 10,
                'reward_amount' => 100.00,
                'awarded_at' => '2026-03-01 08:00:00',
            ]);
        }
    }
}
