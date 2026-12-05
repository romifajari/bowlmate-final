<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    // Daftar menu outlet + filter kategori + pencarian
    // URL: GET /menu?kategori=1&cari=katsu  (variabel: $menus, $categories)
    public function index(Request $request)
    {
        $outletId = session('outlet_id');

        if (! $outletId) {
            return redirect()->route('customer.outlets')
                ->with('error', 'Pilih outlet dulu sebelum melihat menu.');
        }

        $categories = Category::orderBy('name')->get();

        $query = Menu::with(['category', 'promotions'])->where('outlet_id', $outletId);

        if ($request->filled('kategori')) {
            $query->where('category_id', $request->kategori);
        }

        if ($request->filled('cari')) {
            $query->whereRaw('LOWER(menus.name) LIKE ?', ['%'.mb_strtolower($request->cari).'%']);
        }

        match ($request->string('sort')->toString()) {
            'rating_desc' => $query->orderByDesc('rating_avg')->orderBy('name'),
            'rating_asc' => $query->orderByRaw('rating_avg IS NULL')->orderBy('rating_avg')->orderBy('name'),
            default => $query->orderBy('name'),
        };

        $menus = $query->paginate(12)->withQueryString();

        return view('customer.menu', compact('menus', 'categories'));
    }

    // Detail satu menu dari outlet yang dipilih
    // URL: GET /menu/{id}  (variabel: $menu)
    public function show($id)
    {
        $outletId = session('outlet_id');

        if (! $outletId) {
            return redirect()->route('customer.outlets')
                ->with('error', 'Pilih outlet dulu sebelum melihat menu.');
        }

        $menu = Menu::with(['category', 'promotions', 'reviews.user'])
            ->where('outlet_id', $outletId)
            ->findOrFail($id);

        return view('customer.detail-menu', compact('menu'));
    }
}
