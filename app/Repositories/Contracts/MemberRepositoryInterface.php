<?php

namespace App\Repositories\Contracts;

use App\Models\Member;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface MemberRepositoryInterface
{
    public function paginate(array $filters = [], int $perPage = 15): LengthAwarePaginator;

    public function find(int $id): ?Member;

    public function findWithRelations(int $id): ?Member;

    public function create(array $data): Member;

    public function update(Member $member, array $data): Member;

    public function delete(Member $member): bool;

    public function findByReferralCode(string $code): ?Member;

    public function getAllForExport(array $filters = []);
}
