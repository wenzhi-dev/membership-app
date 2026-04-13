@extends('layouts.app')

@section('title', 'Reward Report')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Reward Report</h2>
    <a href="{{ route('rewards.export', request()->query()) }}" class="btn btn-outline-secondary btn-sm">
        Export CSV
    </a>
</div>

{{-- Filters --}}
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('rewards.index') }}" class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Member</label>
                <select name="member_id" class="form-select">
                    <option value="">All Members</option>
                    @foreach ($members as $member)
                        <option value="{{ $member->id }}" {{ ($filters['member_id'] ?? '') == $member->id ? 'selected' : '' }}>
                            {{ $member->full_name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Promotion</label>
                <select name="promotion_id" class="form-select">
                    <option value="">All Promotions</option>
                    @foreach ($promotions as $promotion)
                        <option value="{{ $promotion->id }}" {{ ($filters['promotion_id'] ?? '') == $promotion->id ? 'selected' : '' }}>
                            {{ $promotion->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Date From</label>
                <input type="date" name="date_from" class="form-control" value="{{ $filters['date_from'] ?? '' }}">
            </div>
            <div class="col-md-2">
                <label class="form-label">Date To</label>
                <input type="date" name="date_to" class="form-control" value="{{ $filters['date_to'] ?? '' }}">
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">Filter</button>
            </div>
        </form>
    </div>
</div>

{{-- Rewards Table --}}
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped mb-0" id="rewardsTable">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Member</th>
                        <th>Email</th>
                        <th>Promotion</th>
                        <th>Tier</th>
                        <th>Referral Count</th>
                        <th>Reward (USD)</th>
                        <th>Awarded At</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rewards as $reward)
                        <tr>
                            <td>{{ $reward->id }}</td>
                            <td>
                                @if ($reward->member)
                                    <a href="{{ route('members.show', $reward->member) }}">{{ $reward->member->full_name }}</a>
                                @else
                                    N/A
                                @endif
                            </td>
                            <td>{{ $reward->member?->email ?? 'N/A' }}</td>
                            <td>{{ $reward->promotion?->name ?? 'N/A' }}</td>
                            <td><span class="badge bg-primary">{{ $reward->tier }}</span></td>
                            <td>{{ $reward->referral_count }}</td>
                            <td>${{ number_format($reward->reward_amount, 2) }}</td>
                            <td>{{ $reward->awarded_at->format('d M Y, H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">No rewards found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="d-flex justify-content-center mt-3">
    {{ $rewards->withQueryString()->links() }}
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        new DataTable('#rewardsTable', {
            paging: false,
            searching: false,
            info: false,
            order: []
        });
    });
</script>
@endpush
