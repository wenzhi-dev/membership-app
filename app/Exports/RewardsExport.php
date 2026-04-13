<?php

namespace App\Exports;

use App\Models\RewardAchiever;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class RewardsExport implements FromQuery, WithHeadings, WithMapping
{
    use Exportable;

    protected array $filters;

    public function __construct(array $filters = [])
    {
        $this->filters = $filters;
    }

    public function query()
    {
        $query = RewardAchiever::query()->with(['member', 'promotion']);

        if (!empty($this->filters['member_id'])) {
            $query->where('member_id', $this->filters['member_id']);
        }

        if (!empty($this->filters['promotion_id'])) {
            $query->where('promotion_id', $this->filters['promotion_id']);
        }

        if (!empty($this->filters['date_from'])) {
            $query->where('awarded_at', '>=', $this->filters['date_from']);
        }

        if (!empty($this->filters['date_to'])) {
            $query->where('awarded_at', '<=', $this->filters['date_to'] . ' 23:59:59');
        }

        return $query->orderBy('awarded_at', 'desc');
    }

    public function headings(): array
    {
        return [
            'ID',
            'Member Name',
            'Member Email',
            'Promotion',
            'Tier',
            'Referral Count',
            'Reward Amount (USD)',
            'Awarded At',
        ];
    }

    public function map($reward): array
    {
        return [
            $reward->id,
            $reward->member?->full_name ?? 'N/A',
            $reward->member?->email ?? 'N/A',
            $reward->promotion?->name ?? 'N/A',
            $reward->tier,
            $reward->referral_count,
            number_format($reward->reward_amount, 2),
            $reward->awarded_at->format('Y-m-d H:i'),
        ];
    }
}
