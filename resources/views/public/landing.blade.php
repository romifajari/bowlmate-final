@extends('layouts.public')
@section('title', 'Pesan rice bowl dari meja')

@section('content')
  <section class="hero gingham mb-4">
    <div class="hero__card flex-wrap flex-md-nowrap gap-3">
      <div class="flex-grow-1">
        <span class="hero__tag">Rice bowl &amp; dine-in</span>
        <h1 class="hero__title mt-3">Lapar? Pesan dari mejamu, tanpa antre.</h1>
        <p class="text-muted mb-3">Pilih menu, pesan, lalu tunggu pesanan diantar ke meja. Bisa juga lihat dulu menunya tanpa akun.</p>
        <div class="d-flex flex-wrap gap-2">
          <a class="btn btn-primary" href="{{ route('public.katalog') }}">Lihat menu</a>
          @auth
            <a class="btn btn-outline-primary" href="{{ auth()->user()->isStaff() ? route('dashboard') : route('customer.outlets') }}">{{ auth()->user()->isStaff() ? 'Buka dashboard' : 'Pesan sekarang' }}</a>
          @else
            <a class="btn btn-outline-primary" href="{{ route('login') }}">Masuk</a>
          @endauth
        </div>
      </div>
      <div class="hero__photos">
        @foreach($featured->take(3) as $index => $menu)
          <x-menu-image :image="$menu->image" :name="$menu->name" class="hero__photo hero__photo--{{ $index + 1 }}" />
        @endforeach
        @if($featured->isEmpty())
          <x-menu-image class="hero__photo hero__photo--1" />
          <x-menu-image class="hero__photo hero__photo--2" />
          <x-menu-image class="hero__photo hero__photo--3" />
        @endif
      </div>
    </div>
  </section>

  <section class="mb-5">
    <div class="d-flex justify-content-between align-items-end gap-2 mb-3">
      <div>
        <h2 class="h4 mb-0">Menu favorit</h2>
        <p class="text-muted mb-0">Pilihan rice bowl dan camilan yang sering dipesan.</p>
      </div>
      <a class="small text-decoration-none" href="{{ route('public.katalog') }}">Semua menu</a>
    </div>

    @if($featured->isEmpty())
      <div class="panel empty-state"><i class="bi bi-egg-fried"></i>Menu belum tersedia.</div>
    @else
      <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4">
        @foreach($featured as $menu)
          <div class="col"><x-public-menu-card :menu="$menu" /></div>
        @endforeach
      </div>
    @endif
  </section>

  <section id="outlet" class="mb-5">
    <h2 class="h4 mb-1">Outlet kami</h2>
    <p class="text-muted mb-3">Tiga outlet BowlMate siap melayani pesanan dine-in.</p>

    @if($outlets->isEmpty())
      <div class="panel empty-state"><i class="bi bi-shop"></i>Belum ada outlet.</div>
    @else
      <div class="row g-3">
        @foreach($outlets as $outlet)
          <div class="col-md-4">
            <div class="outlet-card h-100">
              <h3 class="h5">{{ $outlet->name }}</h3>
              <p class="mb-1"><i class="bi bi-geo-alt text-muted"></i> {{ $outlet->address }}</p>
              <p class="mb-1"><i class="bi bi-clock text-muted"></i> {{ $outlet->open_hours ?: 'Jam buka menyusul' }}</p>
              <p class="mb-2"><i class="bi bi-telephone text-muted"></i> {{ $outlet->phone ?: 'Nomor belum tersedia' }}</p>
              <p class="mb-2"><x-rating-stars :avg="$outlet->reviews_avg_rating" :count="$outlet->reviews_count" /></p>
              <span class="bm-badge bm-status-ready">{{ $outlet->tables_count }} meja</span>
            </div>
          </div>
        @endforeach
      </div>
    @endif
  </section>

  <section id="cara" class="mb-5">
    <h2 class="h4 mb-1">Cara pesan</h2>
    <p class="text-muted mb-3">Tiga langkah, pesanan langsung masuk ke pengelola outlet.</p>
    <div class="row g-3">
      <div class="col-md-4"><div class="panel h-100"><div class="stat__num text-primary">1</div><h3 class="h6 mt-2">Pilih outlet dan meja</h3><p class="text-muted mb-0">Pindai QR di meja atau pilih meja dari daftar outlet.</p></div></div>
      <div class="col-md-4"><div class="panel h-100"><div class="stat__num text-primary">2</div><h3 class="h6 mt-2">Pilih menu</h3><p class="text-muted mb-0">Masukkan menu ke keranjang, lalu periksa jumlah dan totalnya.</p></div></div>
      <div class="col-md-4"><div class="panel h-100"><div class="stat__num text-primary">3</div><h3 class="h6 mt-2">Bayar dan tunggu</h3><p class="text-muted mb-0">Pilih QRIS atau tunai. Pengelola akan mengonfirmasi pesananmu.</p></div></div>
    </div>
  </section>
@endsection
