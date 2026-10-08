<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Http\Requests\CategoryRequest;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // Daftar kategori + pencarian
    // URL: GET /staff/kategori  (variabel: $categories)
    public function index(Request $request)
    {
        $query = Category::withCount('menus');

        if ($request->filled('cari')) {
            $query->where('name', 'like', '%'.$request->cari.'%');
        }

        $categories = $query->orderBy('name')->paginate(10)->withQueryString();

        return view('staff.kategori.index', compact('categories'));
    }

    // Form tambah kategori
    // URL: GET /staff/kategori/create
    public function create()
    {
        return view('staff.kategori.create');
    }

    // Simpan kategori baru
    // URL: POST /staff/kategori
    public function store(CategoryRequest $request)
    {
        Category::create($request->validated());

        return redirect()->route('staff.kategori.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    // Form ubah kategori
    // URL: GET /staff/kategori/{category}/edit  (variabel: $category)
    public function edit(Category $category)
    {
        return view('staff.kategori.edit', compact('category'));
    }

    // Simpan perubahan kategori
    // URL: PUT /staff/kategori/{category}
    public function update(CategoryRequest $request, Category $category)
    {
        $category->update($request->validated());

        return redirect()->route('staff.kategori.index')
            ->with('success', 'Kategori berhasil diubah.');
    }

    // Hapus kategori jika belum dipakai menu
    // URL: DELETE /staff/kategori/{category}
    public function destroy(Category $category)
    {
        if ($category->menus()->exists()) {
            return back()->with('error', 'Kategori masih dipakai oleh menu, jadi belum bisa dihapus.');
        }

        $category->delete();

        return redirect()->route('staff.kategori.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}
