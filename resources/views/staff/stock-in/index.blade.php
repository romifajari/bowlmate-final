@extends('layouts.staff')
@section('title', 'Stok masuk')

@section('content')
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <div>
      <h1 class="page-title mb-0">Stok masuk</h1>
      <p class="text-muted mb-0">Catat tambahan stok menu untuk outlet ini.</p>
    </div>
    <a href="{{ route('staff.stock-in.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Catat stok masuk</a>
  </div>

  <form method="GET" action="{{ route('staff.stock-in.index') }}" class="panel mb-3">
    <div class="row g-2 align-items-end">
      <div class="col-md-8">
        <label for="cari" class="form-label fw-semibold">Cari catatan</label>
        <input id="cari" type="search" name="cari" value="{{ request('cari') }}" class="form-control" placeholder="Catatan stok masuk">
      </div>
      <div class="col-md-2 d-grid"><button class="btn btn-primary">Cari</button></div>
      <div class="col-md-2 d-grid"><a class="btn btn-outline-secondary" href="{{ route('staff.stock-in.index') }}">Reset</a></div>
    </div>
  </form>

  <div class="panel">
    @if($stockIns->isEmpty())
      <div class="empty-state"><i class="bi bi-box-seam"></i>Belum ada catatan stok masuk.</div>
    @else
      <div class="table-responsive">
        <table class="table mb-0">
          <thead><tr><th>Tanggal</th><th>Catatan</th><th>Jumlah menu</th><th>Total stok</th><th>Dicatat oleh</th><th class="text-end">Aksi</th></tr></thead>
          <tbody>
            @foreach($stockIns as $stockIn)
              <tr>
                <td>{{ $stockIn->received_date->format('d M Y') }}</td>
                <td>{{ $stockIn->note ?: '-' }}</td>
                <td>{{ $stockIn->items_count }}</td>
                <td>{{ $stockIn->total_quantity }}</td>
                <td>{{ optional($stockIn->user)->name }}</td>
                <td class="text-end"><a href="{{ route('staff.stock-in.show', $stockIn) }}" class="btn btn-sm btn-outline-primary">Detail</a></td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @endif
  </div>

  <div class="mt-3">{{ $stockIns->links('pagination::bootstrap-5') }}</div>
@endsection
