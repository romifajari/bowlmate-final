<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusLog;
use App\Models\Table;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    // Halaman checkout
    // URL: GET /checkout  (variabel: $cart, $total)
    public function checkout(Request $request)
    {
        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()->route('customer.keranjang')
                ->with('error', 'Keranjangmu masih kosong.');
        }

        if (! session('outlet_id') || ! session('table_id')) {
            return redirect()->route('customer.outlets')
                ->with('error', 'Pilih outlet dan meja dulu sebelum checkout.');
        }

        $table = Table::where('id', session('table_id'))->where('outlet_id', session('outlet_id'))->first();

        if (! $table) {
            session()->forget('table_id');

            return redirect()->route('customer.meja', session('outlet_id'))
                ->with('error', 'Meja tidak valid, pilih meja lagi.');
        }

        if ($this->tableTakenByOther($table, $request->user()->id)) {
            session()->forget('table_id');

            return redirect()->route('customer.meja', session('outlet_id'))
                ->with('error', 'Meja '.$table->table_number.' sedang dipakai pelanggan lain. Pilih meja lain.');
        }

        $summary = $this->cartSummary($cart, (int) session('outlet_id'));
        $summary['seats'] = $this->seatsFromSession();
        $summary['table'] = $table;

        if ($summary['cart'] === []) {
            session()->forget('cart');

            return redirect()->route('customer.keranjang')
                ->with('error', 'Menu di keranjangmu sudah tidak tersedia.');
        }

        return view('customer.checkout', $summary);
    }

    // Hitung ulang harga dari database supaya promo yang berlaku selalu terpakai.
    private function cartSummary(array $cart, int $outletId): array
    {
        $menus = Menu::with('promotions')
            ->whereIn('id', array_keys($cart))
            ->where('outlet_id', $outletId)
            ->get()
            ->keyBy('id');

        $rows = [];
        $subtotal = 0;
        $discount = 0;

        foreach ($cart as $id => $item) {
            $menu = $menus->get($id);

            if (! $menu) {
                continue;
            }

            $quantity = (int) ($item['quantity'] ?? 1);
            $cut = $menu->discountAmount();

            $rows[$menu->id] = [
                'id' => $menu->id,
                'name' => $menu->name,
                'image' => $menu->image,
                'price' => $menu->promoPrice(),
                'original_price' => $menu->price,
                'quantity' => $quantity,
                'subtotal' => $menu->promoPrice() * $quantity,
                'discount' => $cut * $quantity,
            ];

            $subtotal += $menu->price * $quantity;
            $discount += $cut * $quantity;
        }

        return [
            'cart' => $rows,
            'subtotal' => $subtotal,
            'discount' => $discount,
            'total' => $subtotal - $discount,
        ];
    }

    // Buat pesanan tanpa mengurangi stok. Stok berkurang saat pengelola konfirmasi.
    // URL: POST /pesanan  (field: payment_method = qris|cash)
    public function store(Request $request)
    {
        $data = $request->validate([
            'payment_method' => ['required', 'in:qris,cash'],
        ]);

        $cart = session('cart', []);
        $outletId = session('outlet_id');
        $tableId = session('table_id');

        if (empty($cart)) {
            return redirect()->route('customer.keranjang')
                ->with('error', 'Keranjangmu masih kosong.');
        }

        if (! $outletId || ! $tableId) {
            return redirect()->route('customer.outlets')
                ->with('error', 'Pilih outlet dan meja dulu sebelum checkout.');
        }

        $table = Table::where('id', $tableId)->where('outlet_id', $outletId)->first();

        if (! $table) {
            session()->forget('table_id');

            return redirect()->route('customer.outlets')
                ->with('error', 'Meja tidak valid, pilih meja lagi.');
        }

        if ($this->tableTakenByOther($table, $request->user()->id)) {
            session()->forget('table_id');

            return redirect()->route('customer.meja', $outletId)
                ->with('error', 'Meja '.$table->table_number.' sedang dipakai pelanggan lain. Pilih meja lain.');
        }

        $seats = $this->seatsFromSession();

        $order = DB::transaction(function () use ($cart, $data, $outletId, $tableId, $request, $seats) {
            // Lock the table row. Two customers must not order the same table at the same time.
            $table = Table::where('id', $tableId)->where('outlet_id', $outletId)->lockForUpdate()->first();

            if (! $table || $this->tableTakenByOther($table, $request->user()->id)) {
                throw ValidationException::withMessages([
                    'cart' => 'Meja ini baru saja dipakai pelanggan lain. Pilih meja lain.',
                ]);
            }

            $menus = Menu::with('promotions')
                ->whereIn('id', array_keys($cart))
                ->where('outlet_id', $outletId)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            // Stok yang sudah dipesan pelanggan lain (pesanan aktif) ikut dihitung.
            $reserved = OrderItem::whereIn('order_id', Order::active()->select('id'))
                ->whereIn('menu_id', $menus->keys())
                ->selectRaw('menu_id, SUM(quantity) as total')
                ->groupBy('menu_id')
                ->pluck('total', 'menu_id');

            $subtotal = 0;
            $discount = 0;
            $lines = [];

            foreach ($cart as $id => $item) {
                $menu = $menus->get($id);

                if (! $menu || ! $menu->is_available) {
                    throw ValidationException::withMessages([
                        'cart' => $item['name'].' sedang tidak tersedia. Hapus dari keranjang.',
                    ]);
                }

                $quantity = (int) $item['quantity'];
                $available = $menu->stock - (int) ($reserved[$menu->id] ?? 0);

                if ($quantity > $available) {
                    throw ValidationException::withMessages([
                        'cart' => 'Stok '.$menu->name.' tersisa '.max(0, $available).' porsi.',
                    ]);
                }

                $lineDiscount = $menu->discountAmount() * $quantity;

                $subtotal += $menu->price * $quantity;
                $discount += $lineDiscount;
                $lines[] = [
                    'menu' => $menu,
                    'quantity' => $quantity,
                    'discount' => $lineDiscount,
                ];
            }

            $order = Order::create([
                'user_id' => $request->user()->id,
                'outlet_id' => $outletId,
                'table_id' => $tableId,
                'seats' => $seats,
                'status' => 'pending',
                'subtotal' => $subtotal,
                'discount' => $discount,
                'total' => $subtotal - $discount,
            ]);

            foreach ($lines as $line) {
                $order->items()->create([
                    'menu_id' => $line['menu']->id,
                    'quantity' => $line['quantity'],
                    'price' => $line['menu']->price,
                    'discount' => $line['discount'],
                ]);
            }

            $order->payment()->create([
                'method' => $data['payment_method'],
                'status' => 'pending',
            ]);

            OrderStatusLog::create([
                'order_id' => $order->id,
                'user_id' => $request->user()->id,
                'from_status' => null,
                'to_status' => 'pending',
            ]);

            return $order;
        });

        session()->forget('cart');

        return redirect()->route('customer.pesanan', $order->id)
            ->with('success', 'Pesanan berhasil dibuat.');
    }

    // Halaman status pesanan
    // URL: GET /pesanan/{id}  (variabel: $order)
    public function show(Request $request, $id)
    {
        $order = Order::with(['items.menu', 'payment', 'table', 'outlet'])
            ->where('user_id', $request->user()->id)
            ->findOrFail($id);

        return view('customer.status', compact('order'));
    }

    // JSON untuk polling status.js tiap 5 detik
    // URL: GET /pesanan/{id}/status
    public function status(Request $request, $id)
    {
        $order = Order::with('payment')
            ->where('user_id', $request->user()->id)
            ->findOrFail($id);

        return response()->json([
            'status' => $order->status,
            'payment_status' => optional($order->payment)->status,
        ]);
    }

    // Riwayat pesanan milik user yang login
    // URL: GET /riwayat  (variabel: $orders)
    public function riwayat(Request $request)
    {
        $orders = Order::with(['items.menu', 'payment', 'outlet', 'table'])
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(10);

        return view('customer.riwayat', compact('orders'));
    }

    // Jumlah kursi dari sesi, selalu di dalam batas yang diizinkan.
    private function seatsFromSession(): int
    {
        return max(Order::MIN_SEATS, min(Order::MAX_SEATS, (int) session('seats', Order::MIN_SEATS)));
    }

    // The table is busy when another customer has an active order on it.
    private function tableTakenByOther(Table $table, int $userId): bool
    {
        return Order::active()
            ->where('table_id', $table->id)
            ->where('user_id', '!=', $userId)
            ->exists();
    }
}
