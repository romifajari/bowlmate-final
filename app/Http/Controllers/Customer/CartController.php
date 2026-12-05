<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\Request;

class CartController extends Controller
{
    // Tampilkan keranjang
    // URL: GET /keranjang  (variabel: $cart, $total)
    public function index()
    {
        $data = $this->cartData();

        return view('customer.keranjang', $data);
    }

    // Tambah item
    // URL: POST /keranjang  (field: menu_id, quantity opsional)
    public function store(Request $request)
    {
        $outletId = session('outlet_id');

        if (! $outletId) {
            return $this->cartError($request, 'Pilih outlet dulu sebelum menambah menu.');
        }

        $data = $request->validate([
            'menu_id' => ['required', 'exists:menus,id'],
            'quantity' => ['nullable', 'integer', 'min:1'],
        ]);

        $menu = Menu::with('promotions')->where('outlet_id', $outletId)->findOrFail($data['menu_id']);
        $qty = $data['quantity'] ?? 1;

        if (! $menu->is_available || $menu->stock < 1) {
            return $this->cartError($request, $menu->name.' sedang habis.');
        }

        $cart = session('cart', []);
        $current = $cart[$menu->id]['quantity'] ?? 0;
        $wanted = $current + $qty;

        if ($wanted > $menu->stock) {
            return $this->cartError($request, 'Stok '.$menu->name.' tinggal '.$menu->stock.' porsi.');
        }

        if (isset($cart[$menu->id])) {
            $cart[$menu->id]['quantity'] = $wanted;
            $cart[$menu->id]['price'] = $menu->promoPrice();
            $cart[$menu->id]['original_price'] = $menu->price;
            $cart[$menu->id]['promotion'] = $menu->bestPromotion()?->label();
        } else {
            $cart[$menu->id] = [
                'id' => $menu->id,
                'name' => $menu->name,
                'price' => $menu->promoPrice(),
                'original_price' => $menu->price,
                'promotion' => $menu->bestPromotion()?->label(),
                'image' => $menu->image,
                'quantity' => $qty,
            ];
        }

        session(['cart' => $cart]);

        return $this->cartSuccess($request, $menu->name.' ditambahkan ke keranjang.');
    }

    // Ubah jumlah
    // URL: PATCH /keranjang/{id}  (field: quantity)
    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $cart = session('cart', []);

        if (! isset($cart[$id])) {
            return $this->cartError($request, 'Item tidak ada di keranjang.');
        }

        $menu = Menu::where('outlet_id', session('outlet_id'))->find($id);

        if (! $menu || ! $menu->is_available || $data['quantity'] > $menu->stock) {
            return $this->cartError($request, 'Jumlah melebihi stok yang tersedia.');
        }

        $cart[$id]['quantity'] = $data['quantity'];
        session(['cart' => $cart]);

        return $this->cartSuccess($request, 'Jumlah item diperbarui.');
    }

    // Hapus item
    // URL: DELETE /keranjang/{id}
    public function destroy(Request $request, $id)
    {
        $cart = session('cart', []);
        unset($cart[$id]);
        session(['cart' => $cart]);

        return $this->cartSuccess($request, 'Item dihapus dari keranjang.');
    }

    private function cartData(): array
    {
        $cart = collect(session('cart', []))
            ->map(function ($item) {
                $item['subtotal'] = $item['price'] * $item['quantity'];

                return $item;
            })
            ->all();

        return [
            'cart' => $cart,
            'total' => collect($cart)->sum('subtotal'),
            'count' => collect($cart)->sum('quantity'),
        ];
    }

    private function cartSuccess(Request $request, string $message)
    {
        if ($request->expectsJson()) {
            return response()->json($this->cartPayload($message, 'success'));
        }

        return back()->with('success', $message);
    }

    private function cartError(Request $request, string $message)
    {
        if ($request->expectsJson()) {
            return response()->json($this->cartPayload($message, 'error'), 422);
        }

        return back()->with('error', $message);
    }

    private function cartPayload(string $message, string $type): array
    {
        $data = $this->cartData();

        return [
            'message' => $message,
            'type' => $type,
            'cart_count' => $data['count'],
            'cart_total' => $data['total'],
            'content' => view('customer._keranjang-content', $data)->render(),
            'cart_bar' => view('customer._cart_bar', [
                'cartQty' => $data['count'],
                'cartSum' => $data['total'],
            ])->render(),
        ];
    }
}
