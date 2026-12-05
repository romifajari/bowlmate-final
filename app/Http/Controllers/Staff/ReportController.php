<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    // Laporan penjualan dengan Query Builder
    // URL: GET /staff/laporan  (variabel: $summary, $perMenu, $perCategory, $perDay)
    public function index(Request $request)
    {
        $outletId = $this->outletId();

        $request->validate([
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', 'after_or_equal:dari'],
        ]);

        $dari = $request->filled('dari') ? Carbon::parse($request->dari) : now()->startOfMonth();
        $sampai = $request->filled('sampai') ? Carbon::parse($request->sampai) : now();

        $start = $dari->copy()->startOfDay();
        $end = $sampai->copy()->endOfDay();

        $base = fn () => DB::table('orders')
            ->where('orders.outlet_id', $outletId)
            ->where('orders.status', 'done')
            ->whereBetween('orders.created_at', [$start, $end]);

        $summary = $base()
            ->selectRaw('COUNT(*) as total_orders, COALESCE(SUM(total), 0) as revenue, COALESCE(AVG(total), 0) as average')
            ->first();

        $perMenu = $base()
            ->join('order_items', 'order_items.order_id', '=', 'orders.id')
            ->join('menus', 'menus.id', '=', 'order_items.menu_id')
            ->groupBy('menus.id', 'menus.name')
            ->orderByDesc('quantity')
            ->selectRaw('menus.name, SUM(order_items.quantity) as quantity, SUM(order_items.quantity * order_items.price - order_items.discount) as revenue')
            ->get();

        $perCategory = $base()
            ->join('order_items', 'order_items.order_id', '=', 'orders.id')
            ->join('menus', 'menus.id', '=', 'order_items.menu_id')
            ->join('categories', 'categories.id', '=', 'menus.category_id')
            ->groupBy('categories.id', 'categories.name')
            ->orderByDesc('quantity')
            ->selectRaw('categories.name, SUM(order_items.quantity) as quantity, SUM(order_items.quantity * order_items.price - order_items.discount) as revenue')
            ->get();

        $perDay = $base()
            ->groupByRaw('DATE(orders.created_at)')
            ->orderByRaw('DATE(orders.created_at)')
            ->selectRaw('DATE(orders.created_at) as day, COUNT(*) as total_orders, SUM(orders.total) as revenue')
            ->get();

        return view('staff.laporan.index', compact(
            'dari',
            'sampai',
            'summary',
            'perMenu',
            'perCategory',
            'perDay'
        ));
    }

    private function outletId(): int
    {
        $outletId = auth()->user()->outlet_id;

        abort_unless($outletId, 403);

        return (int) $outletId;
    }
}
