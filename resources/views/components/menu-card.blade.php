{{-- Kartu menu. Pakai: <x-menu-card :menu="$menu" /> --}}
@props(['menu'])
@php
  $promotion = $menu->bestPromotion();
  $price = $menu->promoPrice();
  $habis = $menu->isOutOfStock();
@endphp
<div class="menu-card {{ $habis ? 'is-soldout' : '' }}">
  <span class="bm-badge menu-card__availability {{ $habis ? 'bm-status-done' : 'bm-status-ready' }}">{{ $menu->statusLabel() }}</span>
  <a class="menu-card__photo" href="{{ url('/menu/'.$menu->id) }}">
    <x-menu-image :image="$menu->image" :name="$menu->name" />
  </a>
  <h3><a href="{{ url('/menu/'.$menu->id) }}">{{ $menu->name }}</a></h3>
  <p class="menu-card__desc mb-0">{{ Str::limit($menu->description, 60) }}</p>
  <div class="text-center mb-1"><x-rating-stars :avg="$menu->rating_avg" :count="$menu->rating_count" /></div>
  @if($promotion)
    <div class="text-center mb-1"><span class="badge text-bg-warning">Promo -{{ $promotion->percentFor($menu->price) }}%</span></div>
  @endif
  <div class="menu-card__price">
    Rp {{ number_format($price, 0, ',', '.') }}
    @if($promotion)
      <small class="text-muted text-decoration-line-through ms-1">Rp {{ number_format($menu->price, 0, ',', '.') }}</small>
    @endif
  </div>
  @if($habis)
    <button class="btn btn-sm btn-outline-secondary w-100" disabled>Habis</button>
  @else
    <form method="POST" action="{{ url('/keranjang') }}" data-cart-form>
      @csrf
      <input type="hidden" name="menu_id" value="{{ $menu->id }}">
      <input type="hidden" name="quantity" value="1">
      <button class="btn btn-sm btn-primary w-100"><i class="bi bi-plus-lg"></i> Tambah</button>
    </form>
  @endif
</div>
