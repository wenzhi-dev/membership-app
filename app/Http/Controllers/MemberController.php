<?php

namespace App\Http\Controllers;

use App\Exports\MembersExport;
use App\Http\Requests\StoreMemberRequest;
use App\Http\Requests\UpdateMemberRequest;
use App\Models\Address;
use App\Models\AddressType;
use App\Models\Member;
use App\Repositories\Contracts\MemberRepositoryInterface;
use App\Services\DocumentService;
use App\Services\ReferralTreeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class MemberController extends Controller
{
    public function __construct(
        protected MemberRepositoryInterface $memberRepo,
        protected DocumentService $documentService,
        protected ReferralTreeService $referralTreeService,
    ) {}

    /**
     * Display a paginated list of members.
     */
    public function index(Request $request)
    {
        $filters = $request->only(['search', 'status', 'referral_code']);
        $members = $this->memberRepo->paginate($filters, 15);

        return view('members.index', compact('members', 'filters'));
    }

    /**
     * Show the registration form.
     */
    public function create()
    {
        $addressTypes = AddressType::where('is_active', true)->get();

        return view('members.create', compact('addressTypes'));
    }

    /**
     * Store a new member.
     */
    public function store(StoreMemberRequest $request)
    {
        $validated = $request->validated();

        DB::beginTransaction();

        try {
            // Resolve referrer
            $referredBy = null;
            if (!empty($validated['referral_code'])) {
                $referrer = $this->memberRepo->findByReferralCode($validated['referral_code']);
                $referredBy = $referrer?->id;
            }

            // Create member
            $member = $this->memberRepo->create([
                'full_name' => $validated['full_name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'date_of_birth' => $validated['date_of_birth'],
                'gender' => $validated['gender'],
                'status' => $validated['status'],
                'referred_by' => $referredBy,
            ]);

            // Handle profile image
            if ($request->hasFile('profile_image')) {
                $this->documentService->storeProfileImage($member, $request->file('profile_image'));
            }

            // Create addresses
            foreach ($validated['addresses'] as $index => $addressData) {
                $address = Address::create([
                    'member_id' => $member->id,
                    'address_type_id' => $addressData['address_type_id'],
                    'address_1' => $addressData['address_1'],
                    'address_2' => $addressData['address_2'] ?? null,
                    'postal_code' => $addressData['postal_code'],
                ]);

                // Handle proof of address
                if ($request->hasFile("addresses.{$index}.proof_of_address")) {
                    $this->documentService->storeProofOfAddress(
                        $address,
                        $request->file("addresses.{$index}.proof_of_address")
                    );
                }
            }

            DB::commit();

            return redirect()->route('members.show', $member)
                ->with('success', 'Member registered successfully. Referral code: ' . $member->referral_code);
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Failed to register member: ' . $e->getMessage());
        }
    }

    /**
     * Display member details with referral tree.
     */
    public function show(Member $member)
    {
        $member = $this->memberRepo->findWithRelations($member->id);
        $referralTree = $this->referralTreeService->buildTree($member);

        return view('members.show', compact('member', 'referralTree'));
    }

    /**
     * Show the edit form.
     */
    public function edit(Member $member)
    {
        $member->load(['addresses.addressType', 'addresses.documents', 'documents']);
        $addressTypes = AddressType::where('is_active', true)->get();

        return view('members.edit', compact('member', 'addressTypes'));
    }

    /**
     * Update a member.
     */
    public function update(UpdateMemberRequest $request, Member $member)
    {
        $validated = $request->validated();

        DB::beginTransaction();

        try {
            // Update member details
            $this->memberRepo->update($member, [
                'full_name' => $validated['full_name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'date_of_birth' => $validated['date_of_birth'],
                'gender' => $validated['gender'],
                'status' => $validated['status'],
            ]);

            // Handle profile image
            if ($request->hasFile('profile_image')) {
                $this->documentService->storeProfileImage($member, $request->file('profile_image'));
            }

            // Update addresses
            $existingAddressIds = $member->addresses()->pluck('id')->toArray();
            $submittedAddressIds = [];

            foreach ($validated['addresses'] as $index => $addressData) {
                if (!empty($addressData['id'])) {
                    // Update existing address
                    $address = Address::find($addressData['id']);
                    if ($address && $address->member_id === $member->id) {
                        $address->update([
                            'address_type_id' => $addressData['address_type_id'],
                            'address_1' => $addressData['address_1'],
                            'address_2' => $addressData['address_2'] ?? null,
                            'postal_code' => $addressData['postal_code'],
                        ]);
                        $submittedAddressIds[] = $address->id;
                    }
                } else {
                    // Create new address
                    $address = Address::create([
                        'member_id' => $member->id,
                        'address_type_id' => $addressData['address_type_id'],
                        'address_1' => $addressData['address_1'],
                        'address_2' => $addressData['address_2'] ?? null,
                        'postal_code' => $addressData['postal_code'],
                    ]);
                    $submittedAddressIds[] = $address->id;
                }

                // Handle proof of address upload
                if ($request->hasFile("addresses.{$index}.proof_of_address")) {
                    $this->documentService->storeProofOfAddress(
                        $address,
                        $request->file("addresses.{$index}.proof_of_address")
                    );
                }
            }

            // Delete addresses that were removed
            $addressesToDelete = array_diff($existingAddressIds, $submittedAddressIds);
            if (!empty($addressesToDelete)) {
                Address::whereIn('id', $addressesToDelete)
                    ->where('member_id', $member->id)
                    ->delete();
            }

            DB::commit();

            return redirect()->route('members.show', $member)
                ->with('success', 'Member updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Failed to update member: ' . $e->getMessage());
        }
    }

    /**
     * Soft-delete a member.
     */
    public function destroy(Member $member)
    {
        $this->memberRepo->delete($member);

        return redirect()->route('members.index')
            ->with('success', 'Member deleted successfully.');
    }

    /**
     * Export members to CSV.
     */
    public function export(Request $request)
    {
        $filters = $request->only(['search', 'status']);

        return Excel::download(new MembersExport($filters), 'members_' . date('Y-m-d') . '.csv');
    }
}
