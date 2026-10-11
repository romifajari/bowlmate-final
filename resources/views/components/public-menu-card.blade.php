@props(['menu'])
@php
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
  <div class="menu-card__price text-center">Rp {{ number_format($menu->price, 0, ',', '.') }}</div>
  <a class="btn btn-sm btn-outline-primary w-100" href="{{ route('public.katalog.show', $menu) }}">Lihat menu</a>
</div>
