<?php

namespace App\Console\Commands;

use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Outlet;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ResetDailyStock extends Command
{
    protected $signature = 'stock:reset-daily';

    protected $description = 'Reset stok menu ke 0 setelah jam tutup outlet';

    public function handle(): int
    {
        $now = now();
        $reset = 0;

        foreach (Outlet::all() as $outlet) {
            $close = $outlet->closingTime();

            // Outlet tanpa jam buka, atau belum tutup: stok jangan diubah.
            if (! $close || $now->lt($close)) {
                continue;
            }

            // Satu outlet hanya direset sekali per hari.
            if ($outlet->last_stock_reset_on && $outlet->last_stock_reset_on->isSameDay($now)) {
                continue;
            }

            DB::transaction(function () use ($outlet, $now, &$reset) {
                // Keep stock for orders that are still running, so staff can confirm them.
                $reserved = OrderItem::whereIn('order_id', Order::active()->select('id'))
                    ->whereIn('menu_id', Menu::where('outlet_id', $outlet->id)->select('id'))
                    ->selectRaw('menu_id, SUM(quantity) as total')
                    ->groupBy('menu_id')
                    ->pluck('total', 'menu_id');

                Menu::where('outlet_id', $outlet->id)->get()->each(function (Menu $menu) use ($reserved) {
                    $menu->update(['stock' => (int) ($reserved[$menu->id] ?? 0)]);
                });

                $outlet->update(['last_stock_reset_on' => $now->toDateString()]);
                $reset++;
            });
        }

        $this->info("Stok direset untuk {$reset} outlet.");

        return self::SUCCESS;
    }
}
