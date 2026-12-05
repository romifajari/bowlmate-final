<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\Order;
use App\Models\Outlet;
use App\Models\Review;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ReviewSeeder extends Seeder
{
    // Rating contoh per pelanggan demo, urut sesuai menu outlet.
    private const RATINGS = [
        [5, 4, 5, 3],
        [4, 5, 4, 2],
    ];

    private const COMMENTS = [
        5 => 'Renyah, gurih, dan porsinya pas.',
        4 => 'Enak, bumbunya sedikit manis tapi tetap cocok.',
        3 => 'Cukup enak, tapi porsinya terasa kecil.',
        2 => 'Kurang hangat saat sampai di meja.',
    ];

    public function run(): void
    {
        $customers = User::whereHas('role', fn ($query) => $query->where('slug', Role::CUSTOMER))
            ->orderBy('id')
            ->take(2)
            ->get();

        if ($customers->isEmpty()) {
            $this->command?->warn('ReviewSeeder butuh akun pelanggan dari UserSeeder.');

            return;
        }

        foreach (Outlet::orderBy('id')->get() as $outlet) {
            foreach ($customers->values() as $index => $customer) {
                $order = $this->completedOrder($outlet, $customer);

                if (! $order) {
                    continue;
                }

                $menuIds = $order->items()->pluck('menu_id')->unique()->values();

                foreach ($menuIds as $position => $menuId) {
                    $rating = self::RATINGS[$index % count(self::RATINGS)][$position % 4];

                    Review::updateOrCreate(
                        ['order_id' => $order->id, 'menu_id' => $menuId],
                        [
                            'user_id' => $customer->id,
                            'rating' => $rating,
                            'comment' => self::COMMENTS[$rating],
                        ]
                    );
                }
            }
        }

        Menu::all()->each(fn (Menu $menu) => $menu->recalculateRating());
    }

    // Pakai pesanan selesai yang ada, atau buat satu pesanan demo supaya ulasan punya order_id.
    private function completedOrder(Outlet $outlet, User $customer): ?Order
    {
        $existing = Order::where('outlet_id', $outlet->id)
            ->where('user_id', $customer->id)
            ->where('status', 'done')
            ->first();

        if ($existing) {
            return $existing;
        }

        return DB::transaction(function () use ($outlet, $customer) {
            $table = $outlet->tables()->orderByRaw('LENGTH(table_number), table_number')->first();
            $menus = $outlet->menus()->with('promotions')->orderBy('id')->take(4)->get();

            if (! $table || $menus->isEmpty()) {
                return null;
            }

            $subtotal = 0;
            $discount = 0;

            foreach ($menus as $menu) {
                $subtotal += $menu->price;
                $discount += $menu->discountAmount();
            }

            $order = Order::create([
                'user_id' => $customer->id,
                'outlet_id' => $outlet->id,
                'table_id' => $table->id,
                'seats' => 2,
                'status' => 'done',
                'subtotal' => $subtotal,
                'discount' => $discount,
                'total' => $subtotal - $discount,
            ]);

            foreach ($menus as $menu) {
                $order->items()->create([
                    'menu_id' => $menu->id,
                    'quantity' => 1,
                    'price' => $menu->price,
                    'discount' => $menu->discountAmount(),
                ]);
            }

            $order->payment()->create([
                'method' => 'qris',
                'status' => 'paid',
                'paid_at' => now()->subDay(),
                'confirmed_by' => User::where('outlet_id', $outlet->id)
                    ->whereHas('role', fn ($query) => $query->where('slug', Role::STAFF))
                    ->value('id'),
            ]);

            return $order;
        });
    }
}
