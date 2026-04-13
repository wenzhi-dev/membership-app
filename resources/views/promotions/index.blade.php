@extends('layouts.app')

@section('title', 'Promotions')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Promotions</h2>
    <a href="{{ route('promotions.create') }}" class="btn btn-primary btn-sm">+ Create Promotion</a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Status</th>
                        <th>Rewards Issued</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($promotions as $promotion)
                        <tr>
                            <td>{{ $promotion->id }}</td>
                            <td>{{ $promotion->name }}</td>
                            <td>{{ Str::limit($promotion->description, 50) }}</td>
                            <td>{{ $promotion->start_date->format('d M Y') }}</td>
                            <td>{{ $promotion->end_date->format('d M Y') }}</td>
                            <td>
                                @if ($promotion->isCurrentlyActive())
                                    <span class="badge bg-success">Active</span>
                                @elseif ($promotion->is_active)
                                    <span class="badge bg-warning text-dark">Scheduled</span>
                                @else
                                    <span class="badge bg-secondary">Inactive</span>
                                @endif
                            </td>
                            <td>{{ $promotion->rewardAchievers()->count() }}</td>
                            <td>
                                <a href="{{ route('promotions.edit', $promotion) }}" class="btn btn-sm btn-outline-warning">Edit</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">No promotions found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="d-flex justify-content-center mt-3">
    {{ $promotions->links() }}
</div>
@endsection
