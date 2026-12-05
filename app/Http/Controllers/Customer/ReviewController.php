<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Order;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    // Daftar pesanan selesai milik pelanggan
    // URL: GET /ulasan
    public function index(Request $request)
    {
        $orders = Order::withCount(['items', 'reviews'])
            ->where('user_id', $request->user()->id)
            ->where('status', 'done')
            ->latest()
            ->paginate(5);

        return view('customer.ulasan', compact('orders'));
    }

    // Form rating untuk satu pesanan, satu menu per halaman
    // URL: GET /pesanan/{order}/ulasan
    public function show(Request $request, Order $order)
    {
        $this->authorizeOrder($request, $order);

        $items = $order->items()->with('menu')->orderBy('id')->paginate(1);
        $reviews = $order->reviews()->get()->keyBy('menu_id');

        return view('customer.ulasan-pesanan', compact('order', 'items', 'reviews'));
    }

    // Simpan rating satu menu. Rating yang sudah dikirim tidak bisa diubah.
    // URL: POST /pesanan/{order}/ulasan
    public function store(Request $request, Order $order)
    {
        $this->authorizeOrder($request, $order);

        $data = $request->validate([
            'menu_id' => ['required', 'integer', 'exists:menus,id'],
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);

        abort_unless($order->items()->where('menu_id', $data['menu_id'])->exists(), 403);

        $sudahAda = Review::where('order_id', $order->id)
            ->where('menu_id', $data['menu_id'])
            ->exists();

        if ($sudahAda) {
            return back()->with('error', 'Rating untuk menu ini sudah dikirim dan tidak bisa diubah.');
        }

        Review::create([
            'order_id' => $order->id,
            'user_id' => $request->user()->id,
            'menu_id' => $data['menu_id'],
            'rating' => $data['rating'],
            'comment' => $data['comment'] ?? null,
        ]);

        Menu::whereKey($data['menu_id'])->firstOrFail()->recalculateRating();

        $nextPage = min($order->items()->count(), (int) $request->input('page', 1) + 1);

        return redirect()
            ->route('customer.ulasan.pesanan', ['order' => $order->id, 'page' => $nextPage])
            ->with('success', 'Terima kasih, ratingmu sudah disimpan.');
    }

    private function authorizeOrder(Request $request, Order $order): void
    {
        abort_unless($order->user_id === $request->user()->id, 403);
        abort_unless($order->status === 'done', 403);
    }
}
