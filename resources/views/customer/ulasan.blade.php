@extends('layouts.customer')
@section('title', 'Rating & ulasan')

@section('content')
  <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
    <div>
      <h1 class="page-title mb-0">Rating &amp; ulasan</h1>
      <p class="text-muted mb-0">Beri nilai untuk menu dari pesanan yang sudah selesai.</p>
    </div>
    <a href="{{ route('customer.riwayat') }}" class="btn btn-outline-primary btn-sm">Riwayat pesanan</a>
  </div>

  @forelse($orders as $order)
    <div class="panel mb-3">
      <div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
        <div>
          <div class="fw-bold">Pesanan #{{ $order->id }}</div>
          <div class="small text-muted">
            {{ optional($order->outlet)->name }} &middot; Meja {{ optional($order->table)->table_number }} &middot;
            {{ $order->created_at->format('d M Y, H:i') }}
          </div>
        </div>
        <div class="text-end">
          <span class="fw-bold">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
        </div>
      </div>

      @foreach($order->items as $item)
        @php
          $review = $order->reviews->firstWhere('menu_id', $item->menu_id);
        @endphp
        <form method="POST" action="{{ route('customer.ulasan.simpan', $order) }}" class="border-top pt-3 mb-3">
          @csrf
          <input type="hidden" name="menu_id" value="{{ $item->menu_id }}">
          <div class="row g-2 align-items-end">
            <div class="col-md-4">
              <div class="fw-semibold">{{ optional($item->menu)->name }}</div>
              <div class="small text-muted">
                @if($review)Ratingmu: {{ $review->rating }}/5 &middot; {{ $review->updated_at->format('d M Y') }}@else Belum dinilai @endif
              </div>
            </div>
            <div class="col-md-2">
              <label class="form-label small mb-1" for="rating-{{ $order->id }}-{{ $item->menu_id }}">Rating</label>
              <select id="rating-{{ $order->id }}-{{ $item->menu_id }}" name="rating" class="form-select form-select-sm" required>
                @for($i = 5; $i >= 1; $i--)
                  <option value="{{ $i }}" {{ (int) old('rating', $review->rating ?? 5) === $i ? 'selected' : '' }}>{{ $i }} bintang</option>
                @endfor
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label small mb-1" for="comment-{{ $order->id }}-{{ $item->menu_id }}">Ulasan (opsional)</label>
              <input id="comment-{{ $order->id }}-{{ $item->menu_id }}" type="text" name="comment" value="{{ old('comment', $review->comment ?? '') }}" class="form-control form-control-sm" maxlength="1000">
            </div>
            <div class="col-md-2 d-grid">
              <button class="btn btn-sm btn-primary">{{ $review ? 'Perbarui' : 'Kirim' }}</button>
            </div>
          </div>
        </form>
      @endforeach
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
