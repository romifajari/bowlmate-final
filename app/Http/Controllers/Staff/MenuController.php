<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Http\Requests\MenuRequest;
use App\Models\Category;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MenuController extends Controller
{
    // Daftar menu milik outlet + pencarian dan filter kategori
    // URL: GET /staff/menu  (variabel: $menus, $categories)
    public function index(Request $request)
    {
        $outletId = $this->outletId();

        $query = Menu::with('category')
            ->where('outlet_id', $outletId);

        if ($request->filled('cari')) {
            $query->where('name', 'like', '%'.$request->cari.'%');
        }

        if ($request->filled('kategori')) {
            $query->where('category_id', $request->kategori);
        }

        if ($request->string('stok')->toString() === 'habis') {
            $query->where(fn ($sub) => $sub->where('stock', '<', 1)->orWhere('is_available', false));
        } elseif ($request->string('stok')->toString() === 'menipis') {
            $query->where('stock', '>', 0)->where('stock', '<=', 5);
        }

        $menus = $query->latest()->paginate(10)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('staff.menu.index', compact('menus', 'categories'));
    }

    // Form tambah menu
    // URL: GET /staff/menu/create  (variabel: $categories)
    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('staff.menu.create', compact('categories'));
    }

    // Simpan menu baru untuk outlet pengelola
    // URL: POST /staff/menu
    public function store(MenuRequest $request)
    {
        $data = $request->validated();
        $data['outlet_id'] = $this->outletId();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('menus', 'public');
        }

        Menu::create($data);

        return redirect()->route('staff.menu.index')
            ->with('success', 'Menu berhasil ditambahkan.');
    }

    // Form ubah menu
    // URL: GET /staff/menu/{menu}/edit  (variabel: $menu, $categories)
    public function edit(Menu $menu)
    {
        abort_unless($menu->outlet_id === $this->outletId(), 403);

        $categories = Category::orderBy('name')->get();

        return view('staff.menu.edit', compact('menu', 'categories'));
    }

    // Simpan perubahan menu
    // URL: PUT /staff/menu/{menu}
    public function update(MenuRequest $request, Menu $menu)
    {
        abort_unless($menu->outlet_id === $this->outletId(), 403);

        $data = $request->validated();

        if ($request->hasFile('image')) {
            if ($menu->image) {
                Storage::disk('public')->delete($menu->image);
            }
            $data['image'] = $request->file('image')->store('menus', 'public');
        }

        $menu->update($data);

        return redirect()->route('staff.menu.index')
            ->with('success', 'Menu berhasil diubah.');
    }

    // Hapus menu jika belum dipakai pesanan atau stok masuk
    // URL: DELETE /staff/menu/{menu}
    public function destroy(Menu $menu)
    {
        abort_unless($menu->outlet_id === $this->outletId(), 403);

        if ($menu->orderItems()->exists() || $menu->stockInItems()->exists()) {
            return back()->with('error', 'Menu sudah dipakai di pesanan atau stok masuk, jadi belum bisa dihapus.');
        }

        if ($menu->image) {
            Storage::disk('public')->delete($menu->image);
        }

        $menu->delete();

        return redirect()->route('staff.menu.index')
            ->with('success', 'Menu berhasil dihapus.');
    }

    // Ubah ketersediaan menu
    // URL: PATCH /staff/menu/{menu}/ketersediaan  (field: is_available)
    public function ketersediaan(Request $request, Menu $menu)
    {
        abort_unless($menu->outlet_id === $this->outletId(), 403);

        $data = $request->validate([
            'is_available' => ['required', 'boolean'],
        ]);

        $menu->update(['is_available' => (bool) $data['is_available']]);

        return back()->with(
            'success',
            $menu->name.($menu->is_available ? ' tersedia lagi.' : ' ditandai habis.')
        );
    }

    private function outletId(): int
    {
        $outletId = auth()->user()->outlet_id;

        abort_unless($outletId, 403);

        return (int) $outletId;
    }
}
