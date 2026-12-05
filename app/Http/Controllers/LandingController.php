<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Outlet;

class LandingController extends Controller
{
    // Halaman landing publik
    // URL: GET /  (variabel: $featured, $outlets)
    public function index()
    {
        $featured = Menu::with(['category', 'outlet', 'promotions'])
            ->where('is_available', true)
            ->where('stock', '>', 0)
            ->orderBy('id')
            ->take(6)
            ->get();

        $outlets = Outlet::withCount(['tables', 'reviews'])->withAvg('reviews', 'rating')->orderBy('name')->get();

        return view('public.landing', compact('featured', 'outlets'));
    }
}
