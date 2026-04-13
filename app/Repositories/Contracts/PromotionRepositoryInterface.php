<?php

namespace App\Repositories\Contracts;

use App\Models\Promotion;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface PromotionRepositoryInterface
{
    public function all(): Collection;

    public function paginate(int $perPage = 15): LengthAwarePaginator;

    public function find(int $id): ?Promotion;

    public function create(array $data): Promotion;

    public function update(Promotion $promotion, array $data): Promotion;

    public function getActivePromotions(): Collection;
}
