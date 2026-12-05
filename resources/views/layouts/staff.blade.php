<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'Pengelola') - BowlMate</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700;800&family=Zen+Maru+Gothic:wght@500;700;900&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="{{ asset('css/style.css') }}" rel="stylesheet">
  <link rel="icon" type="image/png" href="{{ asset('images/logo/logo-bowlmate.png') }}">
  @stack('head')
</head>
<body>
@php
  $outletName = optional(auth()->user()->outlet)->name;
  $links = [
    ['/dashboard',             'dashboard',             'bi-speedometer2',   'Dashboard'],
    ['/staff/pesanan',         'staff/pesanan',         'bi-inboxes',        'Pesanan masuk'],
    ['/staff/pesanan-selesai', 'staff/pesanan-selesai', 'bi-check2-circle',  'Pesanan selesai'],
    ['/staff/menu',            'staff/menu*',           'bi-egg-fried',      'Menu'],
    ['/staff/promo',           'staff/promo*',          'bi-megaphone',      'Promo'],
    ['/staff/kategori',        'staff/kategori*',       'bi-tags',           'Kategori'],
    ['/staff/meja',            'staff/meja*',           'bi-grid-3x3-gap',   'Meja'],
    ['/staff/stock-in',        'staff/stock-in*',       'bi-box-seam',       'Stok masuk'],
    ['/staff/masukan',         'staff/masukan*',        'bi-chat-left-text', 'Masukan'],
    ['/staff/laporan',         'staff/laporan*',        'bi-graph-up',       'Laporan'],
    ['/staff/pendapatan',      'staff/pendapatan*',     'bi-cash-coin',      'Pendapatan'],
    ['/staff/transaksi',       'staff/transaksi*',      'bi-cash-coin',      'Transaksi'],
    ['/staff/outlet',          'staff/outlet*',         'bi-shop',           'Info outlet'],
  ];
@endphp

<div class="staff-shell">
  <aside class="staff-side staff-side--fixed">@include('layouts._staff-sidebar')</aside>

  <div class="staff-topbar">
    <button class="btn btn-sm btn-outline-light" data-bs-toggle="offcanvas" data-bs-target="#staffMenu" aria-label="Buka menu"><i class="bi bi-list"></i></button>
    <span class="brand-chip"><img src="{{ asset('images/logo/logo-bowlmate.png') }}" alt="BowlMate" class="brand-logo"></span><strong class="text-white">Pengelola</strong>
  </div>
  <div class="offcanvas offcanvas-start staff-side" tabindex="-1" id="staffMenu" style="width:260px">
    <div class="offcanvas-body d-flex flex-column p-0">
      @include('layouts._staff-sidebar')
    </div>
  </div>

  <main class="staff-content">
    <x-flash-alert />
    @yield('content')
  </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/app.js') }}"></script>
@stack('scripts')
</body>
</html>
