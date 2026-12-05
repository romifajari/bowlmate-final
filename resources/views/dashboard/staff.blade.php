@extends('layouts.staff')
@section('title', 'Dashboard')

@section('content')
  <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
    <div>
      <h1 class="page-title mb-0">Dashboard pengelola</h1>
      <p class="text-muted mb-0">{{ optional(auth()->user()->outlet)->name }}</p>
    </div>
    <a class="btn btn-outline-primary btn-sm" href="{{ route('staff.laporan') }}">Buka laporan</a>
  </div>

  <div class="row g-3 mb-4">
    <div class="col-6 col-xl-3"><a class="stat stat--butter text-reset text-decoration-none" href="{{ route('staff.pesanan') }}"><i class="bi bi-receipt"></i><div><div class="stat__num">{{ $todayOrders }}</div><div class="stat__label">Pesanan hari ini</div></div></a></div>
    <div class="col-6 col-xl-3"><a class="stat stat--rust text-reset text-decoration-none" href="{{ route('staff.pendapatan') }}"><i class="bi bi-cash-stack"></i><div><div class="stat__num">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</div><div class="stat__label">Pendapatan lunas &middot; rincian</div></div></a></div>
    <div class="col-6 col-xl-3"><a class="stat stat--navy text-reset text-decoration-none" href="{{ route('staff.menu.index', ['stok' => 'menipis']) }}"><i class="bi bi-box-seam"></i><div><div class="stat__num">{{ $lowStock }}</div><div class="stat__label">Stok menipis (1&ndash;5) &middot; total {{ $totalStock }} porsi</div></div></a></div>
    <div class="col-6 col-xl-3"><a class="stat stat--navy text-reset text-decoration-none" href="{{ route('staff.menu.index', ['stok' => 'habis']) }}"><i class="bi bi-exclamation-octagon"></i><div><div class="stat__num">{{ $outOfStock }}</div><div class="stat__label">Menu habis</div></div></a></div>
    <div class="col-6 col-xl-3"><a class="stat stat--butter text-reset text-decoration-none" href="{{ route('staff.feedback.index', ['type' => 'positive']) }}"><i class="bi bi-emoji-smile"></i><div><div class="stat__num">{{ $positiveFeedback }}</div><div class="stat__label">Masukan positif ({{ $openFeedback }} aktif)</div></div></a></div>
    <div class="col-6 col-xl-3"><a class="stat stat--butter text-reset text-decoration-none" href="{{ route('staff.feedback.index', ['type' => 'negative']) }}"><i class="bi bi-emoji-frown"></i><div><div class="stat__num">{{ $negativeFeedback }}</div><div class="stat__label">Masukan negatif</div></div></a></div>
  </div>

  <div class="panel">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h2 class="h5 mb-0">Pesanan aktif terbaru</h2>
      <a class="small text-decoration-none" href="{{ route('staff.pesanan') }}">Lihat semua</a>
    </div>

    @if($recentOrders->isEmpty())
      <div class="empty-state"><i class="bi bi-inbox"></i>Belum ada pesanan aktif.</div>
    @else
      <div class="table-responsive">
        <table class="table mb-0">
          <thead><tr><th>#</th><th>Meja</th><th>Pelanggan</th><th>Total</th><th>Bayar</th><th>Status</th><th></th></tr></thead>
          <tbody>
            @foreach($recentOrders as $order)
              <tr>
                <td class="fw-bold">#{{ $order->id }}</td>
                <td>{{ optional($order->table)->table_number }}</td>
                <td>{{ optional($order->user)->name }}</td>
                <td>Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                <td>@if($order->payment)<x-pay-badge :status="$order->payment->status" />@endif</td>
                <td><x-status-badge :status="$order->status" /></td>
                <td class="text-end"><a class="btn btn-sm btn-outline-primary" href="{{ route('staff.pesanan.detail', $order) }}">Detail</a></td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @endif
  </div>
@endsection
