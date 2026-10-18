<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
    // Daftar pembayaran outlet + pencarian dan filter status
    // URL: GET /staff/transaksi  (variabel: $payments)
    public function index(Request $request)
    {
        $query = Payment::with(['order.table', 'order.user', 'confirmedBy'])
            ->whereHas('order', fn ($order) => $order->where('outlet_id', $this->outletId()));

        if ($request->filled('cari')) {
            $cari = $request->cari;
            $query->whereHas('order', function ($order) use ($cari) {
                if (ctype_digit($cari)) {
                    $order->where('id', (int) $cari);
                } else {
                    $order->whereHas('user', fn ($user) => $user->where('name', 'like', '%'.$cari.'%'));
                }
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $payments = $query->latest()->paginate(10)->withQueryString();

        return view('staff.transaksi', compact('payments'));
    }

    // Konfirmasi pembayaran pesanan
    // URL: PATCH /staff/transaksi/{payment}/konfirmasi
    public function confirm(Payment $payment)
    {
        $outletId = $this->outletId();

        abort_unless($payment->order->outlet_id === $outletId, 403);

        if ($payment->status === 'paid') {
            return back()->with('error', 'Pembayaran ini sudah dikonfirmasi.');
        }

        DB::transaction(function () use ($payment) {
            $payment->update([
                'status' => 'paid',
                'paid_at' => now(),
                'confirmed_by' => auth()->id(),
            ]);
        });

        return back()->with('success', 'Pembayaran pesanan #'.$payment->order_id.' dikonfirmasi.');
    }

    private function outletId(): int
    {
        $outletId = auth()->user()->outlet_id;

        abort_unless($outletId, 403);

        return (int) $outletId;
    }
}
