<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMemberRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|unique:members,email',
            'phone' => 'required|string|max:20',
            'date_of_birth' => 'required|date|before:today',
            'gender' => 'required|in:male,female',
            'status' => 'required|in:pending,approved,rejected,terminated',
            'referral_code' => 'nullable|string|exists:members,referral_code',
            'profile_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',

            'addresses' => 'required|array|min:1',
            'addresses.*.address_type_id' => 'required|exists:address_types,id',
            'addresses.*.address_1' => 'required|string|max:255',
            'addresses.*.address_2' => 'nullable|string|max:255',
            'addresses.*.postal_code' => 'required|string|max:10',
            'addresses.*.proof_of_address' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ];
    }

    public function messages(): array
    {
        return [
            'referral_code.exists' => 'The referral code does not match any existing member.',
            'addresses.required' => 'At least one address is required.',
            'addresses.*.address_type_id.required' => 'Please select an address type.',
            'addresses.*.address_1.required' => 'Address Line 1 is required.',
            'addresses.*.postal_code.required' => 'Postal code is required.',
            'profile_image.max' => 'Profile image must not exceed 2MB.',
            'addresses.*.proof_of_address.max' => 'Proof of address must not exceed 5MB.',
        ];
    }
}
