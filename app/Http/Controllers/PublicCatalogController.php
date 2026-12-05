<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Menu;
use App\Models\Outlet;
use Illuminate\Http\Request;

class PublicCatalogController extends Controller
{
    // Katalog menu publik + pencarian dan filter
    // URL: GET /katalog  (variabel: $menus, $categories, $outlets)
    public function index(Request $request)
    {
        $query = Menu::with(['category', 'outlet', 'promotions']);

        if ($request->filled('cari')) {
            $query->whereRaw('LOWER(menus.name) LIKE ?', ['%'.mb_strtolower($request->cari).'%']);
        }

        if ($request->filled('kategori')) {
            $query->where('category_id', $request->kategori);
        }

        if ($request->filled('outlet')) {
            $query->where('outlet_id', $request->outlet);
        }

        $menus = $query->orderBy('outlet_id')->orderBy('name')
            ->paginate(9)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();
        $outlets = Outlet::orderBy('name')->get();

        return view('public.katalog', compact('menus', 'categories', 'outlets'));
    }

    // Detail menu publik
    // URL: GET /katalog/{menu}  (variabel: $menu)
    public function show(Menu $menu)
    {
        $menu->load(['category', 'outlet', 'promotions']);

        return view('public.menu-detail', compact('menu'));
    }
}
