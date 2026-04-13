@extends('layouts.app')

@section('title', 'Edit ' . $member->full_name)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Edit Member</h2>
    <a href="{{ route('members.show', $member) }}" class="btn btn-outline-secondary btn-sm">← Back to Details</a>
</div>

<form action="{{ route('members.update', $member) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    {{-- Personal Details --}}
    <div class="card mb-4">
        <div class="card-header"><strong>Personal Details</strong></div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Full Name <span class="text-danger">*</span></label>
                    <input type="text" name="full_name" class="form-control @error('full_name') is-invalid @enderror" value="{{ old('full_name', $member->full_name) }}" required>
                    @error('full_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $member->email) }}" required>
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Phone <span class="text-danger">*</span></label>
                    <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $member->phone) }}" required>
                    @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Date of Birth <span class="text-danger">*</span></label>
                    <input type="date" name="date_of_birth" class="form-control @error('date_of_birth') is-invalid @enderror" value="{{ old('date_of_birth', $member->date_of_birth->format('Y-m-d')) }}" required>
                    @error('date_of_birth') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Gender <span class="text-danger">*</span></label>
                    <select name="gender" class="form-select @error('gender') is-invalid @enderror" required>
                        <option value="male" {{ old('gender', $member->gender) === 'male' ? 'selected' : '' }}>Male</option>
                        <option value="female" {{ old('gender', $member->gender) === 'female' ? 'selected' : '' }}>Female</option>
                    </select>
                    @error('gender') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Status <span class="text-danger">*</span></label>
                    <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                        @foreach (['pending', 'approved', 'rejected', 'terminated'] as $status)
                            <option value="{{ $status }}" {{ old('status', $member->status) === $status ? 'selected' : '' }}>{{ ucfirst($status) }}</option>
                        @endforeach
                    </select>
                    @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Referral Code</label>
                    <input type="text" class="form-control" value="{{ $member->referral_code }}" disabled>
                    <small class="text-muted">Auto-generated, cannot be changed.</small>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Profile Image</label>
                    <input type="file" name="profile_image" class="form-control @error('profile_image') is-invalid @enderror" accept="image/jpeg,image/png">
                    @error('profile_image') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    @php $profileUrl = $member->getProfileImageUrl(); @endphp
                    @if ($profileUrl)
                        <div class="mt-2">
                            <img src="{{ $profileUrl }}" alt="Current profile" style="max-height:60px;" class="rounded">
                            <small class="text-muted d-block">Current image. Upload a new one to replace.</small>
                        </div>
                    @else
                        <small class="text-muted">JPG/PNG, max 2MB</small>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Addresses --}}
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <strong>Addresses</strong>
            <button type="button" class="btn btn-sm btn-outline-success" id="addAddress">+ Add Address</button>
        </div>
        <div class="card-body" id="addressContainer">
            @foreach ($member->addresses as $idx => $address)
                <div class="address-block border rounded p-3 mb-3" data-index="{{ $idx }}">
                    <div class="d-flex justify-content-between mb-2">
                        <h6>Address #{{ $idx + 1 }}</h6>
                        <button type="button" class="btn btn-sm btn-outline-danger remove-address" {{ $member->addresses->count() <= 1 ? 'style=display:none' : '' }}>Remove</button>
                    </div>
                    <input type="hidden" name="addresses[{{ $idx }}][id]" value="{{ $address->id }}">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Address Type <span class="text-danger">*</span></label>
                            <select name="addresses[{{ $idx }}][address_type_id]" class="form-select" required>
                                @foreach ($addressTypes as $type)
                                    <option value="{{ $type->id }}" {{ old("addresses.{$idx}.address_type_id", $address->address_type_id) == $type->id ? 'selected' : '' }}>{{ $type->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label">Address Line 1 <span class="text-danger">*</span></label>
                            <input type="text" name="addresses[{{ $idx }}][address_1]" class="form-control" value="{{ old("addresses.{$idx}.address_1", $address->address_1) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Address Line 2</label>
                            <input type="text" name="addresses[{{ $idx }}][address_2]" class="form-control" value="{{ old("addresses.{$idx}.address_2", $address->address_2) }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Postal Code <span class="text-danger">*</span></label>
                            <input type="text" name="addresses[{{ $idx }}][postal_code]" class="form-control" value="{{ old("addresses.{$idx}.postal_code", $address->postal_code) }}" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Proof of Address</label>
                            <input type="file" name="addresses[{{ $idx }}][proof_of_address]" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                            @php $proof = $address->documents->where('type', App\Enums\DocumentType::PROOF_OF_ADDRESS)->last(); @endphp
                            @if ($proof)
                                <small class="text-muted">Current: {{ $proof->file_name }}</small>
                            @else
                                <small class="text-muted">PDF/JPG/PNG, max 5MB</small>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary">Update Member</button>
        <a href="{{ route('members.show', $member) }}" class="btn btn-outline-secondary">Cancel</a>
    </div>
</form>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    let addressIndex = {{ $member->addresses->count() }};
    const container = document.getElementById('addressContainer');
    const addBtn = document.getElementById('addAddress');
    const addressTypes = @json($addressTypes);

    addBtn.addEventListener('click', function() {
        const block = document.createElement('div');
        block.className = 'address-block border rounded p-3 mb-3';
        block.dataset.index = addressIndex;

        let typeOptions = '';
        addressTypes.forEach(function(type) {
            typeOptions += `<option value="${type.id}">${type.name}</option>`;
        });

        block.innerHTML = `
            <div class="d-flex justify-content-between mb-2">
                <h6>Address #${addressIndex + 1}</h6>
                <button type="button" class="btn btn-sm btn-outline-danger remove-address">Remove</button>
            </div>
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Address Type <span class="text-danger">*</span></label>
                    <select name="addresses[${addressIndex}][address_type_id]" class="form-select" required>
                        ${typeOptions}
                    </select>
                </div>
                <div class="col-md-8">
                    <label class="form-label">Address Line 1 <span class="text-danger">*</span></label>
                    <input type="text" name="addresses[${addressIndex}][address_1]" class="form-control" required placeholder="Block/Street">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Address Line 2</label>
                    <input type="text" name="addresses[${addressIndex}][address_2]" class="form-control" placeholder="Unit/Building (optional)">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Postal Code <span class="text-danger">*</span></label>
                    <input type="text" name="addresses[${addressIndex}][postal_code]" class="form-control" required placeholder="e.g. 238823">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Proof of Address</label>
                    <input type="file" name="addresses[${addressIndex}][proof_of_address]" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                    <small class="text-muted">PDF/JPG/PNG, max 5MB</small>
                </div>
            </div>
        `;

        container.appendChild(block);
        addressIndex++;
        updateRemoveButtons();
    });

    container.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-address')) {
            e.target.closest('.address-block').remove();
            updateRemoveButtons();
        }
    });

    function updateRemoveButtons() {
        const blocks = container.querySelectorAll('.address-block');
        blocks.forEach(function(block) {
            const removeBtn = block.querySelector('.remove-address');
            if (removeBtn) {
                removeBtn.style.display = blocks.length > 1 ? 'inline-block' : 'none';
            }
        });
    }
});
</script>
@endpush
