<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RevenueController extends Controller
{
    // Rincian pendapatan outlet dari pembayaran lunas
    // URL: GET /staff/pendapatan
    public function index(Request $request)
    {
        $outletId = $this->outletId();

        $request->validate([
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', 'after_or_equal:dari'],
        ]);

        $dari = $request->filled('dari') ? Carbon::parse($request->dari)->startOfDay() : now()->startOfMonth();
        $sampai = $request->filled('sampai') ? Carbon::parse($request->sampai)->endOfDay() : now()->endOfDay();

        $base = fn () => DB::table('payments')
            ->join('orders', 'orders.id', '=', 'payments.order_id')
            ->where('orders.outlet_id', $outletId)
            ->where('payments.status', 'paid')
            ->whereBetween('payments.paid_at', [$dari, $sampai]);

        $summary = $base()
            ->selectRaw('COUNT(*) as transactions, COALESCE(SUM(orders.subtotal), 0) as subtotal, COALESCE(SUM(orders.discount), 0) as discount, COALESCE(SUM(orders.total), 0) as revenue, COALESCE(AVG(orders.total), 0) as average')
            ->first();

        $perDay = $base()
            ->groupByRaw('DATE(payments.paid_at)')
            ->orderByRaw('DATE(payments.paid_at)')
            ->selectRaw('DATE(payments.paid_at) as day, COUNT(*) as transactions, SUM(orders.total) as revenue')
            ->get();

        $perMethod = $base()
            ->groupBy('payments.method')
            ->selectRaw('payments.method, COUNT(*) as transactions, SUM(orders.total) as revenue')
            ->get();

        $payments = Payment::with(['order.user', 'order.table', 'order.items', 'confirmedBy'])
            ->whereHas('order', fn ($order) => $order->where('outlet_id', $outletId))
            ->where('status', 'paid')
            ->whereBetween('paid_at', [$dari, $sampai])
            ->latest('paid_at')
            ->paginate(15)
            ->withQueryString();

        return view('staff.pendapatan', compact(
            'dari',
            'sampai',
            'summary',
            'perDay',
            'perMethod',
            'payments'
        ));
    }

    private function outletId(): int
    {
        $outletId = auth()->user()->outlet_id;

        abort_unless($outletId, 403);

        return (int) $outletId;
    }
}
