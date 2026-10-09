<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Main Menu', 'Add-ons', 'Drinks'] as $name) {
            Category::updateOrCreate(['name' => $name]);
        }
    }
}
