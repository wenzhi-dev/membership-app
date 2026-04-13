<?php

namespace App\Console\Commands;

use App\Models\Promotion;
use App\Services\RewardService;
use Illuminate\Console\Command;

class ProcessDailyRewards extends Command
{
    protected $signature = 'rewards:process-daily';

    protected $description = 'Process daily rewards for all active promotions based on referral milestones';

    public function handle(RewardService $rewardService): int
    {
        $this->info('Starting daily reward processing...');

        $activePromotions = Promotion::where('is_active', true)
            ->where('start_date', '<=', now())
            ->where('end_date', '>=', now())
            ->get();

        if ($activePromotions->isEmpty()) {
            $this->info('No active promotions found.');
            return Command::SUCCESS;
        }

        $totalAwards = 0;

        foreach ($activePromotions as $promotion) {
            $this->info("Processing promotion: {$promotion->name}");
            $awards = $rewardService->processRewardsForPromotion($promotion);
            $totalAwards += $awards;
            $this->info("  → {$awards} new rewards awarded.");
        }

        $this->info("Daily reward processing complete. Total new awards: {$totalAwards}");

        return Command::SUCCESS;
    }
}
