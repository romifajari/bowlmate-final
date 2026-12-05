@extends('layouts.public')
@section('title', $menu->name)

@section('content')
  <a class="small text-decoration-none" href="{{ route('public.katalog') }}"><i class="bi bi-chevron-left"></i> Kembali ke katalog</a>

  <div class="row g-4 mt-1">
    <div class="col-md-5">
      <div class="panel text-center">
        <x-menu-image :image="$menu->image" :name="$menu->name" class="img-fluid rounded-4" style="max-height:320px;object-fit:cover" />
      </div>
    </div>
    <div class="col-md-7">
      <div class="panel h-100">
        <div class="d-flex flex-wrap gap-2 mb-2">
          <span class="bm-badge bm-status-confirmed">{{ optional($menu->category)->name }}</span>
          <span class="bm-badge {{ $menu->is_available && $menu->stock > 0 ? 'bm-status-ready' : 'bm-status-done' }}">
            {{ $menu->is_available && $menu->stock > 0 ? 'Tersedia' : 'Habis' }}
          </span>
        </div>
        <h1 class="page-title">{{ $menu->name }}</h1>
        <p class="text-muted">{{ optional($menu->outlet)->name }} &middot; {{ optional($menu->outlet)->address }}</p>
        @php $promotion = $menu->bestPromotion(); @endphp
        @if($promotion)
          <div class="mb-1">
            <span class="badge text-bg-warning">Promo -{{ $promotion->label() }}</span>
            <small class="text-muted text-decoration-line-through ms-2">Rp {{ number_format($menu->price, 0, ',', '.') }}</small>
          </div>
        @endif
        <div class="stat__num text-primary mb-3">Rp {{ number_format($menu->promoPrice(), 0, ',', '.') }}</div>
        <p>{{ $menu->description ?: 'Belum ada deskripsi untuk menu ini.' }}</p>

        @auth
          @if(auth()->user()->isStaff())
            <a class="btn btn-primary" href="{{ route('dashboard') }}">Buka dashboard</a>
          @else
            <a class="btn btn-primary" href="{{ route('customer.outlets') }}">Pilih meja</a>
            <a class="btn btn-outline-primary" href="{{ route('public.katalog') }}">Lihat menu lain</a>
          @endif
        @else
          <a class="btn btn-primary" href="{{ route('login') }}">Masuk untuk memesan</a>
        @endauth
      </div>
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
