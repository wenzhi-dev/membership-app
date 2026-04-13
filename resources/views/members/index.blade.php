@extends('layouts.app')

@section('title', 'Members')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Members</h2>
    <div>
        <a href="{{ route('members.export', request()->query()) }}" class="btn btn-outline-secondary btn-sm me-2">
            <i class="bi bi-download"></i> Export CSV
        </a>
        <a href="{{ route('members.create') }}" class="btn btn-primary btn-sm">+ Register New Member</a>
    </div>
</div>

{{-- Search / Filter --}}
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('members.index') }}" class="row g-3">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control" placeholder="Search name, email, or referral code..." value="{{ $filters['search'] ?? '' }}">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">All Statuses</option>
                    @foreach (['pending', 'approved', 'rejected', 'terminated'] as $status)
                        <option value="{{ $status }}" {{ ($filters['status'] ?? '') === $status ? 'selected' : '' }}>
                            {{ ucfirst($status) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <input type="text" name="referral_code" class="form-control" placeholder="Referral code..." value="{{ $filters['referral_code'] ?? '' }}">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">Search</button>
            </div>
        </form>
    </div>
</div>

{{-- Member Table --}}
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped mb-0" id="membersTable">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Referral Code</th>
                        <th>Referred By</th>
                        <th>Status</th>
                        <th>Registered</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($members as $member)
                        <tr>
                            <td>{{ $member->id }}</td>
                            <td>{{ $member->full_name }}</td>
                            <td>{{ $member->email }}</td>
                            <td>{{ $member->phone }}</td>
                            <td><code>{{ $member->referral_code }}</code></td>
                            <td>{{ $member->referrer?->full_name ?? '-' }}</td>
                            <td><span class="badge {{ $member->getStatusBadgeClass() }}">{{ ucfirst($member->status) }}</span></td>
                            <td>{{ $member->created_at->format('d M Y') }}</td>
                            <td>
                                <a href="{{ route('members.show', $member) }}" class="btn btn-sm btn-outline-primary">View</a>
                                <a href="{{ route('members.edit', $member) }}" class="btn btn-sm btn-outline-warning">Edit</a>
                                <form action="{{ route('members.destroy', $member) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this member?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-4 text-muted">No members found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="d-flex justify-content-center mt-3">
    {{ $members->withQueryString()->links() }}
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        new DataTable('#membersTable', {
            paging: false,
            searching: false,
            info: false,
            order: []
        });
    });
</script>
@endpush
