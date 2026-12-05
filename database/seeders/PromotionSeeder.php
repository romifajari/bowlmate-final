<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\Outlet;
use App\Models\Promotion;
use Illuminate\Database\Seeder;

class PromotionSeeder extends Seeder
{
    public function run(): void
    {
        foreach (Outlet::all() as $outlet) {
            $percent = Promotion::updateOrCreate(
                ['outlet_id' => $outlet->id, 'name' => 'Promo Spesial 20%'],
                ['type' => 'percent', 'value' => 20, 'is_active' => true, 'starts_at' => null, 'ends_at' => null]
            );

            $katsu = Menu::where('outlet_id', $outlet->id)->where('name', 'Chicken Katsu Bowl')->first();

            if ($katsu) {
                $percent->menus()->syncWithoutDetaching([$katsu->id]);
            }

            $fixed = Promotion::updateOrCreate(
                ['outlet_id' => $outlet->id, 'name' => 'Potongan Rp 3.000 Minuman'],
                ['type' => 'fixed', 'value' => 3000, 'is_active' => true, 'starts_at' => null, 'ends_at' => null]
            );

            $drinks = Menu::where('outlet_id', $outlet->id)
                ->whereIn('name', ['Ocha Tea', 'Japanese Lychee Tea', 'Matcha Latte'])
                ->pluck('id')
                ->all();

            if (! empty($drinks)) {
                $fixed->menus()->syncWithoutDetaching($drinks);
            }
        }
    }
}
