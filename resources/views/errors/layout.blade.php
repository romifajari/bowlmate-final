<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'Terjadi kesalahan') - BowlMate</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="{{ asset('css/style.css') }}" rel="stylesheet">
  <link rel="icon" type="image/png" href="{{ asset('images/logo/logo-bowlmate.png') }}">
</head>
<body class="d-flex align-items-center justify-content-center" style="min-height:100vh">
  <div class="text-center p-4" style="max-width:560px">
    <a href="{{ url('/') }}" aria-label="BowlMate">
      <img src="{{ asset('images/logo/logo-bowlmate.png') }}" alt="BowlMate" style="height:56px">
    </a>

    <div class="display-3 fw-bold mt-4" style="color:var(--bm-rust)">@yield('code')</div>
    <h1 class="h4 mt-2">@yield('title')</h1>
    <p class="text-muted mb-0">@yield('message')</p>

    <div class="d-flex flex-wrap gap-2 justify-content-center mt-4">
      <a href="{{ url('/') }}" class="btn btn-primary">Kembali ke menu utama</a>
      <a href="{{ url('/dashboard') }}" class="btn btn-outline-primary">Dashboard</a>
    </div>
  </div>
</body>
</html>
