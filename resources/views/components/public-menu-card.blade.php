@props(['menu'])
@php
  $promotion = $menu->bestPromotion();
  $price = $menu->promoPrice();
  $habis = ! $menu->is_available || $menu->stock < 1;
@endphp
<div class="menu-card public-menu-card {{ $habis ? 'is-soldout' : '' }}">
  <span class="bm-badge menu-card__availability {{ $habis ? 'bm-status-done' : 'bm-status-ready' }}">{{ $habis ? 'Habis' : 'Tersedia' }}</span>
  <a class="menu-card__photo" href="{{ route('public.katalog.show', $menu) }}">
    <x-menu-image :image="$menu->image" :name="$menu->name" />
  </a>
  <h3 class="text-center"><a href="{{ route('public.katalog.show', $menu) }}">{{ $menu->name }}</a></h3>
  <p class="menu-card__desc text-center mb-0">{{ Str::limit($menu->description, 62) }}</p>
  <div class="small text-muted text-center">{{ optional($menu->category)->name }} &middot; {{ optional($menu->outlet)->name }}</div>
  <div class="text-center mt-1"><x-rating-stars :avg="$menu->rating_avg" :count="$menu->rating_count" /></div>
  @if($promotion)
    <div class="text-center mt-1"><span class="badge text-bg-warning">Promo -{{ $promotion->label() }}</span></div>
  @endif
  <div class="menu-card__price text-center">
    Rp {{ number_format($price, 0, ',', '.') }}
    @if($promotion)
      <small class="text-muted text-decoration-line-through ms-1">Rp {{ number_format($menu->price, 0, ',', '.') }}</small>
    @endif
  </div>
  <a class="btn btn-sm btn-outline-primary w-100" href="{{ route('public.katalog.show', $menu) }}">Lihat menu</a>
</div>
