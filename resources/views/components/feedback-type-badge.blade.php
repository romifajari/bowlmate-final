@props(['type'])
<span {{ $attributes->merge(['class' => 'badge '.($type === 'positive' ? 'text-bg-success' : 'text-bg-danger')]) }}>
  {{ $type === 'positive' ? 'Masukan Positif' : 'Masukan Negatif' }}
</span>
