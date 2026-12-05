@extends('layouts.customer')
@section('title', 'Beri rating')

@section('content')
  <a href="{{ route('customer.riwayat') }}" class="text-decoration-none small"><i class="bi bi-chevron-left"></i> Riwayat pesanan</a>
  <h1 class="page-title mt-2 mb-1">Beri rating</h1>
  <p class="text-muted mb-4">
    Pesanan #{{ $order->id }} &middot; {{ optional($order->outlet)->name }} &middot;
    Meja {{ optional($order->table)->table_number }} &middot; {{ $order->created_at->format('d M Y, H:i') }}
  </p>

  @forelse($items as $item)
    @php
      $review = $reviews->get($item->menu_id);
    @endphp
    <div class="panel mb-3" style="max-width:640px">
      <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-1">
        <h2 class="h5 mb-0">{{ optional($item->menu)->name }}</h2>
        <span class="small text-muted">
          Item {{ $items->currentPage() }} dari {{ $items->total() }}
        </span>
      </div>

      @if($review)
        <div class="text-warning mb-2">
          @for($i = 1; $i <= 5; $i++)<i class="bi {{ $i <= $review->rating ? 'bi-star-fill' : 'bi-star' }}"></i>@endfor
          <span class="text-muted small ms-1">{{ $review->rating }}/5</span>
        </div>
        @if($review->comment)
          <p class="mb-2">{{ $review->comment }}</p>
        @endif
        <p class="small text-muted mb-0">
          Rating sudah dikirim {{ $review->created_at->format('d M Y, H:i') }} dan tidak bisa diubah.
        </p>
      @else
        <form method="POST" action="{{ route('customer.ulasan.simpan', $order) }}">
          @csrf
          <input type="hidden" name="menu_id" value="{{ $item->menu_id }}">
          <input type="hidden" name="page" value="{{ $items->currentPage() }}">

          <div class="row g-2 align-items-end">
            <div class="col-sm-4">
              <label class="form-label small mb-1" for="rating">Rating</label>
              <select id="rating" name="rating" class="form-select" required>
                @for($i = 5; $i >= 1; $i--)
                  <option value="{{ $i }}" {{ (int) old('rating', 5) === $i ? 'selected' : '' }}>{{ $i }} bintang</option>
                @endfor
              </select>
            </div>
            <div class="col-sm-8">
              <label class="form-label small mb-1" for="comment">Ulasan (opsional)</label>
              <input id="comment" type="text" name="comment" value="{{ old('comment') }}" class="form-control" maxlength="1000">
            </div>
          </div>
          <button class="btn btn-primary mt-3">Kirim rating</button>
        </form>
      @endif
    </div>
  @empty
    <div class="panel empty-state"><i class="bi bi-receipt"></i>Pesanan ini tidak punya item.</div>
  @endforelse

  <div class="mt-2">{{ $items->links('pagination::bootstrap-5') }}</div>
@endsection
