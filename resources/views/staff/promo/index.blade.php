@extends('layouts.staff')
@section('title', 'Promo')

@section('content')
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <div>
      <h1 class="page-title mb-0">Promo</h1>
      <p class="text-muted mb-0">{{ optional(auth()->user()->outlet)->name }}</p>
    </div>
    <a href="{{ route('staff.promo.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah promo</a>
  </div>

  <div class="panel">
    @if($promotions->isEmpty())
      <div class="empty-state"><i class="bi bi-megaphone"></i>Belum ada promo. Buat promo pertamamu.</div>
    @else
      <div class="table-responsive">
        <table class="table mb-0">
          <thead><tr><th>Nama</th><th>Potongan</th><th>Menu</th><th>Periode</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
          <tbody>
            @foreach($promotions as $promotion)
              @php
                $now = now();
                $running = $promotion->is_active
                  && (! $promotion->starts_at || $promotion->starts_at->lte($now))
                  && (! $promotion->ends_at || $promotion->ends_at->gte($now));
              @endphp
              <tr>
                <td class="fw-semibold">{{ $promotion->name }}</td>
                <td>{{ $promotion->type === 'percent' ? $promotion->value.'%' : 'Rp '.number_format($promotion->value, 0, ',', '.') }}</td>
                <td>{{ $promotion->menus_count }} menu</td>
                <td class="small">
                  {{ $promotion->starts_at ? $promotion->starts_at->format('d M Y H:i') : 'Sekarang' }}
                  &ndash;
                  {{ $promotion->ends_at ? $promotion->ends_at->format('d M Y H:i') : 'Tanpa batas' }}
                </td>
                <td>
                  <span class="badge {{ $running ? 'text-bg-success' : 'text-bg-secondary' }}">
                    {{ $running ? 'Berjalan' : 'Tidak aktif' }}
                  </span>
                </td>
                <td class="text-end text-nowrap">
                  <a href="{{ route('staff.promo.edit', $promotion) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                  <form method="POST" action="{{ route('staff.promo.destroy', $promotion) }}" class="d-inline" data-confirm="Hapus promo {{ $promotion->name }}?">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger">Hapus</button>
                  </form>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @endif
  </div>

  <div class="mt-3">{{ $promotions->links('pagination::bootstrap-5') }}</div>
@endsection
