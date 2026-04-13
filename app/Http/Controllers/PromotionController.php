<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePromotionRequest;
use App\Models\Promotion;
use App\Repositories\Contracts\PromotionRepositoryInterface;

class PromotionController extends Controller
{
    public function __construct(
        protected PromotionRepositoryInterface $promotionRepo,
    ) {}

    public function index()
    {
        $promotions = $this->promotionRepo->paginate(15);

        return view('promotions.index', compact('promotions'));
    }

    public function create()
    {
        return view('promotions.create');
    }

    public function store(StorePromotionRequest $request)
    {
        $data = $request->validated();
        $data['is_active'] = $request->has('is_active');

        $this->promotionRepo->create($data);

        return redirect()->route('promotions.index')
            ->with('success', 'Promotion created successfully.');
    }

    public function edit(Promotion $promotion)
    {
        return view('promotions.edit', compact('promotion'));
    }

    public function update(StorePromotionRequest $request, Promotion $promotion)
    {
        $data = $request->validated();
        $data['is_active'] = $request->has('is_active');

        $this->promotionRepo->update($promotion, $data);

        return redirect()->route('promotions.index')
            ->with('success', 'Promotion updated successfully.');
    }
}
