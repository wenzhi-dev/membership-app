<?php

namespace App\Services;

use App\Models\Member;

class ReferralTreeService
{
    public function buildTree(Member $member): array
    {
        $flat = [];
        $nested = [];

        // BFS queue: each item is [member, level]
        $queue = [];

        // Load direct referrals
        $directReferrals = Member::where('referred_by', $member->id)->get();

        foreach ($directReferrals as $referral) {
            $queue[] = [$referral, 1];
        }

        while (!empty($queue)) {
            [$current, $level] = array_shift($queue);

            $flat[] = [
                'member' => $current,
                'level' => $level,
            ];

            // Load children of current node
            $children = Member::where('referred_by', $current->id)->get();

            foreach ($children as $child) {
                $queue[] = [$child, $level + 1];
            }
        }

        // Build nested structure
        $nested = $this->buildNestedTree($member->id);

        return [
            'flat' => $flat,
            'nested' => $nested,
            'total_count' => count($flat),
        ];
    }

    /**
     * Build a nested tree structure recursively.
     */
    protected function buildNestedTree(int $parentId, int $level = 1): array
    {
        $children = Member::where('referred_by', $parentId)->get();
        $tree = [];

        foreach ($children as $child) {
            $tree[] = [
                'member' => $child,
                'level' => $level,
                'children' => $this->buildNestedTree($child->id, $level + 1),
            ];
        }

        return $tree;
    }
}
