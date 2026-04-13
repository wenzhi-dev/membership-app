<?php

namespace App\Services;

use App\Enums\DocumentType;
use App\Models\Address;
use App\Models\Document;
use App\Models\Member;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class DocumentService
{
    /**
     * Store a profile image for a member.
     */
    public function storeProfileImage(Member $member, UploadedFile $file): Document
    {
        // Delete existing profile image
        $existing = $member->documents()->where('type', DocumentType::PROFILE_IMAGE)->first();
        if ($existing) {
            Storage::disk('public')->delete($existing->file_path);
            $existing->delete();
        }

        $path = $file->store('members/profiles', 'public');

        return $member->documents()->create([
            'type' => DocumentType::PROFILE_IMAGE->value,
            'file_name' => $file->getClientOriginalName(),
            'file_path' => $path,
            'mime_type' => $file->getMimeType(),
            'file_size' => $file->getSize(),
        ]);
    }

    /**
     * Store a proof-of-address document for an address.
     */
    public function storeProofOfAddress(Address $address, UploadedFile $file): Document
    {
        // Delete existing proof of address
        $existing = $address->documents()->where('type', DocumentType::PROOF_OF_ADDRESS)->first();
        if ($existing) {
            Storage::disk('public')->delete($existing->file_path);
            $existing->delete();
        }

        $path = $file->store('addresses/proofs', 'public');

        return $address->documents()->create([
            'type' => DocumentType::PROOF_OF_ADDRESS->value,
            'file_name' => $file->getClientOriginalName(),
            'file_path' => $path,
            'mime_type' => $file->getMimeType(),
            'file_size' => $file->getSize(),
        ]);
    }
}
