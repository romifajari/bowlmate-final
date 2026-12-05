<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        Role::updateOrCreate(
            ['slug' => Role::STAFF],
            ['name' => 'Pengelola', 'description' => 'Mengelola outlet, menu, pesanan, dan laporan.']
        );

        Role::updateOrCreate(
            ['slug' => Role::CUSTOMER],
            ['name' => 'Pelanggan', 'description' => 'Memesan menu, mengirim masukan, dan memberi rating.']
        );
    }
}
