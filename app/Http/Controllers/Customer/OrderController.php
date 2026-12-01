<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Order;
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

        $total = collect($cart)->sum(fn ($item) => $item['price'] * $item['quantity']);

        return view('customer.checkout', compact('cart', 'total'));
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

        $order = DB::transaction(function () use ($cart, $data, $outletId, $tableId, $request) {
            // Lock the table row. Two customers must not order the same table at the same time.
            $table = Table::where('id', $tableId)->where('outlet_id', $outletId)->lockForUpdate()->first();

            if (! $table || $this->tableTakenByOther($table, $request->user()->id)) {
                throw ValidationException::withMessages([
                    'cart' => 'Meja ini baru saja dipakai pelanggan lain. Pilih meja lain.',
                ]);
            }

            $menus = Menu::whereIn('id', array_keys($cart))
                ->where('outlet_id', $outletId)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $total = 0;

            foreach ($cart as $id => $item) {
                $menu = $menus->get($id);

                if (! $menu || ! $menu->is_available) {
                    throw ValidationException::withMessages([
                        'cart' => $item['name'].' sedang tidak tersedia. Hapus dari keranjang.',
                    ]);
                }

                if ($menu->stock < $item['quantity']) {
                    throw ValidationException::withMessages([
                        'cart' => 'Stok '.$menu->name.' tinggal '.$menu->stock.' porsi.',
                    ]);
                }

                $total += $menu->price * $item['quantity'];
            }

            $order = Order::create([
                'user_id' => $request->user()->id,
                'outlet_id' => $outletId,
                'table_id' => $tableId,
                'status' => 'pending',
                'total' => $total,
            ]);

            foreach ($cart as $id => $item) {
                $menu = $menus->get($id);

                $order->items()->create([
                    'menu_id' => $menu->id,
                    'quantity' => $item['quantity'],
                    'price' => $menu->price,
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

    // The table is busy when another customer has an active order on it.
    private function tableTakenByOther(Table $table, int $userId): bool
    {
        return Order::active()
            ->where('table_id', $table->id)
            ->where('user_id', '!=', $userId)
            ->exists();
    }
}
