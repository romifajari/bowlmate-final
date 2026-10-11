<?php

namespace Database\Seeders;

use App\Models\Outlet;
use App\Models\Table;
use Illuminate\Database\Seeder;

class TableSeeder extends Seeder
{
    public function run(): void
    {
        foreach (Outlet::all() as $outlet) {
            for ($number = 1; $number <= 10; $number++) {
                Table::firstOrCreate(
                    ['outlet_id' => $outlet->id, 'table_number' => (string) $number],
                    ['capacity' => 4]
                );
            }
        }
    }
}
