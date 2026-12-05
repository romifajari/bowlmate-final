<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Http\Requests\PromotionRequest;
use App\Models\Menu;
use App\Models\Promotion;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class PromotionController extends Controller
{
    // Daftar promo outlet
    // URL: GET /staff/promo
    public function index()
    {
        $promotions = Promotion::withCount('menus')
            ->where('outlet_id', $this->outletId())
            ->latest()
            ->paginate(10);

        return view('staff.promo.index', compact('promotions'));
    }

    // Form tambah promo
    // URL: GET /staff/promo/create
    public function create()
    {
        return view('staff.promo.create', ['menus' => $this->outletMenus()]);
    }

    // Simpan promo baru
    // URL: POST /staff/promo
    public function store(PromotionRequest $request)
    {
        $outletId = $this->outletId();
        $data = $request->validated();

        $promotion = Promotion::create([
            'outlet_id' => $outletId,
            'name' => $data['name'],
            'type' => $data['type'],
            'value' => $data['value'],
            'starts_at' => $data['starts_at'] ?? null,
            'ends_at' => $data['ends_at'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        $promotion->menus()->sync($this->ownMenuIds($data['menu_ids'], $outletId));

        return redirect()->route('staff.promo.index')
            ->with('success', 'Promo berhasil ditambahkan.');
    }

    // Form ubah promo
    // URL: GET /staff/promo/{promotion}/edit
    public function edit(Promotion $promotion)
    {
        abort_unless($promotion->outlet_id === $this->outletId(), 403);

        return view('staff.promo.edit', [
            'promotion' => $promotion->load('menus'),
            'menus' => $this->outletMenus(),
        ]);
    }

    // Simpan perubahan promo
    // URL: PUT /staff/promo/{promotion}
    public function update(PromotionRequest $request, Promotion $promotion)
    {
        $outletId = $this->outletId();
        abort_unless($promotion->outlet_id === $outletId, 403);

        $data = $request->validated();

        $promotion->update([
            'name' => $data['name'],
            'type' => $data['type'],
            'value' => $data['value'],
            'starts_at' => $data['starts_at'] ?? null,
            'ends_at' => $data['ends_at'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        $promotion->menus()->sync($this->ownMenuIds($data['menu_ids'], $outletId));

        return redirect()->route('staff.promo.index')
            ->with('success', 'Promo berhasil diubah.');
    }

    // Hapus promo
    // URL: DELETE /staff/promo/{promotion}
    public function destroy(Promotion $promotion)
    {
        abort_unless($promotion->outlet_id === $this->outletId(), 403);

        $promotion->delete();

        return redirect()->route('staff.promo.index')
            ->with('success', 'Promo berhasil dihapus.');
    }

    private function outletMenus()
    {
        return Menu::where('outlet_id', $this->outletId())->orderBy('name')->get();
    }

    private function ownMenuIds(array $menuIds, int $outletId): array
    {
        $ids = Menu::where('outlet_id', $outletId)->whereIn('id', $menuIds)->pluck('id')->all();

        if (empty($ids)) {
            throw ValidationException::withMessages([
                'menu_ids' => 'Pilih minimal satu menu dari outlet ini.',
            ]);
        }

        return $ids;
    }

    private function outletId(): int
    {
        $outletId = auth()->user()->outlet_id;

        abort_unless($outletId, 403);

        return (int) $outletId;
    }
}
