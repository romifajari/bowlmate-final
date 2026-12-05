@extends('layouts.staff')
@section('title', 'Rincian pendapatan')

@section('content')
  <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
    <div>
      <h1 class="page-title mb-0">Rincian pendapatan</h1>
      <p class="text-muted mb-0">{{ optional(auth()->user()->outlet)->name }} &middot; hanya pembayaran lunas</p>
    </div>
    <a href="{{ route('staff.laporan') }}" class="btn btn-outline-primary btn-sm">Laporan penjualan</a>
  </div>

  <form method="GET" action="{{ route('staff.pendapatan') }}" class="panel mb-3">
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
      <div class="col-md-2 d-grid"><a class="btn btn-outline-secondary" href="{{ route('staff.pendapatan') }}">Bulan ini</a></div>
    </div>
  </form>

  <div class="row g-3 mb-3">
    <div class="col-md-3 col-6"><div class="stat stat--rust"><i class="bi bi-cash-stack"></i><div><div class="stat__num">Rp {{ number_format($summary->revenue, 0, ',', '.') }}</div><div class="stat__label">Pendapatan lunas</div></div></div></div>
    <div class="col-md-3 col-6"><div class="stat stat--butter"><i class="bi bi-receipt"></i><div><div class="stat__num">{{ $summary->transactions }}</div><div class="stat__label">Transaksi lunas</div></div></div></div>
    <div class="col-md-3 col-6"><div class="stat stat--navy"><i class="bi bi-graph-up"></i><div><div class="stat__num">Rp {{ number_format($summary->average, 0, ',', '.') }}</div><div class="stat__label">Rata-rata per transaksi</div></div></div></div>
    <div class="col-md-3 col-6"><div class="stat stat--navy"><i class="bi bi-tag"></i><div><div class="stat__num">Rp {{ number_format($summary->discount, 0, ',', '.') }}</div><div class="stat__label">Total diskon promo</div></div></div></div>
  </div>

  <div class="row g-3 mb-3">
    <div class="col-lg-7">
      <div class="panel">
        <h2 class="h5 mb-3">Pendapatan per hari</h2>
        @if($perDay->isEmpty())
          <p class="text-muted mb-0">Belum ada pembayaran lunas pada rentang ini.</p>
        @else
          <div class="table-responsive">
            <table class="table mb-0">
              <thead><tr><th>Tanggal</th><th class="text-end">Transaksi</th><th class="text-end">Pendapatan</th></tr></thead>
              <tbody>
                @foreach($perDay as $row)
                  <tr>
                    <td>{{ \Carbon\Carbon::parse($row->day)->format('d M Y') }}</td>
                    <td class="text-end">{{ $row->transactions }}</td>
                    <td class="text-end fw-semibold">Rp {{ number_format($row->revenue, 0, ',', '.') }}</td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        @endif
      </div>
    </div>
    <div class="col-lg-5">
      <div class="panel h-100">
        <h2 class="h5 mb-3">Per metode bayar</h2>
        @if($perMethod->isEmpty())
          <p class="text-muted mb-0">Belum ada data.</p>
        @else
          <table class="table mb-0">
            <thead><tr><th>Metode</th><th class="text-end">Transaksi</th><th class="text-end">Pendapatan</th></tr></thead>
            <tbody>
              @foreach($perMethod as $row)
                <tr>
                  <td>{{ $row->method === 'qris' ? 'QRIS' : 'Tunai' }}</td>
                  <td class="text-end">{{ $row->transactions }}</td>
                  <td class="text-end fw-semibold">Rp {{ number_format($row->revenue, 0, ',', '.') }}</td>
                </tr>
              @endforeach
            </tbody>
          </table>
        @endif
        <p class="small text-muted mt-3 mb-0">Subtotal sebelum diskon: Rp {{ number_format($summary->subtotal, 0, ',', '.') }}.</p>
      </div>
    </div>
  </div>

  <div class="panel">
    <h2 class="h5 mb-3">Riwayat transaksi lunas</h2>
    @if($payments->isEmpty())
      <div class="empty-state"><i class="bi bi-cash-coin"></i>Belum ada transaksi pada rentang ini.</div>
    @else
      <div class="table-responsive">
        <table class="table mb-0">
          <thead><tr><th>Tanggal bayar</th><th>Pesanan</th><th>Pelanggan</th><th>Meja</th><th>Item</th><th>Metode</th><th class="text-end">Diskon</th><th class="text-end">Total</th></tr></thead>
          <tbody>
            @foreach($payments as $payment)
              <tr>
                <td class="small">{{ optional($payment->paid_at)->format('d M Y, H:i') ?? '-' }}</td>
                <td><a href="{{ route('staff.pesanan.detail', $payment->order_id) }}">#{{ $payment->order_id }}</a></td>
                <td>{{ optional(optional($payment->order)->user)->name }}</td>
                <td>{{ optional(optional($payment->order)->table)->table_number }}</td>
                <td class="small text-muted">
                  @foreach(optional($payment->order)->items ?? [] as $item)
                    {{ $item->quantity }}&times;{{ optional($item->menu)->name }}@if(! $loop->last), @endif
                  @endforeach
                </td>
                <td>{{ $payment->method === 'qris' ? 'QRIS' : 'Tunai' }}</td>
                <td class="text-end">{{ $payment->order && $payment->order->discount > 0 ? '-Rp '.number_format($payment->order->discount, 0, ',', '.') : '-' }}</td>
                <td class="text-end fw-semibold">Rp {{ number_format(optional($payment->order)->total ?? 0, 0, ',', '.') }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @endif
  </div>

  <div class="mt-3">{{ $payments->links('pagination::bootstrap-5') }}</div>
@endsection
