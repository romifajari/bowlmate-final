<?php

namespace Database\Seeders;

use App\Models\Feedback;
use App\Models\Menu;
use App\Models\Order;
use App\Models\Outlet;
use App\Models\Review;
use App\Models\StockIn;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        if (Order::exists()) {
            return;
        }

        $outlet = Outlet::orderBy('id')->firstOrFail();
        $staff = User::where('email', 'pengelola.a@bowlmate.test')->firstOrFail();
        $customer = User::where('email', 'pelanggan@bowlmate.test')->firstOrFail();
        $table = $outlet->tables()->orderByRaw('LENGTH(table_number), table_number')->firstOrFail();
        $menus = $outlet->menus()->with('promotions')->orderBy('id')->take(4)->get();

        $doneSubtotal = ($menus[0]->price * 2) + $menus[1]->price;
        $doneDiscount = ($menus[0]->discountAmount() * 2) + $menus[1]->discountAmount();

        $done = Order::create([
            'user_id' => $customer->id,
            'outlet_id' => $outlet->id,
            'table_id' => $table->id,
            'seats' => 2,
            'status' => 'done',
            'subtotal' => $doneSubtotal,
            'discount' => $doneDiscount,
            'total' => $doneSubtotal - $doneDiscount,
        ]);

        $done->items()->createMany([
            ['menu_id' => $menus[0]->id, 'quantity' => 2, 'price' => $menus[0]->price, 'discount' => $menus[0]->discountAmount() * 2],
            ['menu_id' => $menus[1]->id, 'quantity' => 1, 'price' => $menus[1]->price, 'discount' => $menus[1]->discountAmount()],
        ]);

        $done->payment()->create([
            'method' => 'qris',
            'status' => 'paid',
            'paid_at' => now()->subHour(),
            'confirmed_by' => $staff->id,
        ]);

        $statuses = ['pending', 'confirmed', 'processing', 'ready', 'done'];
        $from = null;
        foreach ($statuses as $status) {
            $done->statusLogs()->create([
                'user_id' => $status === 'pending' ? $customer->id : $staff->id,
                'from_status' => $from,
                'to_status' => $status,
            ]);
            $from = $status;
        }

        $pendingSubtotal = $menus[2]->price + $menus[3]->price;
        $pendingDiscount = $menus[2]->discountAmount() + $menus[3]->discountAmount();

        $pending = Order::create([
            'user_id' => $customer->id,
            'outlet_id' => $outlet->id,
            'table_id' => $outlet->tables()->orderByRaw('LENGTH(table_number), table_number')->skip(1)->firstOrFail()->id,
            'seats' => 3,
            'status' => 'pending',
            'subtotal' => $pendingSubtotal,
            'discount' => $pendingDiscount,
            'total' => $pendingSubtotal - $pendingDiscount,
        ]);

        $pending->items()->createMany([
            ['menu_id' => $menus[2]->id, 'quantity' => 1, 'price' => $menus[2]->price, 'discount' => $menus[2]->discountAmount()],
            ['menu_id' => $menus[3]->id, 'quantity' => 1, 'price' => $menus[3]->price, 'discount' => $menus[3]->discountAmount()],
        ]);

        $pending->payment()->create(['method' => 'cash', 'status' => 'pending']);
        $pending->statusLogs()->create([
            'user_id' => $customer->id,
            'from_status' => null,
            'to_status' => 'pending',
        ]);

        Feedback::create([
            'order_id' => $done->id,
            'user_id' => $customer->id,
            'handled_by' => $staff->id,
            'type' => 'negative',
            'content' => 'Sambal pada pesanan ini terasa kurang pedas.',
            'status' => 'resolved',
            'response' => 'Terima kasih atas masukannya. Sambal akan kami sesuaikan.',
            'handled_at' => now()->subMinutes(30),
        ]);

        $stockIn = StockIn::create([
            'outlet_id' => $outlet->id,
            'user_id' => $staff->id,
            'received_date' => now()->toDateString(),
            'note' => 'Stok awal minggu ini',
            'total_quantity' => 20,
        ]);

        foreach ([$menus[0], $menus[1]] as $menu) {
            $stockIn->items()->create(['menu_id' => $menu->id, 'quantity' => 10]);
            $menu->increment('stock', 10);
        }

        Review::create([
            'order_id' => $done->id,
            'user_id' => $customer->id,
            'menu_id' => $menus[0]->id,
            'rating' => 5,
            'comment' => 'Katsu-nya renyah dan sausnya pas. Porsinya juga mengenyangkan.',
        ]);

        Review::create([
            'order_id' => $done->id,
            'user_id' => $customer->id,
            'menu_id' => $menus[1]->id,
            'rating' => 4,
            'comment' => 'Beef yakiniku enak, tapi bumbunya sedikit terlalu manis.',
        ]);

        $menus[0]->recalculateRating();
        $menus[1]->recalculateRating();
    }
}
