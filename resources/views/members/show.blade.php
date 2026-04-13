@extends('layouts.app')

@section('title', $member->full_name . ' - Member Details')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Member Details</h2>
    <div>
        <a href="{{ route('members.edit', $member) }}" class="btn btn-outline-warning btn-sm">Edit</a>
        <a href="{{ route('members.index') }}" class="btn btn-outline-secondary btn-sm">← Back to List</a>
    </div>
</div>

<div class="row">
    {{-- Personal Info --}}
    <div class="col-md-6 mb-4">
        <div class="card h-100">
            <div class="card-header"><strong>Personal Information</strong></div>
            <div class="card-body">
                <div class="d-flex align-items-start mb-3">
                    @php
                        $profileUrl = $member->getProfileImageUrl();
                    @endphp
                    @if ($profileUrl)
                        <img src="{{ $profileUrl }}" alt="Profile" class="rounded-circle me-3" style="width:80px;height:80px;object-fit:cover;">
                    @else
                        <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center me-3" style="width:80px;height:80px;">
                            <span class="text-white fs-3">{{ strtoupper(substr($member->full_name, 0, 1)) }}</span>
                        </div>
                    @endif
                    <div>
                        <h5 class="mb-1">{{ $member->full_name }}</h5>
                        <span class="badge {{ $member->getStatusBadgeClass() }}">{{ ucfirst($member->status) }}</span>
                    </div>
                </div>

                <table class="table table-sm table-borderless">
                    <tr><th width="140">Email</th><td>{{ $member->email }}</td></tr>
                    <tr><th>Phone</th><td>{{ $member->phone }}</td></tr>
                    <tr><th>Date of Birth</th><td>{{ $member->date_of_birth->format('d M Y') }}</td></tr>
                    <tr><th>Gender</th><td>{{ ucfirst($member->gender) }}</td></tr>
                    <tr><th>Referral Code</th><td><code>{{ $member->referral_code }}</code></td></tr>
                    <tr>
                        <th>Referred By</th>
                        <td>
                            @if ($member->referrer)
                                <a href="{{ route('members.show', $member->referrer) }}">{{ $member->referrer->full_name }}</a>
                                (<code>{{ $member->referrer->referral_code }}</code>)
                            @else
                                <span class="text-muted">None</span>
                            @endif
                        </td>
                    </tr>
                    <tr><th>Direct Referrals</th><td>{{ $member->referrals->count() }}</td></tr>
                    <tr><th>Registered</th><td>{{ $member->created_at->format('d M Y, H:i') }}</td></tr>
                </table>
            </div>
        </div>
    </div>

    {{-- Addresses --}}
    <div class="col-md-6 mb-4">
        <div class="card h-100">
            <div class="card-header"><strong>Addresses</strong></div>
            <div class="card-body">
                @forelse ($member->addresses as $address)
                    <div class="mb-3 {{ !$loop->last ? 'pb-3 border-bottom' : '' }}">
                        <span class="badge bg-info text-dark mb-1">{{ $address->addressType->name }}</span>
                        <p class="mb-1">{{ $address->address_1 }}</p>
                        @if ($address->address_2)
                            <p class="mb-1">{{ $address->address_2 }}</p>
                        @endif
                        <p class="mb-1">Singapore {{ $address->postal_code }}</p>

                        @php
                            $proof = $address->documents->where('type', App\Enums\DocumentType::PROOF_OF_ADDRESS)->last();
                        @endphp
                        @if ($proof)
                            <div class="mt-1">
                                <small class="text-muted">Proof of Address:</small>
                                @if (str_starts_with($proof->mime_type, 'image'))
                                    <br><a href="{{ asset('storage/' . $proof->file_path) }}" target="_blank">
                                        <img src="{{ asset('storage/' . $proof->file_path) }}" alt="Proof" style="max-height:80px;" class="mt-1 border rounded">
                                    </a>
                                @else
                                    <a href="{{ asset('storage/' . $proof->file_path) }}" target="_blank" class="btn btn-sm btn-outline-primary mt-1">Download {{ $proof->file_name }}</a>
                                @endif
                            </div>
                        @endif
                    </div>
                @empty
                    <p class="text-muted">No addresses recorded.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

{{-- Rewards --}}
@if ($member->rewardAchievers && $member->rewardAchievers->count() > 0)
<div class="card mb-4">
    <div class="card-header"><strong>Rewards Earned</strong></div>
    <div class="card-body p-0">
        <table class="table table-sm table-striped mb-0">
            <thead>
                <tr>
                    <th>Promotion</th>
                    <th>Tier</th>
                    <th>Referral Count</th>
                    <th>Reward (USD)</th>
                    <th>Awarded At</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($member->rewardAchievers as $reward)
                    <tr>
                        <td>{{ $reward->promotion->name ?? 'N/A' }}</td>
                        <td><span class="badge bg-primary">{{ $reward->tier }}</span></td>
                        <td>{{ $reward->referral_count }}</td>
                        <td>${{ number_format($reward->reward_amount, 2) }}</td>
                        <td>{{ $reward->awarded_at->format('d M Y, H:i') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

{{-- Referral Tree --}}
<div class="card mb-4">
    <div class="card-header">
        <strong>Referral Tree</strong>
        <small class="text-muted">({{ $referralTree['total_count'] }} total referrals across all levels)</small>
    </div>
    <div class="card-body referral-tree">
        @if (count($referralTree['nested']) > 0)
            <ul class="list-unstyled">
                @foreach ($referralTree['nested'] as $node)
                    @include('members._referral_tree', ['node' => $node])
                @endforeach
            </ul>
        @else
            <p class="text-muted mb-0">No referrals yet.</p>
        @endif
    </div>
</div>
@endsection
