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

        match ($request->string('sort')->toString()) {
            'rating_desc' => $query->orderByDesc('rating_avg')->orderBy('outlet_id')->orderBy('name'),
            'rating_asc' => $query->orderByRaw('rating_avg IS NULL')->orderBy('rating_avg')->orderBy('outlet_id')->orderBy('name'),
            default => $query->orderBy('outlet_id')->orderBy('name'),
        };

        $menus = $query->paginate(9)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();
        $outlets = Outlet::orderBy('name')->get();

        return view('public.katalog', compact('menus', 'categories', 'outlets'));
    }

    // Detail menu publik
    // URL: GET /katalog/{menu}  (variabel: $menu)
    public function show(Menu $menu)
    {
        $menu->load(['category', 'outlet', 'promotions', 'reviews.user']);

        return view('public.menu-detail', compact('menu'));
    }
}
