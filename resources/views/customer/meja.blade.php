{{-- GET /outlets/{id}/meja  |  variables: $outlet, $tables, $occupiedTableIds, $selected
     A QR scan opens this page with ?no=5. The page then selects this table at once. --}}
@extends('layouts.customer')
@section('title', 'Pilih meja')

@section('content')
  <a href="{{ url('/outlets') }}" class="text-decoration-none small"><i class="bi bi-chevron-left"></i> Ganti outlet</a>
  <h1 class="page-title mt-2">{{ $outlet->name }}</h1>
  <p class="text-muted mb-4">Pilih nomor meja yang kamu tempati. Nomornya ada di stiker meja.</p>

  <div class="row g-2 mb-2">
    @forelse($tables as $table)
      <div class="col-3 col-sm-2 col-md-1">
        @if(in_array($table->id, $occupiedTableIds, true))
          <span class="table-chip is-occupied" aria-disabled="true" title="Sedang dipakai pelanggan lain">{{ $table->table_number }}</span>
        @else
          <a href="{{ url('/outlets/'.$outlet->id.'/meja?no='.$table->table_number) }}"
             class="table-chip {{ (string) $selected === (string) $table->table_number ? 'is-selected' : '' }}">{{ $table->table_number }}</a>
        @endif
      </div>
    @empty
      <div class="empty-state"><i class="bi bi-grid-3x3-gap"></i>Outlet ini belum punya data meja.</div>
    @endforelse
  </div>

  @if($occupiedTableIds)
    <p class="small text-muted mb-4"><i class="bi bi-slash-circle"></i> Meja abu-abu sedang dipakai pelanggan lain.</p>
  @endif

  @if($selected)
    <div class="summary-box mb-3">
      <form method="POST" action="{{ route('customer.meja.kursi', $outlet) }}" class="d-flex flex-wrap align-items-end gap-3">
        @csrf
        <input type="hidden" name="no" value="{{ $selected }}">
        <div>
          <div class="mb-1">Kamu duduk di <strong>meja {{ $selected }}</strong></div>
          <div class="small text-muted">Isi jumlah kursi yang kamu pakai ({{ $minSeats }}&ndash;{{ $maxSeats }} kursi).</div>
        </div>
        <div class="ms-auto d-flex align-items-end gap-2">
          <div>
            <label for="seats" class="form-label small mb-1">Jumlah kursi</label>
            <select id="seats" name="seats" class="form-select">
              @for($i = $minSeats; $i <= $maxSeats; $i++)
                <option value="{{ $i }}" {{ $seats === $i ? 'selected' : '' }}>{{ $i }} kursi</option>
              @endfor
            </select>
          </div>
          <button class="btn btn-outline-primary">Simpan kursi</button>
        </div>
      </form>
    </div>
    <div class="summary-box d-flex flex-wrap justify-content-between align-items-center gap-3">
      <div>Meja <strong>{{ $selected }}</strong> &middot; {{ $seats }} kursi</div>
      <a href="{{ url('/menu') }}" class="btn btn-primary">Lihat menu</a>
    </div>
  @endif
@endsection
