@extends('layouts.staff')
@section('title', 'Pesanan masuk')

@section('content')
  <div class="d-flex justify-content-between align-items-end flex-wrap gap-2 mb-3">
    <div>
      <h1 class="page-title">Pesanan masuk</h1>
      <small class="text-muted"><span class="live-dot"></span>Diperbarui otomatis tiap 5 detik</small>
    </div>
  </div>

  <form method="GET" action="{{ route('staff.pesanan') }}" class="panel mb-3">
    <div class="row g-2 align-items-end">
      <div class="col-md-8">
        <label for="cari" class="form-label fw-semibold">Cari pesanan</label>
        <input id="cari" type="search" name="cari" value="{{ request('cari') }}" class="form-control" placeholder="Nomor pesanan, meja, atau nama pelanggan">
      </div>
      <div class="col-md-2 d-grid"><button class="btn btn-primary">Cari</button></div>
      <div class="col-md-2 d-grid"><a class="btn btn-outline-secondary" href="{{ route('staff.pesanan') }}">Reset</a></div>
    </div>
  </form>

  <div id="orders-live" data-url="{{ request()->fullUrl() }}">
    <div class="row g-3 mb-3">
      <div class="col-6 col-lg-3"><div class="stat stat--butter"><i class="bi bi-hourglass-split"></i><div><div class="stat__num">{{ $counts['pending'] ?? 0 }}</div><div class="stat__label">Menunggu</div></div></div></div>
      <div class="col-6 col-lg-3"><div class="stat stat--rust"><i class="bi bi-fire"></i><div><div class="stat__num">{{ ($counts['confirmed'] ?? 0) + ($counts['processing'] ?? 0) }}</div><div class="stat__label">Dibuat</div></div></div></div>
      <div class="col-6 col-lg-3"><div class="stat stat--navy"><i class="bi bi-bell"></i><div><div class="stat__num">{{ $counts['ready'] ?? 0 }}</div><div class="stat__label">Siap diantar</div></div></div></div>
      <div class="col-6 col-lg-3"><a class="stat stat--butter text-reset text-decoration-none" href="{{ route('staff.pesanan.selesai') }}"><i class="bi bi-check2-circle"></i><div><div class="stat__num">{{ $doneCount }}</div><div class="stat__label">Pesanan selesai</div></div></a></div>
    </div>
    <div class="panel">
      @include('staff.pesanan._table', ['orders' => $orders, 'showAction' => true, 'emptyText' => 'Belum ada pesanan masuk. Pesanan baru akan muncul di sini.'])
    </div>
    <div class="mt-3">{{ $orders->links('pagination::bootstrap-5') }}</div>
  </div>
@endsection

@push('scripts')
  <script src="{{ asset('js/staff-orders.js') }}"></script>
@endpush
