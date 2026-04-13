<?php

namespace App\Repositories;

use App\Models\RewardAchiever;
use App\Repositories\Contracts\RewardAchieverRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class RewardAchieverRepository implements RewardAchieverRepositoryInterface
{
    public function paginate(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->buildQuery($filters)->paginate($perPage);
    }

    public function getAllForExport(array $filters = [])
    {
        return $this->buildQuery($filters)->get();
    }

    protected function buildQuery(array $filters = [])
    {
        $query = RewardAchiever::with(['member', 'promotion']);

        if (!empty($filters['member_id'])) {
            $query->where('member_id', $filters['member_id']);
        }

        if (!empty($filters['promotion_id'])) {
            $query->where('promotion_id', $filters['promotion_id']);
        }

        if (!empty($filters['date_from'])) {
            $query->where('awarded_at', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $query->where('awarded_at', '<=', $filters['date_to'] . ' 23:59:59');
        }

        return $query->orderBy('awarded_at', 'desc');
    }
}
