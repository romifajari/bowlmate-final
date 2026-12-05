@extends('layouts.staff')
@section('title', 'Kelola menu')

@section('content')
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <div>
      <h1 class="page-title mb-0">Menu</h1>
      <p class="text-muted mb-0">{{ optional(auth()->user()->outlet)->name }}</p>
    </div>
    <a href="{{ route('staff.menu.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah menu</a>
  </div>

  <form method="GET" action="{{ route('staff.menu.index') }}" class="panel mb-3">
    <div class="row g-2 align-items-end">
      <div class="col-md-4">
        <label for="cari" class="form-label fw-semibold">Cari menu</label>
        <input id="cari" type="search" name="cari" value="{{ request('cari') }}" class="form-control" placeholder="Nama menu">
      </div>
      <div class="col-md-3">
        <label for="kategori" class="form-label fw-semibold">Kategori</label>
        <select id="kategori" name="kategori" class="form-select">
          <option value="">Semua kategori</option>
          @foreach($categories as $category)
            <option value="{{ $category->id }}" {{ (string) request('kategori') === (string) $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-2">
        <label for="stok" class="form-label fw-semibold">Stok</label>
        <select id="stok" name="stok" class="form-select">
          <option value="">Semua</option>
          <option value="menipis" {{ request('stok') === 'menipis' ? 'selected' : '' }}>Menipis (1&ndash;5)</option>
          <option value="habis" {{ request('stok') === 'habis' ? 'selected' : '' }}>Habis</option>
        </select>
      </div>
      <div class="col-md-2 d-grid"><button class="btn btn-primary">Cari</button></div>
      <div class="col-md-1 d-grid"><a class="btn btn-outline-secondary" href="{{ route('staff.menu.index') }}">Reset</a></div>
    </div>
  </form>

  <div class="panel">
    @if($menus->isEmpty())
      <div class="empty-state"><i class="bi bi-egg-fried"></i>Belum ada menu. Tambahkan menu pertamamu.</div>
    @else
      <div class="table-responsive">
        <table class="table mb-0">
          <thead><tr><th></th><th>Nama</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Rating</th><th>Ketersediaan</th><th class="text-end">Aksi</th></tr></thead>
          <tbody>
            @foreach($menus as $menu)
              <tr>
                <td><x-menu-image :image="$menu->image" :name="$menu->name" class="thumb" /></td>
                <td class="fw-semibold">{{ $menu->name }}</td>
                <td>{{ optional($menu->category)->name }}</td>
                <td>Rp {{ number_format($menu->price, 0, ',', '.') }}</td>
                <td>{{ $menu->stock }}</td>
                <td><x-rating-stars :avg="$menu->rating_avg" :count="$menu->rating_count" /></td>
                <td>
                  @if($menu->stock < 1)
                    <span class="badge text-bg-secondary">Habis</span>
                  @else
                    <form method="POST" action="{{ route('staff.menu.ketersediaan', $menu) }}">
                      @csrf @method('PATCH')
                      <input type="hidden" name="is_available" value="{{ $menu->is_available ? 0 : 1 }}">
                      <button class="btn btn-sm {{ $menu->is_available ? 'btn-primary' : 'btn-outline-secondary' }}" title="Klik untuk mengubah">
                        {{ $menu->is_available ? 'Tersedia' : 'Habis' }}
                      </button>
                    </form>
                  @endif
                </td>
                <td class="text-end text-nowrap">
                  <a href="{{ route('staff.menu.edit', $menu) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                  <form method="POST" action="{{ route('staff.menu.destroy', $menu) }}" class="d-inline" data-confirm="Hapus menu {{ $menu->name }}?">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger">Hapus</button>
                  </form>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @endif
  </div>

  <div class="mt-3">{{ $menus->links('pagination::bootstrap-5') }}</div>
@endsection
