@extends('layouts.staff')
@section('title', 'Pesanan #'.$order->id)

@section('content')
  @php
    $statusLabels = [
      'pending' => 'Menunggu konfirmasi',
      'confirmed' => 'Dikonfirmasi',
      'processing' => 'Sedang dibuat',
      'ready' => 'Siap diantar',
      'done' => 'Selesai',
    ];
  @endphp
  <a href="{{ route('staff.pesanan') }}" class="text-decoration-none small"><i class="bi bi-chevron-left"></i> Kembali ke daftar</a>
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-2 mb-3">
    <h1 class="page-title mb-0">Pesanan #{{ $order->id }}</h1>
    <div class="d-flex align-items-center gap-2">
      <x-status-badge :status="$order->status" />
      <x-order-action :order="$order" />
    </div>
  </div>

  <div class="row g-3">
    <div class="col-lg-7">
      <div class="panel mb-3">
        <h2 class="h5 mb-3">Item pesanan</h2>
        <div class="table-responsive">
          <table class="table mb-0">
            <thead><tr><th>Menu</th><th class="text-center">Jumlah</th><th class="text-end">Harga</th><th class="text-end">Diskon</th><th class="text-end">Subtotal</th></tr></thead>
            <tbody>
              @foreach($order->items as $item)
                <tr>
                  <td>{{ optional($item->menu)->name }}</td>
                  <td class="text-center">{{ $item->quantity }}</td>
                  <td class="text-end">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                  <td class="text-end">{{ $item->discount > 0 ? '-Rp '.number_format($item->discount, 0, ',', '.') : '-' }}</td>
                  <td class="text-end">Rp {{ number_format($item->price * $item->quantity - $item->discount, 0, ',', '.') }}</td>
                </tr>
              @endforeach
            </tbody>
            <tfoot>
              @if($order->discount > 0)
                <tr><th colspan="4" class="text-end text-muted">Subtotal</th><th class="text-end">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</th></tr>
                <tr><th colspan="4" class="text-end text-success">Diskon promo</th><th class="text-end text-success">-Rp {{ number_format($order->discount, 0, ',', '.') }}</th></tr>
              @endif
              <tr><th colspan="4" class="text-end">Total</th><th class="text-end">Rp {{ number_format($order->total, 0, ',', '.') }}</th></tr>
            </tfoot>
          </table>
        </div>
      </div>

      <div class="panel">
        <h2 class="h5 mb-3">Riwayat status</h2>
        @if($order->statusLogs->isEmpty())
          <p class="text-muted mb-0">Belum ada riwayat status.</p>
        @else
          <ol class="list-group">
            @foreach($order->statusLogs->sortBy('created_at') as $log)
              <li class="list-group-item">
                <div class="d-flex align-items-start gap-2">
                  <span class="fw-bold text-muted">{{ $loop->iteration }}.</span>
                  <div class="grow">
                    <div class="fw-semibold">{{ $statusLabels[$log->to_status] ?? $log->to_status }}</div>
                    <div class="small text-muted">{{ optional($log->user)->name }} &middot; {{ $log->created_at->format('d M Y, H:i') }}</div>
                  </div>
                  <span class="small text-muted text-end">{{ $log->from_status ? ($statusLabels[$log->from_status] ?? $log->from_status).' ke '.($statusLabels[$log->to_status] ?? $log->to_status) : 'Pesanan dibuat' }}</span>
                </div>
              </li>
            @endforeach
          </ol>
        @endif
      </div>
    </div>

    <div class="col-lg-5">
      <div class="panel mb-3">
        <h2 class="h5 mb-3">Info pesanan</h2>
        <dl class="row mb-0">
          <dt class="col-5 text-muted fw-normal">Pelanggan</dt><dd class="col-7">{{ optional($order->user)->name }}</dd>
          <dt class="col-5 text-muted fw-normal">Telepon</dt><dd class="col-7">{{ optional($order->user)->phone ?: '-' }}</dd>
          <dt class="col-5 text-muted fw-normal">Outlet</dt><dd class="col-7">{{ optional($order->outlet)->name }}</dd>
          <dt class="col-5 text-muted fw-normal">Meja</dt><dd class="col-7">{{ optional($order->table)->table_number }} &middot; {{ $order->seats }} kursi</dd>
          <dt class="col-5 text-muted fw-normal">Masuk</dt><dd class="col-7">{{ $order->created_at->format('d M Y, H:i') }}</dd>
        </dl>
      </div>

      <div class="panel">
        <h2 class="h5 mb-3">Pembayaran</h2>
        @if($order->payment)
          <p class="mb-2">Metode: <strong>{{ $order->payment->method === 'qris' ? 'QRIS' : 'Tunai' }}</strong></p>
          <p class="mb-2">Status: <x-pay-badge :status="$order->payment->status" /></p>
          <p class="small text-muted">Dikonfirmasi oleh: {{ optional($order->payment->confirmedBy)->name ?: '-' }}</p>
          @if($order->payment->status !== 'paid')
            <form method="POST" action="{{ route('staff.transaksi.konfirmasi', $order->payment) }}">
              @csrf @method('PATCH')
              <button class="btn btn-primary">Konfirmasi pembayaran</button>
            </form>
          @endif
        @else
          <p class="text-muted mb-0">Belum ada data pembayaran.</p>
        @endif
      </div>
    </div>
  </div>
@endsection
