@extends('layouts.staff')
@section('title', 'Kelola meja')

@section('content')
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <div>
      <h1 class="page-title mb-0">Meja</h1>
      <p class="text-muted mb-0">{{ optional(auth()->user()->outlet)->name }}</p>
    </div>
    <a href="{{ route('staff.meja.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah meja</a>
  </div>

  <form method="GET" action="{{ route('staff.meja.index') }}" class="panel mb-3">
    <div class="row g-2 align-items-end">
      <div class="col-md-8">
        <label for="cari" class="form-label fw-semibold">Cari nomor meja</label>
        <input id="cari" type="search" name="cari" value="{{ request('cari') }}" class="form-control" placeholder="Contoh: 1">
      </div>
      <div class="col-md-2 d-grid"><button class="btn btn-primary">Cari</button></div>
      <div class="col-md-2 d-grid"><a class="btn btn-outline-secondary" href="{{ route('staff.meja.index') }}">Reset</a></div>
    </div>
  </form>

  <div class="panel">
    @if($tables->isEmpty())
      <div class="empty-state"><i class="bi bi-grid-3x3-gap"></i>Belum ada meja di outlet ini.</div>
    @else
      <div class="table-responsive">
        <table class="table mb-0">
          <thead><tr><th>Nomor meja</th><th>Kapasitas</th><th>Status</th><th>Link QR</th><th class="text-end">Aksi</th></tr></thead>
          <tbody>
            @foreach($tables as $table)
              @php $terisi = in_array($table->id, $occupiedTableIds, true); @endphp
              <tr class="{{ $terisi ? 'table-secondary' : '' }}">
                <td class="fw-semibold">Meja {{ $table->table_number }}</td>
                <td>{{ $table->capacity }} orang</td>
                <td>
                  <span class="badge {{ $terisi ? 'text-bg-secondary' : 'text-bg-success' }}">{{ $terisi ? 'Terisi' : 'Kosong' }}</span>
                </td>
                <td class="small text-muted">{{ url('/outlets/'.$table->outlet_id.'/meja?no='.$table->table_number) }}</td>
                <td class="text-end text-nowrap">
                  <a href="{{ route('staff.meja.edit', $table) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                  <form method="POST" action="{{ route('staff.meja.destroy', $table) }}" class="d-inline" data-confirm="Hapus meja {{ $table->table_number }}?">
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

  <div class="mt-3">{{ $tables->links('pagination::bootstrap-5') }}</div>
@endsection
