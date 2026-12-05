{{-- Rating menu. Pakai: <x-rating-stars :avg="$menu->rating_avg" :count="$menu->rating_count" /> --}}
@props(['avg' => null, 'count' => 0])
@if($avg)
  <span {{ $attributes->merge(['class' => 'text-warning small text-nowrap']) }}>
    <i class="bi bi-star-fill"></i> {{ number_format((float) $avg, 1, ',', '.') }}
    <span class="text-muted">({{ $count }})</span>
  </span>
@else
  <span {{ $attributes->merge(['class' => 'text-muted small text-nowrap']) }}>Belum ada rating</span>
@endif
