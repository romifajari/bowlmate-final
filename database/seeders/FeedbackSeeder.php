<?php

namespace Database\Seeders;

use App\Models\Feedback;
use App\Models\Order;
use App\Models\Outlet;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class FeedbackSeeder extends Seeder
{
    public function run(): void
    {
        foreach (Outlet::orderBy('id')->get() as $outlet) {
            $orders = Order::where('outlet_id', $outlet->id)
                ->where('status', 'done')
                ->latest('id')
                ->take(5)
                ->get()
                ->filter(fn (Order $order) => ! Feedback::where('order_id', $order->id)->exists())
                ->values();

            if ($orders->isEmpty()) {
                continue;
            }

            $staffId = User::where('outlet_id', $outlet->id)
                ->whereHas('role', fn ($query) => $query->where('slug', Role::STAFF))
                ->value('id');

            $positive = $orders->first();

            Feedback::firstOrCreate(['order_id' => $positive->id], [
                'user_id' => $positive->user_id,
                'type' => 'positive',
                'content' => 'Pelayanannya cepat dan makanannya enak. Terima kasih!',
                'status' => 'resolved',
                'response' => 'Terima kasih atas masukannya, sampai jumpa lagi.',
                'handled_by' => $staffId,
                'handled_at' => now()->subHours(2),
            ]);

            $negative = $orders->skip(1)->first();

            if ($negative) {
                Feedback::firstOrCreate(['order_id' => $negative->id], [
                    'user_id' => $negative->user_id,
                    'type' => 'negative',
                    'content' => 'Pesanan agak lama datang dan minumannya kurang dingin.',
                    'status' => 'open',
                ]);
            }
        }
    }
}
