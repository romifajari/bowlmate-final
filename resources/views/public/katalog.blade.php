@extends('layouts.public')
@section('title', 'Katalog menu')

@section('content')
  <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
    <div>
      <h1 class="page-title">Katalog menu</h1>
      <p class="text-muted mb-0">Lihat menu dari semua outlet. Masuk untuk mulai memesan.</p>
    </div>
  </div>

  <form method="GET" action="{{ route('public.katalog') }}" class="panel mb-4">
    <div class="row g-2 align-items-end">
      <div class="col-md-5">
        <label for="cari" class="form-label fw-semibold">Cari menu</label>
        <input id="cari" type="search" name="cari" value="{{ request('cari') }}" class="form-control" placeholder="Contoh: katsu">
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
      <div class="col-md-3">
        <label for="outlet" class="form-label fw-semibold">Outlet</label>
        <select id="outlet" name="outlet" class="form-select">
          <option value="">Semua outlet</option>
          @foreach($outlets as $outlet)
            <option value="{{ $outlet->id }}" {{ (string) request('outlet') === (string) $outlet->id ? 'selected' : '' }}>{{ $outlet->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-3">
        <label for="sort" class="form-label fw-semibold">Urutkan</label>
        <select id="sort" name="sort" class="form-select">
          <option value="">Nama menu</option>
          <option value="rating_desc" {{ request('sort') === 'rating_desc' ? 'selected' : '' }}>Rating tertinggi</option>
          <option value="rating_asc" {{ request('sort') === 'rating_asc' ? 'selected' : '' }}>Rating terendah</option>
        </select>
      </div>
      <div class="col-md-1 d-grid">
        <button class="btn btn-primary">Cari</button>
      </div>
    </div>
  </form>

  @if($menus->isEmpty())
    <div class="panel empty-state"><i class="bi bi-search"></i>Menu tidak ditemukan. Coba kata kunci atau filter lain.</div>
  @else
    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4">
      @foreach($menus as $menu)
        <div class="col"><x-public-menu-card :menu="$menu" /></div>
      @endforeach
    </div>
    <div class="mt-4">{{ $menus->links('pagination::bootstrap-5') }}</div>
  @endif
@endsection
