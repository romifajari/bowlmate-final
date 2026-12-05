<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Database\Seeder;

class OrderStockSeeder extends Seeder
{
    // Pastikan stok cukup untuk pesanan yang masih berjalan supaya bisa dikonfirmasi.
    public function run(): void
    {
        $reserved = OrderItem::whereIn('order_id', Order::active()->select('id'))
            ->selectRaw('menu_id, SUM(quantity) as total')
            ->groupBy('menu_id')
            ->pluck('total', 'menu_id');

        foreach ($reserved as $menuId => $quantity) {
            $menu = Menu::find($menuId);

            if ($menu && $menu->stock < (int) $quantity) {
                $menu->update(['stock' => (int) $quantity]);
            }
        }
    }
}
