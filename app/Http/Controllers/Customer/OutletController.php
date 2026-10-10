<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Outlet;
use Illuminate\Http\Request;

class OutletController extends Controller
{
    // Daftar outlet untuk dipilih pelanggan
    // URL: GET /outlets  (variabel: $outlets)
    public function index()
    {
        $outlets = Outlet::orderBy('name')->get();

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

        if ($table) {
            session(['table_id' => $table->id]);
        } else {
            session()->forget('table_id');
        }

        return view('customer.meja', compact('outlet', 'tables'));
    }
}
