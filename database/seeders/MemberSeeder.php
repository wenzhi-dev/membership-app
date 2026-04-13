<?php

namespace Database\Seeders;

use App\Models\Address;
use App\Models\AddressType;
use App\Models\Document;
use App\Models\Member;
use Illuminate\Database\Seeder;

class MemberSeeder extends Seeder
{
    public function run(): void
    {
        $residentialType = AddressType::where('name', 'Residential Address')->first();
        $correspondenceType = AddressType::where('name', 'Correspondence Address')->first();

        // Create root member A (no referrer)
        $memberA = Member::create([
            'full_name' => 'Alice Tan',
            'email' => 'alice@example.com',
            'phone' => '91234567',
            'date_of_birth' => '1990-05-15',
            'gender' => 'female',
            'status' => 'approved',
        ]);

        // B referred by A
        $memberB = Member::create([
            'full_name' => 'Bob Lim',
            'email' => 'bob@example.com',
            'phone' => '92345678',
            'date_of_birth' => '1988-08-20',
            'gender' => 'male',
            'referred_by' => $memberA->id,
            'status' => 'approved',
        ]);

        // C referred by B
        $memberC = Member::create([
            'full_name' => 'Charlie Wong',
            'email' => 'charlie@example.com',
            'phone' => '93456789',
            'date_of_birth' => '1995-03-10',
            'gender' => 'male',
            'referred_by' => $memberB->id,
            'status' => 'approved',
        ]);

        // D referred by B
        $memberD = Member::create([
            'full_name' => 'Diana Lee',
            'email' => 'diana@example.com',
            'phone' => '94567890',
            'date_of_birth' => '1992-11-25',
            'gender' => 'female',
            'referred_by' => $memberB->id,
            'status' => 'approved',
        ]);

        // E referred by D
        $memberE = Member::create([
            'full_name' => 'Edward Ng',
            'email' => 'edward@example.com',
            'phone' => '95678901',
            'date_of_birth' => '1997-07-05',
            'gender' => 'male',
            'referred_by' => $memberD->id,
            'status' => 'pending',
        ]);

        // Additional members referred by A to build up referral count
        $extraMembers = [
            ['full_name' => 'Fiona Chen', 'email' => 'fiona@example.com', 'phone' => '96001001', 'date_of_birth' => '1991-01-12', 'gender' => 'female', 'status' => 'approved'],
            ['full_name' => 'George Koh', 'email' => 'george@example.com', 'phone' => '96001002', 'date_of_birth' => '1989-04-22', 'gender' => 'male', 'status' => 'approved'],
            ['full_name' => 'Hannah Ong', 'email' => 'hannah@example.com', 'phone' => '96001003', 'date_of_birth' => '1993-06-18', 'gender' => 'female', 'status' => 'approved'],
            ['full_name' => 'Ivan Teo', 'email' => 'ivan@example.com', 'phone' => '96001004', 'date_of_birth' => '1994-09-30', 'gender' => 'male', 'status' => 'rejected'],
            ['full_name' => 'Jenny Yeo', 'email' => 'jenny@example.com', 'phone' => '96001005', 'date_of_birth' => '1996-12-01', 'gender' => 'female', 'status' => 'pending'],
            ['full_name' => 'Kevin Soh', 'email' => 'kevin@example.com', 'phone' => '96001006', 'date_of_birth' => '1990-02-14', 'gender' => 'male', 'status' => 'approved'],
            ['full_name' => 'Lily Phua', 'email' => 'lily@example.com', 'phone' => '96001007', 'date_of_birth' => '1987-07-08', 'gender' => 'female', 'status' => 'approved'],
            ['full_name' => 'Marcus Goh', 'email' => 'marcus@example.com', 'phone' => '96001008', 'date_of_birth' => '1992-10-19', 'gender' => 'male', 'status' => 'terminated'],
            ['full_name' => 'Nancy Ho', 'email' => 'nancy@example.com', 'phone' => '96001009', 'date_of_birth' => '1995-05-05', 'gender' => 'female', 'status' => 'approved'],
            ['full_name' => 'Oscar Lau', 'email' => 'oscar@example.com', 'phone' => '96001010', 'date_of_birth' => '1988-03-28', 'gender' => 'male', 'status' => 'approved'],
        ];

        foreach ($extraMembers as $data) {
            $data['referred_by'] = $memberA->id;
            Member::create($data);
        }

        // Create addresses for all members
        $allMembers = Member::all();
        $sgPostalCodes = ['238823', '018956', '049318', '179101', '307506', '560123', '730001', '520100', '310050', '680300', '460012', '540200', '088801', '119260', '609609'];

        foreach ($allMembers as $index => $member) {
            Address::create([
                'member_id' => $member->id,
                'address_type_id' => $residentialType->id,
                'address_1' => 'Blk ' . ($index + 1) . '00 Serangoon Ave ' . ($index + 1),
                'address_2' => '#0' . ($index + 1) . '-' . str_pad($index + 1, 2, '0', STR_PAD_LEFT),
                'postal_code' => $sgPostalCodes[$index % count($sgPostalCodes)],
            ]);

            // Some members get a correspondence address too
            if ($index % 3 === 0) {
                Address::create([
                    'member_id' => $member->id,
                    'address_type_id' => $correspondenceType->id,
                    'address_1' => ($index + 10) . ' Orchard Road',
                    'address_2' => 'ION Orchard #B' . ($index + 1) . '-01',
                    'postal_code' => '238823',
                ]);
            }
        }
    }
}
