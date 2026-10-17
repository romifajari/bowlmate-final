@extends('layouts.staff')
@section('title', 'Transaksi')

@section('content')
  <h1 class="page-title mb-1">Transaksi</h1>
  <p class="text-muted mb-3">Data pembayaran dari pesanan di outlet ini.</p>

  <form method="GET" action="{{ route('staff.transaksi') }}" class="panel mb-3">
    <div class="row g-2 align-items-end">
      <div class="col-md-5">
        <label for="cari" class="form-label fw-semibold">Cari transaksi</label>
        <input id="cari" type="search" name="cari" value="{{ request('cari') }}" class="form-control" placeholder="Nomor pesanan atau nama pelanggan">
      </div>
      <div class="col-md-3">
        <label for="status" class="form-label fw-semibold">Status</label>
        <select id="status" name="status" class="form-select">
          <option value="">Semua status</option>
          <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Belum dibayar</option>
          <option value="paid" {{ request('status') === 'paid' ? 'selected' : '' }}>Lunas</option>
        </select>
      </div>
      <div class="col-md-2 d-grid"><button class="btn btn-primary">Cari</button></div>
      <div class="col-md-2 d-grid"><a class="btn btn-outline-secondary" href="{{ route('staff.transaksi') }}">Reset</a></div>
    </div>
  </form>

  <div class="panel">
    @if($payments->isEmpty())
      <div class="empty-state"><i class="bi bi-cash-coin"></i>Belum ada transaksi.</div>
    @else
      <div class="table-responsive">
        <table class="table mb-0">
          <thead><tr><th>Tanggal</th><th>Pesanan</th><th>Meja</th><th>Metode</th><th>Status</th><th>Dikonfirmasi</th><th class="text-end">Jumlah</th><th class="text-end">Aksi</th></tr></thead>
          <tbody>
            @foreach($payments as $payment)
              <tr>
                <td class="small">{{ optional($payment->paid_at ?? $payment->created_at)->format('d M Y, H:i') }}</td>
                <td><a href="{{ route('staff.pesanan.detail', $payment->order_id) }}">#{{ $payment->order_id }}</a></td>
                <td>{{ optional(optional($payment->order)->table)->table_number }}</td>
                <td>{{ $payment->method === 'qris' ? 'QRIS' : 'Tunai' }}</td>
                <td><x-pay-badge :status="$payment->status" /></td>
                <td class="small">{{ optional($payment->confirmedBy)->name ?: '-' }}</td>
                <td class="text-end fw-semibold">Rp {{ number_format(optional($payment->order)->total ?? 0, 0, ',', '.') }}</td>
                <td class="text-end">
                  @if($payment->status !== 'paid')
                    <form method="POST" action="{{ route('staff.transaksi.konfirmasi', $payment) }}">
                      @csrf @method('PATCH')
                      <button class="btn btn-sm btn-primary">Konfirmasi</button>
                    </form>
                  @else
                    <span class="small text-muted">Selesai</span>
                  @endif
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @endif
  </div>

  <div class="mt-3">{{ $payments->links('pagination::bootstrap-5') }}</div>
@endsection
