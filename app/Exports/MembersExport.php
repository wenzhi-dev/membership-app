<?php

namespace App\Exports;

use App\Models\Member;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class MembersExport implements FromQuery, WithHeadings, WithMapping
{
    use Exportable;

    protected array $filters;

    public function __construct(array $filters = [])
    {
        $this->filters = $filters;
    }

    public function query()
    {
        $query = Member::query()->with(['referrer']);

        if (!empty($this->filters['search'])) {
            $search = $this->filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('referral_code', 'like', "%{$search}%");
            });
        }

        if (!empty($this->filters['status'])) {
            $query->where('status', $this->filters['status']);
        }

        return $query->orderBy('created_at', 'desc');
    }

    public function headings(): array
    {
        return [
            'ID',
            'Full Name',
            'Email',
            'Phone',
            'Date of Birth',
            'Gender',
            'Referral Code',
            'Referred By',
            'Status',
            'Registered At',
        ];
    }

    public function map($member): array
    {
        return [
            $member->id,
            $member->full_name,
            $member->email,
            $member->phone,
            $member->date_of_birth->format('Y-m-d'),
            ucfirst($member->gender),
            $member->referral_code,
            $member->referrer?->full_name ?? 'N/A',
            ucfirst($member->status),
            $member->created_at->format('Y-m-d H:i'),
        ];
    }
}
