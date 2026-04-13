<?php

namespace App\Models;

use App\Enums\DocumentType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Address extends Model
{
    protected $fillable = [
        'member_id',
        'address_type_id',
        'address_1',
        'address_2',
        'postal_code',
    ];

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function addressType(): BelongsTo
    {
        return $this->belongsTo(AddressType::class);
    }

    public function documents(): MorphMany
    {
        return $this->morphMany(Document::class, 'documentable');
    }

    public function proofOfAddress(): MorphMany
    {
        return $this->morphMany(Document::class, 'documentable')
            ->where('type', DocumentType::PROOF_OF_ADDRESS);
    }

    public function getLatestProofUrl(): ?string
    {
        $doc = $this->documents()->where('type', DocumentType::PROOF_OF_ADDRESS)->latest()->first();
        return $doc ? asset('storage/' . $doc->file_path) : null;
    }
}
