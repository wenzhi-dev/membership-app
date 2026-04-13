<?php

namespace App\Repositories;

use App\Models\Member;
use App\Repositories\Contracts\MemberRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class MemberRepository implements MemberRepositoryInterface
{
    public function paginate(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = Member::with(['referrer', 'addresses.addressType']);

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('referral_code', 'like', "%{$search}%");
            });
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['referral_code'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('referral_code', $filters['referral_code'])
                  ->orWhereHas('referrer', function ($rq) use ($filters) {
                      $rq->where('referral_code', $filters['referral_code']);
                  });
            });
        }

        return $query->orderBy('created_at', 'desc')->paginate($perPage);
    }

    public function find(int $id): ?Member
    {
        return Member::find($id);
    }

    public function findWithRelations(int $id): ?Member
    {
        return Member::with([
            'addresses.addressType',
            'addresses.documents',
            'documents',
            'referrer',
            'referrals',
            'rewardAchievers.promotion',
        ])->find($id);
    }

    public function create(array $data): Member
    {
        return Member::create($data);
    }

    public function update(Member $member, array $data): Member
    {
        $member->update($data);
        return $member->fresh();
    }

    public function delete(Member $member): bool
    {
        return $member->delete();
    }

    public function findByReferralCode(string $code): ?Member
    {
        return Member::where('referral_code', $code)->first();
    }

    public function getAllForExport(array $filters = [])
    {
        $query = Member::with(['referrer', 'addresses.addressType']);

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('referral_code', 'like', "%{$search}%");
            });
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        return $query->orderBy('created_at', 'desc')->get();
    }
}
