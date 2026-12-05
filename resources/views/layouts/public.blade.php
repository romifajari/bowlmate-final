<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'BowlMate') - BowlMate</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700;800&family=Zen+Maru+Gothic:wght@500;700;900&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="{{ asset('css/style.css') }}" rel="stylesheet">
  <link rel="icon" type="image/png" href="{{ asset('images/logo/logo-bowlmate.png') }}">
</head>
<body>
<nav class="navbar navbar-expand-md bm-nav sticky-top">
  <div class="container">
    <a class="brand" href="{{ route('landing') }}" aria-label="BowlMate"><img src="{{ asset('images/logo/logo-bowlmate.png') }}" alt="BowlMate" class="brand-logo"></a>

    @guest
      <div class="d-none d-md-flex align-items-center ms-4 me-auto gap-2">
        <a class="nav-link {{ request()->routeIs('public.katalog*') ? 'active' : '' }}" href="{{ route('public.katalog') }}">Menu</a>
        <a class="nav-link" href="{{ route('landing') }}#outlet">Outlet</a>
        <a class="nav-link" href="{{ route('landing') }}#cara">Cara pesan</a>
      </div>
    @endguest

    <div class="d-flex align-items-center gap-2 ms-auto">
      @auth
        <a class="btn btn-sm btn-primary" href="{{ route('dashboard') }}">Dashboard</a>
        <form method="POST" action="{{ route('logout') }}">@csrf
          <button class="btn btn-sm btn-outline-secondary">Keluar</button>
        </form>
      @else
        <a class="btn btn-sm btn-outline-primary" href="{{ route('login') }}">Masuk</a>
        <a class="btn btn-sm btn-primary" href="{{ route('register') }}">Daftar</a>
      @endauth
    </div>
  </div>
</nav>

<main class="container bm-main">
  <x-flash-alert />
  @yield('content')
</main>

<footer class="text-center text-muted small pb-5">
  &copy; {{ date('Y') }} BowlMate. Rice bowl untuk teman makanmu.
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
