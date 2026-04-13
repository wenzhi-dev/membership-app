@extends('layouts.app')

@section('title', 'Register New Member')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Register New Member</h2>
    <a href="{{ route('members.index') }}" class="btn btn-outline-secondary btn-sm">← Back to List</a>
</div>

<form action="{{ route('members.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    {{-- Personal Details --}}
    <div class="card mb-4">
        <div class="card-header"><strong>Personal Details</strong></div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Full Name <span class="text-danger">*</span></label>
                    <input type="text" name="full_name" class="form-control @error('full_name') is-invalid @enderror" value="{{ old('full_name') }}" required>
                    @error('full_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required>
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Phone <span class="text-danger">*</span></label>
                    <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone') }}" required>
                    @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Date of Birth <span class="text-danger">*</span></label>
                    <input type="date" name="date_of_birth" class="form-control @error('date_of_birth') is-invalid @enderror" value="{{ old('date_of_birth') }}" required>
                    @error('date_of_birth') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Gender <span class="text-danger">*</span></label>
                    <select name="gender" class="form-select @error('gender') is-invalid @enderror" required>
                        <option value="">Select...</option>
                        <option value="male" {{ old('gender') === 'male' ? 'selected' : '' }}>Male</option>
                        <option value="female" {{ old('gender') === 'female' ? 'selected' : '' }}>Female</option>
                    </select>
                    @error('gender') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Status <span class="text-danger">*</span></label>
                    <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                        <option value="pending" {{ old('status', 'pending') === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="approved" {{ old('status') === 'approved' ? 'selected' : '' }}>Approved</option>
                        <option value="rejected" {{ old('status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                        <option value="terminated" {{ old('status') === 'terminated' ? 'selected' : '' }}>Terminated</option>
                    </select>
                    @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Referral Code (Optional)</label>
                    <input type="text" name="referral_code" class="form-control @error('referral_code') is-invalid @enderror" value="{{ old('referral_code') }}" placeholder="e.g. MEM-XXXXXX">
                    @error('referral_code') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Profile Image</label>
                    <input type="file" name="profile_image" class="form-control @error('profile_image') is-invalid @enderror" accept="image/jpeg,image/png">
                    @error('profile_image') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    <small class="text-muted">JPG/PNG, max 2MB</small>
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
            <div class="address-block border rounded p-3 mb-3" data-index="0">
                <div class="d-flex justify-content-between mb-2">
                    <h6>Address #1</h6>
                    <button type="button" class="btn btn-sm btn-outline-danger remove-address" style="display:none;">Remove</button>
                </div>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Address Type <span class="text-danger">*</span></label>
                        <select name="addresses[0][address_type_id]" class="form-select" required>
                            @foreach ($addressTypes as $type)
                                <option value="{{ $type->id }}" {{ old('addresses.0.address_type_id') == $type->id ? 'selected' : '' }}>{{ $type->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label">Address Line 1 <span class="text-danger">*</span></label>
                        <input type="text" name="addresses[0][address_1]" class="form-control" value="{{ old('addresses.0.address_1') }}" required placeholder="Block/Street">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Address Line 2</label>
                        <input type="text" name="addresses[0][address_2]" class="form-control" value="{{ old('addresses.0.address_2') }}" placeholder="Unit/Building (optional)">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Postal Code <span class="text-danger">*</span></label>
                        <input type="text" name="addresses[0][postal_code]" class="form-control" value="{{ old('addresses.0.postal_code') }}" required placeholder="e.g. 238823">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Proof of Address</label>
                        <input type="file" name="addresses[0][proof_of_address]" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                        <small class="text-muted">PDF/JPG/PNG, max 5MB</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary">Register Member</button>
        <a href="{{ route('members.index') }}" class="btn btn-outline-secondary">Cancel</a>
    </div>
</form>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    let addressIndex = 1;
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
