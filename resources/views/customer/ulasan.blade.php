@extends('layouts.customer')
@section('title', 'Rating & ulasan')

@section('content')
  <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
    <div>
      <h1 class="page-title mb-0">Rating &amp; ulasan</h1>
      <p class="text-muted mb-0">Pilih pesanan selesai untuk menilai menunya.</p>
    </div>
    <a href="{{ route('customer.riwayat') }}" class="btn btn-outline-primary btn-sm">Riwayat pesanan</a>
  </div>

  @forelse($orders as $order)
    <div class="summary-box d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
      <div>
        <div class="fw-bold">Pesanan #{{ $order->id }}</div>
        <div class="text-muted small">
          {{ optional($order->outlet)->name }} &middot; Meja {{ optional($order->table)->table_number }} &middot;
          {{ $order->created_at->format('d M Y, H:i') }}
        </div>
      </div>
      <div class="text-end">
        <div class="small text-muted mb-1">{{ $order->reviews_count }}/{{ $order->items_count }} menu dinilai</div>
        <a class="btn btn-sm btn-primary" href="{{ route('customer.ulasan.pesanan', $order) }}">
          {{ $order->reviews_count >= $order->items_count ? 'Lihat rating' : 'Beri rating' }}
        </a>
      </div>
    </div>
  @empty
    <div class="panel empty-state">
      <i class="bi bi-star"></i>
      Belum ada pesanan selesai yang bisa dinilai.<br>
      <a href="{{ url('/outlets') }}" class="btn btn-primary mt-3">Mulai pesan</a>
    </div>
  @endforelse

  <div class="mt-3">{{ $orders->links('pagination::bootstrap-5') }}</div>
@endsection
