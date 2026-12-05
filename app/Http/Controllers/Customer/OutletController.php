<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Outlet;
use Illuminate\Http\Request;

class OutletController extends Controller
{
    // Daftar outlet untuk dipilih pelanggan
    // URL: GET /outlets  (variabel: $outlets)
    public function index()
    {
        $outlets = Outlet::withCount('reviews')->withAvg('reviews', 'rating')->orderBy('name')->get();

        return view('customer.outlet', compact('outlets'));
    }

    // Pilih meja pada outlet, termasuk dari tautan QR ?no=5
    // URL: GET /outlets/{id}/meja  (variabel: $outlet, $tables)
    public function meja(Request $request, $id)
    {
        $outlet = Outlet::findOrFail($id);
        $tables = $outlet->tables()->orderByRaw('LENGTH(table_number), table_number')->get();

        if ((int) session('outlet_id') !== $outlet->id) {
            session()->forget(['cart', 'table_id']);
            session(['outlet_id' => $outlet->id]);
        }

        $table = $request->filled('no')
            ? $tables->firstWhere('table_number', $request->no)
            : null;

        // A table is busy when another customer has an active order on it.
        $occupiedTableIds = Order::active()
            ->whereIn('table_id', $tables->modelKeys())
            ->where('user_id', '!=', $request->user()->id)
            ->pluck('table_id')
            ->map(fn ($tableId) => (int) $tableId)
            ->all();

        if ($table && in_array($table->id, $occupiedTableIds, true)) {
            session()->flash('error', 'Meja '.$table->table_number.' sedang dipakai pelanggan lain. Pilih meja lain.');
            $table = null;
        }

        if ($table) {
            session(['table_id' => $table->id]);
        } else {
            session()->forget('table_id');
        }

        $selected = $table?->table_number;

        return view('customer.meja', compact('outlet', 'tables', 'occupiedTableIds', 'selected'));
    }
}
