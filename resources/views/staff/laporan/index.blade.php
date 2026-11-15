@extends('layouts.staff')
@section('title', 'Laporan penjualan')

@section('content')
  <h1 class="page-title mb-3">Laporan penjualan</h1>

  <form method="GET" action="{{ route('staff.laporan') }}" class="panel mb-3">
    <div class="row g-2 align-items-end">
      <div class="col-md-3">
        <label for="dari" class="form-label fw-semibold">Dari tanggal</label>
        <input id="dari" type="date" name="dari" value="{{ $dari->toDateString() }}" class="form-control">
      </div>
      <div class="col-md-3">
        <label for="sampai" class="form-label fw-semibold">Sampai tanggal</label>
        <input id="sampai" type="date" name="sampai" value="{{ $sampai->toDateString() }}" class="form-control">
      </div>
      <div class="col-md-2 d-grid"><button class="btn btn-primary">Tampilkan</button></div>
      <div class="col-md-2 d-grid"><a class="btn btn-outline-secondary" href="{{ route('staff.laporan') }}">Bulan ini</a></div>
    </div>
  </form>

  <div class="row g-3 mb-3">
    <div class="col-md-4"><div class="stat stat--butter"><i class="bi bi-receipt"></i><div><div class="stat__num">{{ $summary->total_orders }}</div><div class="stat__label">Pesanan selesai</div></div></div></div>
    <div class="col-md-4"><div class="stat stat--rust"><i class="bi bi-cash-stack"></i><div><div class="stat__num">Rp {{ number_format($summary->revenue, 0, ',', '.') }}</div><div class="stat__label">Pendapatan</div></div></div></div>
    <div class="col-md-4"><div class="stat stat--navy"><i class="bi bi-graph-up"></i><div><div class="stat__num">Rp {{ number_format($summary->average, 0, ',', '.') }}</div><div class="stat__label">Rata-rata per pesanan</div></div></div></div>
  </div>

  <div class="row g-3">
    <div class="col-lg-7">
      <div class="panel">
        <h2 class="h5 mb-3">Penjualan per menu</h2>
        @if($perMenu->isEmpty())
          <p class="text-muted mb-0">Belum ada penjualan pada rentang tanggal ini.</p>
        @else
          <div class="table-responsive">
            <table class="table mb-0">
              <thead><tr><th>Menu</th><th class="text-end">Terjual</th><th class="text-end">Pendapatan</th></tr></thead>
              <tbody>
                @foreach($perMenu as $row)
                  <tr><td>{{ $row->name }}</td><td class="text-end">{{ $row->quantity }}</td><td class="text-end">Rp {{ number_format($row->revenue, 0, ',', '.') }}</td></tr>
                @endforeach
              </tbody>
            </table>
          </div>
        @endif
      </div>
    </div>

    <div class="col-lg-5">
      <div class="panel mb-3">
        <h2 class="h5 mb-3">Penjualan per kategori</h2>
        @if($perCategory->isEmpty())
          <p class="text-muted mb-0">Belum ada data.</p>
        @else
          <div class="table-responsive">
            <table class="table mb-0">
              <thead><tr><th>Kategori</th><th class="text-end">Terjual</th><th class="text-end">Pendapatan</th></tr></thead>
              <tbody>
                @foreach($perCategory as $row)
                  <tr><td>{{ $row->name }}</td><td class="text-end">{{ $row->quantity }}</td><td class="text-end">Rp {{ number_format($row->revenue, 0, ',', '.') }}</td></tr>
                @endforeach
              </tbody>
            </table>
          </div>
        @endif
      </div>

      <div class="panel">
        <h2 class="h5 mb-3">Penjualan per hari</h2>
        @if($perDay->isEmpty())
          <p class="text-muted mb-0">Belum ada data.</p>
        @else
          <div class="table-responsive">
            <table class="table mb-0">
              <thead><tr><th>Tanggal</th><th class="text-end">Pesanan</th><th class="text-end">Pendapatan</th></tr></thead>
              <tbody>
                @foreach($perDay as $row)
                  <tr><td>{{ \Carbon\Carbon::parse($row->day)->format('d M Y') }}</td><td class="text-end">{{ $row->total_orders }}</td><td class="text-end">Rp {{ number_format($row->revenue, 0, ',', '.') }}</td></tr>
                @endforeach
              </tbody>
            </table>
          </div>
        @endif
      </div>
    </div>
  </div>
@endsection
