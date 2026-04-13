<?php

namespace Database\Seeders;

use App\Models\Promotion;
use Illuminate\Database\Seeder;

class PromotionSeeder extends Seeder
{
    public function run(): void
    {
        Promotion::create([
            'name' => 'Q2 2026 Referral Drive',
            'description' => 'Earn rewards for referring new members during Q2 2026.',
            'start_date' => '2026-04-01',
            'end_date' => '2026-06-30',
            'is_active' => true,
        ]);

        Promotion::create([
            'name' => 'New Year 2026 Kickoff',
            'description' => 'Special referral rewards for the start of 2026.',
            'start_date' => '2026-01-01',
            'end_date' => '2026-03-31',
            'is_active' => false,
        ]);
    }
}
