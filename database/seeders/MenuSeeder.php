<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Menu;
use App\Models\Outlet;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::pluck('id', 'name');
        $menus = [
            ['category' => 'Main Menu', 'name' => 'Chicken Katsu Bowl', 'description' => 'Rice bowl dengan chicken katsu renyah', 'price' => 25000],
            ['category' => 'Main Menu', 'name' => 'Beef Yakiniku Bowl', 'description' => 'Rice bowl dengan beef yakiniku', 'price' => 28000],
            ['category' => 'Main Menu', 'name' => 'Chicken Teriyaki Bowl', 'description' => 'Rice bowl dengan chicken teriyaki', 'price' => 25000],
            ['category' => 'Main Menu', 'name' => 'Spicy Karaage Bowl', 'description' => 'Rice bowl dengan karaage pedas', 'price' => 26000],
            ['category' => 'Main Menu', 'name' => 'Ebi Furai Bowl', 'description' => 'Rice bowl dengan udang goreng tepung', 'price' => 27000],
            ['category' => 'Add-ons', 'name' => 'Gyoza', 'description' => 'Pangsit goreng isi daging, 5 pcs', 'price' => 12000],
            ['category' => 'Add-ons', 'name' => 'Karaage Bites', 'description' => 'Potongan ayam goreng crispy', 'price' => 13000],
            ['category' => 'Add-ons', 'name' => 'Takoyaki', 'description' => 'Bola tepung isi gurita, 6 pcs', 'price' => 15000],
            ['category' => 'Drinks', 'name' => 'Ocha Tea', 'description' => 'Teh hijau Jepang', 'price' => 8000],
            ['category' => 'Drinks', 'name' => 'Japanese Lychee Tea', 'description' => 'Teh leci ala Jepang', 'price' => 10000],
            ['category' => 'Drinks', 'name' => 'Matcha Latte', 'description' => 'Latte matcha creamy', 'price' => 15000],
        ];

        foreach (Outlet::all() as $outlet) {
            foreach ($menus as $menu) {
                Menu::firstOrCreate(
                    ['outlet_id' => $outlet->id, 'name' => $menu['name']],
                    [
                        'category_id' => $categories[$menu['category']],
                        'description' => $menu['description'],
                        'price' => $menu['price'],
                        'stock' => 50,
                        'is_available' => true,
                    ]
                );
            }
        }
    }
}
