<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Http\Requests\TableRequest;
use App\Models\Order;
use App\Models\Table;
use Illuminate\Http\Request;

class TableController extends Controller
{
    // Daftar meja outlet + pencarian
    // URL: GET /staff/meja  (variabel: $tables)
    public function index(Request $request)
    {
        $query = Table::where('outlet_id', $this->outletId());

        if ($request->filled('cari')) {
            $query->where('table_number', 'like', '%'.$request->cari.'%');
        }

        $tables = $query->orderByRaw('LENGTH(table_number), table_number')->paginate(10)->withQueryString();

        $occupiedTableIds = Order::active()
            ->whereIn('table_id', $tables->pluck('id'))
            ->pluck('table_id')
            ->map(fn ($tableId) => (int) $tableId)
            ->all();

        return view('staff.meja.index', compact('tables', 'occupiedTableIds'));
    }

    // Form tambah meja
    // URL: GET /staff/meja/create
    public function create()
    {
        return view('staff.meja.create');
    }

    // Simpan meja baru untuk outlet pengelola
    // URL: POST /staff/meja
    public function store(TableRequest $request)
    {
        $data = $request->validated();
        $data['outlet_id'] = $this->outletId();

        Table::create($data);

        return redirect()->route('staff.meja.index')
            ->with('success', 'Meja berhasil ditambahkan.');
    }

    // Form ubah meja
    // URL: GET /staff/meja/{table}/edit  (variabel: $table)
    public function edit(Table $table)
    {
        abort_unless($table->outlet_id === $this->outletId(), 403);

        return view('staff.meja.edit', compact('table'));
    }

    // Simpan perubahan meja
    // URL: PUT /staff/meja/{table}
    public function update(TableRequest $request, Table $table)
    {
        abort_unless($table->outlet_id === $this->outletId(), 403);

        $table->update($request->validated());

        return redirect()->route('staff.meja.index')
            ->with('success', 'Meja berhasil diubah.');
    }

    // Hapus meja jika belum dipakai pesanan
    // URL: DELETE /staff/meja/{table}
    public function destroy(Table $table)
    {
        abort_unless($table->outlet_id === $this->outletId(), 403);

        if ($table->orders()->exists()) {
            return back()->with('error', 'Meja sudah dipakai di pesanan, jadi belum bisa dihapus.');
        }

        $table->delete();

        return redirect()->route('staff.meja.index')
            ->with('success', 'Meja berhasil dihapus.');
    }

    private function outletId(): int
    {
        $outletId = auth()->user()->outlet_id;

        abort_unless($outletId, 403);

        return (int) $outletId;
    }
}
