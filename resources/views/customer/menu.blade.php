{{-- GET /menu?kategori=1&cari=katsu  |  variabel: $menus, $categories --}}
@extends('layouts.customer')
@section('title', 'Menu')

@section('content')
  <div class="hero hero--sm gingham mb-3">
    <div class="hero__card">
      <div>
        <h1 class="page-title mb-1">Mau makan apa hari ini?</h1>
        <p class="text-muted mb-0">Pilih rice bowl, tambahan, dan minumanmu.</p>
      </div>
    </div>
  </div>

  <form method="GET" action="{{ url('/menu') }}" class="mb-3">
    @if(request('kategori'))<input type="hidden" name="kategori" value="{{ request('kategori') }}">@endif
    <div class="input-group">
      <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
      <input type="search" name="cari" value="{{ request('cari') }}" class="form-control" placeholder="Cari menu, misalnya katsu" data-autosearch>
    </div>
  </form>

  <div class="cat-pills mb-3">
    <a href="{{ url('/menu') . (request('cari') ? '?cari='.urlencode(request('cari')) : '') }}" class="cat-pill {{ request('kategori') ? '' : 'active' }}">Semua</a>
    @foreach($categories as $category)
      <a href="{{ url('/menu?kategori='.$category->id) . (request('cari') ? '&cari='.urlencode(request('cari')) : '') }}"
         class="cat-pill {{ (string) request('kategori') === (string) $category->id ? 'active' : '' }}">{{ $category->name }}</a>
    @endforeach
  </div>

  <form method="GET" action="{{ url('/menu') }}" class="d-flex justify-content-end mb-3">
    @foreach(['kategori', 'cari'] as $key)
      @if(request($key))<input type="hidden" name="{{ $key }}" value="{{ request($key) }}">@endif
    @endforeach
    <label for="sort" class="me-2 small text-muted align-self-center">Urutkan</label>
    <select id="sort" name="sort" class="form-select form-select-sm w-auto" onchange="this.form.submit()">
      <option value="">Nama menu</option>
      <option value="rating_desc" {{ request('sort') === 'rating_desc' ? 'selected' : '' }}>Rating tertinggi</option>
      <option value="rating_asc" {{ request('sort') === 'rating_asc' ? 'selected' : '' }}>Rating terendah</option>
    </select>
  </form>

  <div class="row g-3 gx-3">
    @forelse($menus as $menu)
      <div class="col-6 col-md-4 col-lg-3"><x-menu-card :menu="$menu" /></div>
    @empty
      <div class="empty-state">
        <i class="bi bi-search"></i>
        Tidak ada menu yang cocok{{ request('cari') ? ' dengan "'.e(request('cari')).'"' : '' }}.<br>
        <a href="{{ url('/menu') }}">Tampilkan semua menu</a>
      </div>
    @endforelse
  </div>

  @php
    $cartItems = collect(session('cart', []));
    $cartQty = $cartItems->sum(fn ($i) => is_array($i) ? ($i['quantity'] ?? 1) : (int) $i);
    $cartSum = $cartItems->sum(fn ($i) => is_array($i) ? (($i['price'] ?? 0) * ($i['quantity'] ?? 1)) : 0);
  @endphp
  <div id="cart-bar-slot">
    @include('customer._cart_bar', ['cartQty' => $cartQty, 'cartSum' => $cartSum])
  </div>

  <div class="mt-4">{{ $menus->links('pagination::bootstrap-5') }}</div>
@endsection
