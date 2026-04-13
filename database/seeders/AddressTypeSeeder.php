<?php

namespace Database\Seeders;

use App\Models\AddressType;
use Illuminate\Database\Seeder;

class AddressTypeSeeder extends Seeder
{
    public function run(): void
    {
        AddressType::create(['name' => 'Residential Address', 'is_active' => true]);
        AddressType::create(['name' => 'Correspondence Address', 'is_active' => true]);
    }
}
