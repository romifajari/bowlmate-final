@extends('layouts.customer')
@section('title', 'Dashboard')

@section('content')
  <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
    <div>
      <h1 class="page-title mb-0">Halo, {{ auth()->user()->name }}</h1>
      <p class="text-muted mb-0">Ringkasan pesanan dan masukamu.</p>
    </div>
    <a class="btn btn-primary btn-sm" href="{{ route('customer.outlets') }}">Pesan sekarang</a>
  </div>

  <div class="row g-3 mb-4">
    <div class="col-6 col-lg-3"><a class="stat stat--butter text-reset text-decoration-none" href="{{ route('customer.riwayat') }}"><i class="bi bi-hourglass-split"></i><div><div class="stat__num">{{ $activeOrders }}</div><div class="stat__label">Pesanan aktif</div></div></a></div>
    <div class="col-6 col-lg-3"><a class="stat stat--navy text-reset text-decoration-none" href="{{ route('customer.riwayat') }}"><i class="bi bi-check2-circle"></i><div><div class="stat__num">{{ $doneOrders }}</div><div class="stat__label">Pesanan selesai &middot; beri rating</div></div></a></div>
    <div class="col-6 col-lg-3"><a class="stat stat--rust text-reset text-decoration-none" href="{{ route('customer.riwayat') }}"><i class="bi bi-cash-stack"></i><div><div class="stat__num">Rp {{ number_format($totalPaid, 0, ',', '.') }}</div><div class="stat__label">Total dibayar</div></div></a></div>
    <div class="col-6 col-lg-3"><a class="stat stat--butter text-reset text-decoration-none" href="{{ route('customer.feedback.index') }}"><i class="bi bi-chat-left-text"></i><div><div class="stat__num">{{ $openFeedback }}</div><div class="stat__label">Masukan aktif</div></div></a></div>
  </div>

  <div class="panel">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h2 class="h5 mb-0">Pesanan terbaru</h2>
      <a class="small text-decoration-none" href="{{ route('customer.riwayat') }}">Lihat riwayat</a>
    </div>

    @if($recentOrders->isEmpty())
      <div class="empty-state"><i class="bi bi-receipt"></i>Belum ada pesanan.</div>
    @else
      <div class="vstack gap-2">
        @foreach($recentOrders as $order)
          <a class="summary-box d-flex flex-wrap justify-content-between align-items-center gap-2 text-decoration-none text-reset" href="{{ route('customer.pesanan', $order) }}">
            <div>
              <div class="fw-bold">Pesanan #{{ $order->id }}</div>
              <div class="small text-muted">Meja {{ optional($order->table)->table_number }} &middot; {{ $order->created_at->format('d M Y, H:i') }}</div>
            </div>
            <div class="text-end">
              <x-status-badge :status="$order->status" />
              <div class="fw-bold mt-1">Rp {{ number_format($order->total, 0, ',', '.') }}</div>
            </div>
          </a>
        @endforeach
      </div>
    @endif
  </div>
@endsection
