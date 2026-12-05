<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Order;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    // Daftar pesanan selesai yang bisa diberi rating
    // URL: GET /ulasan
    public function index(Request $request)
    {
        $orders = Order::with(['items.menu', 'reviews'])
            ->where('user_id', $request->user()->id)
            ->where('status', 'done')
            ->latest()
            ->paginate(5);

        return view('customer.ulasan', compact('orders'));
    }

    // Simpan rating dan ulasan untuk satu menu pada pesanan
    // URL: POST /pesanan/{order}/ulasan
    public function store(Request $request, Order $order)
    {
        abort_unless($order->user_id === $request->user()->id, 403);
        abort_unless($order->status === 'done', 403);

        $data = $request->validate([
            'menu_id' => ['required', 'integer', 'exists:menus,id'],
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);

        $isOrderItem = $order->items()->where('menu_id', $data['menu_id'])->exists();

        abort_unless($isOrderItem, 403);

        $review = Review::updateOrCreate(
            ['order_id' => $order->id, 'menu_id' => $data['menu_id']],
            [
                'user_id' => $request->user()->id,
                'rating' => $data['rating'],
                'comment' => $data['comment'] ?? null,
            ]
        );

        Menu::whereKey($review->menu_id)->firstOrFail()->recalculateRating();

        return back()->with('success', 'Terima kasih, ratingmu sudah disimpan.');
    }
}
