<?php

namespace App\Http\Controllers;

use App\Exports\RewardsExport;
use App\Models\Member;
use App\Models\Promotion;
use App\Repositories\Contracts\RewardAchieverRepositoryInterface;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class RewardController extends Controller
{
    public function __construct(
        protected RewardAchieverRepositoryInterface $rewardRepo,
    ) {}

    public function index(Request $request)
    {
        $filters = $request->only(['member_id', 'promotion_id', 'date_from', 'date_to']);
        $rewards = $this->rewardRepo->paginate($filters, 15);

        $members = Member::orderBy('full_name')->get();
        $promotions = Promotion::orderBy('name')->get();

        return view('rewards.index', compact('rewards', 'members', 'promotions', 'filters'));
    }

    public function export(Request $request)
    {
        $filters = $request->only(['member_id', 'promotion_id', 'date_from', 'date_to']);

        return Excel::download(new RewardsExport($filters), 'rewards_' . date('Y-m-d') . '.csv');
    }
}
