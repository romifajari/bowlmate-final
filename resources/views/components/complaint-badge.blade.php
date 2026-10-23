@props(['status'])
@php
  $labels = [
    'open' => 'Baru',
    'in_progress' => 'Diproses',
    'resolved' => 'Selesai',
    'rejected' => 'Ditolak',
  ];
  $classes = [
    'open' => 'text-bg-warning',
    'in_progress' => 'text-bg-info',
    'resolved' => 'text-bg-success',
    'rejected' => 'text-bg-secondary',
  ];
@endphp
<span {{ $attributes->merge(['class' => 'badge '.($classes[$status] ?? 'text-bg-light border')]) }}>{{ $labels[$status] ?? $status }}</span>
