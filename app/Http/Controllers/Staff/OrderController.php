<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderStatusLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    // Urutan status. Tombol hanya boleh menaikkan satu tahap.
    private const NEXT = [
        'pending' => 'confirmed',
        'confirmed' => 'processing',
        'processing' => 'ready',
        'ready' => 'done',
    ];

    // Daftar pesanan aktif outlet yang dipilih staff
    // URL: GET /staff/pesanan  (variabel: $orders, $counts)
    public function index(Request $request)
    {
        $outletId = $this->outletId();
        $cari = $request->string('cari')->toString();

        $query = Order::with(['table', 'user', 'payment'])
            ->where('outlet_id', $outletId)
            ->whereIn('status', Order::ACTIVE_STATUSES);

        $this->applySearch($query, $cari);

        $orders = $query->oldest()->paginate(15)->withQueryString();

        $counts = DB::table('orders')
            ->select('status', DB::raw('count(*) as total'))
            ->where('outlet_id', $outletId)
            ->whereIn('status', Order::ACTIVE_STATUSES)
            ->groupBy('status')
            ->pluck('total', 'status');

        $doneCount = Order::where('outlet_id', $outletId)
            ->where('status', 'done')
            ->count();

        return view('staff.pesanan.index', compact('orders', 'counts', 'doneCount'));
    }

    // Pesanan yang sudah selesai
    // URL: GET /staff/pesanan-selesai  (variabel: $orders, paginasi)
    public function selesai(Request $request)
    {
        $query = Order::with(['table', 'user', 'payment'])
            ->where('outlet_id', $this->outletId())
            ->where('status', 'done');

        $this->applySearch($query, $request->string('cari')->toString());

        $orders = $query->latest()->paginate(15)->withQueryString();

        return view('staff.pesanan.selesai', compact('orders'));
    }

    // Detail satu pesanan
    // URL: GET /staff/pesanan/{id}  (variabel: $order)
    public function show(Order $order)
    {
        abort_unless($order->outlet_id === $this->outletId(), 403);

        $order->load(['items.menu', 'user', 'outlet', 'table', 'payment.confirmedBy', 'statusLogs.user']);

        return view('staff.pesanan.detail', compact('order'));
    }

    // Naikkan status pesanan satu tahap
    // URL: PATCH /staff/pesanan/{id}/status  (field: status)
    public function updateStatus(Request $request, Order $order)
    {
        abort_unless($order->outlet_id === $this->outletId(), 403);

        $data = $request->validate([
            'status' => ['required', 'in:confirmed,processing,ready,done'],
        ]);

        if ((self::NEXT[$order->status] ?? null) !== $data['status']) {
            return back()->with('error', 'Status pesanan #'.$order->id.' sudah berubah. Muat ulang halaman.');
        }

        DB::transaction(function () use ($order, $data, $request) {
            $locked = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();

            if ((self::NEXT[$locked->status] ?? null) !== $data['status']) {
                throw ValidationException::withMessages([
                    'status' => 'Status pesanan #'.$locked->id.' sudah berubah. Muat ulang halaman.',
                ]);
            }

            if ($data['status'] === 'done' && optional($locked->payment)->status !== 'paid') {
                throw ValidationException::withMessages([
                    'status' => 'Pembayaran pesanan #'.$locked->id.' belum lunas.',
                ]);
            }

            $from = $locked->status;

            if ($data['status'] === 'confirmed') {
                $this->reduceStock($locked);
            }

            $locked->update(['status' => $data['status']]);

            OrderStatusLog::create([
                'order_id' => $locked->id,
                'user_id' => $request->user()->id,
                'from_status' => $from,
                'to_status' => $data['status'],
            ]);
        });

        return back()->with('success', 'Pesanan #'.$order->id.' diperbarui.');
    }

    private function reduceStock(Order $order): void
    {
        foreach ($order->items()->get() as $item) {
            $menu = Menu::whereKey($item->menu_id)->lockForUpdate()->first();

            if (! $menu || $menu->stock < $item->quantity) {
                throw ValidationException::withMessages([
                    'status' => 'Stok '.($menu?->name ?? 'menu').' tidak cukup untuk pesanan ini.',
                ]);
            }

            $menu->decrement('stock', $item->quantity);

            if ($menu->stock <= 0) {
                $menu->update(['is_available' => false]);
            }
        }
    }

    private function applySearch($query, string $cari): void
    {
        if ($cari === '') {
            return;
        }

        $query->where(function ($sub) use ($cari) {
            if (ctype_digit($cari)) {
                $sub->where('id', (int) $cari);
            }

            $sub->orWhereHas('table', fn ($table) => $table->where('table_number', 'like', '%'.$cari.'%'))
                ->orWhereHas('user', fn ($user) => $user->where('name', 'like', '%'.$cari.'%'));
        });
    }

    private function outletId(): int
    {
        $outletId = auth()->user()->outlet_id;

        abort_unless($outletId, 403);

        return (int) $outletId;
    }
}
