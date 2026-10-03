<?php

namespace Database\Seeders;

use App\Models\Outlet;
use Illuminate\Database\Seeder;

class OutletSeeder extends Seeder
{
    public function run(): void
    {
        $outlets = [
            ['name' => 'BowlMate Kampus A', 'address' => 'Jl. Kampus A No. 1', 'open_hours' => '08.00 - 20.00', 'phone' => '081234567001'],
            ['name' => 'BowlMate Kampus B', 'address' => 'Jl. Kampus B No. 1', 'open_hours' => '08.00 - 20.00', 'phone' => '081234567002'],
            ['name' => 'BowlMate Kampus C', 'address' => 'Jl. Kampus C No. 1', 'open_hours' => '08.00 - 20.00', 'phone' => '081234567003'],
        ];

        foreach ($outlets as $outlet) {
            Outlet::updateOrCreate(['name' => $outlet['name']], $outlet);
        }
    }
}
