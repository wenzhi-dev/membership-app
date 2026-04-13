@extends('layouts.app')

@section('title', 'Create Promotion')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Create Promotion</h2>
    <a href="{{ route('promotions.index') }}" class="btn btn-outline-secondary btn-sm">← Back to List</a>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('promotions.store') }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Promotion Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Description</label>
                    <input type="text" name="description" class="form-control @error('description') is-invalid @enderror" value="{{ old('description') }}">
                    @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Start Date <span class="text-danger">*</span></label>
                    <input type="date" name="start_date" class="form-control @error('start_date') is-invalid @enderror" value="{{ old('start_date') }}" required>
                    @error('start_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">End Date <span class="text-danger">*</span></label>
                    <input type="date" name="end_date" class="form-control @error('end_date') is-invalid @enderror" value="{{ old('end_date') }}" required>
                    @error('end_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <div class="form-check">
                        <input type="checkbox" name="is_active" class="form-check-input" id="isActive" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                        <label class="form-check-label" for="isActive">Active</label>
                    </div>
                </div>
            </div>

            <div class="mt-3 p-3 bg-light rounded">
                <h6>Reward Tiers (applied automatically)</h6>
                <ul class="mb-0">
                    <li>Tier 1: 10 referrals → USD 100</li>
                    <li>Tier 2: 50 referrals → USD 500</li>
                    <li>Tier 3: 100 referrals → USD 1,000</li>
                    <li>Tier 4: Every 10 referrals beyond 100 → USD 150 each</li>
                </ul>
            </div>

            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-primary">Create Promotion</button>
                <a href="{{ route('promotions.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
