<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Http\Requests\StockInRequest;
use App\Models\Menu;
use App\Models\StockIn;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockInController extends Controller
{
    // Daftar stok masuk outlet
    // URL: GET /staff/stock-in  (variabel: $stockIns)
    public function index(Request $request)
    {
        $query = StockIn::with('user')
            ->withCount('items')
            ->where('outlet_id', $this->outletId());

        if ($request->filled('cari')) {
            $query->where('note', 'like', '%'.$request->cari.'%');
        }

        $stockIns = $query->latest('received_date')->latest('id')->paginate(10)->withQueryString();

        return view('staff.stock-in.index', compact('stockIns'));
    }

    // Form catat stok masuk
    // URL: GET /staff/stock-in/create  (variabel: $menus)
    public function create()
    {
        $menus = Menu::where('outlet_id', $this->outletId())
            ->orderBy('name')
            ->get();

        return view('staff.stock-in.create', compact('menus'));
    }

    // Simpan stok masuk dan tambah stok menu
    // URL: POST /staff/stock-in
    public function store(StockInRequest $request)
    {
        $data = $request->validated();
        $outletId = $this->outletId();

        $stockIn = DB::transaction(function () use ($data, $outletId) {
            $stockIn = StockIn::create([
                'outlet_id' => $outletId,
                'user_id' => auth()->id(),
                'received_date' => $data['received_date'],
                'note' => $data['note'] ?? null,
                'total_quantity' => collect($data['items'])->sum('quantity'),
            ]);

            foreach ($data['items'] as $item) {
                $stockIn->items()->create([
                    'menu_id' => $item['menu_id'],
                    'quantity' => $item['quantity'],
                ]);

                Menu::where('id', $item['menu_id'])
                    ->where('outlet_id', $outletId)
                    ->increment('stock', $item['quantity']);

                Menu::where('id', $item['menu_id'])->update(['is_available' => true]);
            }

            return $stockIn;
        });

        return redirect()->route('staff.stock-in.show', $stockIn)
            ->with('success', 'Stok masuk berhasil dicatat.');
    }

    // Detail stok masuk
    // URL: GET /staff/stock-in/{stockIn}  (variabel: $stockIn)
    public function show(StockIn $stockIn)
    {
        abort_unless($stockIn->outlet_id === $this->outletId(), 403);

        $stockIn->load(['items.menu', 'user']);

        return view('staff.stock-in.show', compact('stockIn'));
    }

    private function outletId(): int
    {
        $outletId = auth()->user()->outlet_id;

        abort_unless($outletId, 403);

        return (int) $outletId;
    }
}
