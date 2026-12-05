{{-- GET /menu/{id}  |  variabel: $menu --}}
@extends('layouts.customer')
@section('title', $menu->name)

@section('content')
  <a href="{{ url('/menu') }}" class="text-decoration-none small"><i class="bi bi-chevron-left"></i> Kembali ke menu</a>

  <div class="row g-4 mt-1 align-items-center">
    <div class="col-md-5">
      <x-menu-image :image="$menu->image" :name="$menu->name" class="detail-photo" />
    </div>
    <div class="col-md-7">
      @if($menu->category)<span class="bm-badge bm-status-ready mb-2">{{ $menu->category->name }}</span>@endif
      <h1 class="page-title">{{ $menu->name }}</h1>
      <p class="text-muted" style="max-width:60ch">{{ $menu->description }}</p>
      @php $promotion = $menu->bestPromotion(); @endphp
      @if($promotion)
        <div class="mb-1">
          <span class="badge text-bg-warning">Promo -{{ $promotion->percentFor($menu->price) }}%</span>
          <small class="text-muted text-decoration-line-through ms-2">Rp {{ number_format($menu->price, 0, ',', '.') }}</small>
        </div>
      @endif
      <div class="price-lg mb-3">Rp {{ number_format($menu->promoPrice(), 0, ',', '.') }}</div>
      <div class="mb-3"><x-rating-stars :avg="$menu->rating_avg" :count="$menu->rating_count" /></div>

      @if(! $menu->isOutOfStock())
        <form method="POST" action="{{ url('/keranjang') }}" class="d-flex flex-wrap align-items-center gap-3" data-cart-form>
          @csrf
          <input type="hidden" name="menu_id" value="{{ $menu->id }}">
          <div class="qty" data-qty>
            <button type="button" data-step="-1" aria-label="Kurangi">&minus;</button>
            <input type="number" name="quantity" value="1" min="1" max="{{ $menu->stock }}" aria-label="Jumlah">
            <button type="button" data-step="1" aria-label="Tambah">+</button>
          </div>
          <button class="btn btn-primary"><i class="bi bi-basket3"></i> Masukkan ke keranjang</button>
        </form>
        <p class="small text-muted mt-2 mb-0">Sisa stok: {{ $menu->stock }} porsi.</p>
      @else
        <div class="alert alert-secondary d-inline-block mb-0">Menu ini sedang habis.</div>
      @endif
    </div>
  </div>

  @if($menu->reviews->isNotEmpty())
    <h2 class="h5 mt-4 mb-3">Ulasan pelanggan</h2>
    <div class="vstack gap-2">
      @foreach($menu->reviews->sortByDesc('created_at')->take(10) as $review)
        <div class="summary-box">
          <div class="d-flex flex-wrap justify-content-between gap-2">
            <strong>{{ optional($review->user)->name ?: 'Pelanggan' }}</strong>
            <span class="text-warning small">
              @for($i = 1; $i <= 5; $i++)<i class="bi {{ $i <= $review->rating ? 'bi-star-fill' : 'bi-star' }}"></i>@endfor
            </span>
          </div>
          @if($review->comment)<p class="mb-1 mt-2">{{ $review->comment }}</p>@endif
          <small class="text-muted">{{ $review->created_at->format('d M Y, H:i') }}</small>
        </div>
      @endforeach
    </div>
  @endif
@endsection
