<?php

namespace Database\Seeders;

use App\Models\Outlet;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $staffRole = Role::where('slug', Role::STAFF)->firstOrFail();
        $customerRole = Role::where('slug', Role::CUSTOMER)->firstOrFail();

        $outlets = Outlet::orderBy('id')->get();

        foreach ($outlets as $index => $outlet) {
            $letter = chr(97 + $index);

            User::updateOrCreate(
                ['email' => "pengelola.{$letter}@bowlmate.test"],
                [
                    'name' => 'Pengelola '.$outlet->name,
                    'password' => Hash::make('password'),
                    'role_id' => $staffRole->id,
                    'outlet_id' => $outlet->id,
                ]
            );
        }

        User::updateOrCreate(
            ['email' => 'pelanggan@bowlmate.test'],
            [
                'name' => 'Pelanggan Demo',
                'password' => Hash::make('password'),
                'role_id' => $customerRole->id,
            ]
        );

        User::updateOrCreate(
            ['email' => 'pelanggan2@bowlmate.test'],
            [
                'name' => 'Pelanggan Demo 2',
                'password' => Hash::make('password'),
                'role_id' => $customerRole->id,
            ]
        );
    }
}
