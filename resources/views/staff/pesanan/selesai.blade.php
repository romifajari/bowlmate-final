@extends('layouts.staff')
@section('title', 'Pesanan selesai')

@section('content')
  <h1 class="page-title mb-3">Pesanan selesai</h1>

  <form method="GET" action="{{ route('staff.pesanan.selesai') }}" class="panel mb-3">
    <div class="row g-2 align-items-end">
      <div class="col-md-8">
        <label for="cari" class="form-label fw-semibold">Cari pesanan</label>
        <input id="cari" type="search" name="cari" value="{{ request('cari') }}" class="form-control" placeholder="Nomor pesanan, meja, atau nama pelanggan">
      </div>
      <div class="col-md-2 d-grid"><button class="btn btn-primary">Cari</button></div>
      <div class="col-md-2 d-grid"><a class="btn btn-outline-secondary" href="{{ route('staff.pesanan.selesai') }}">Reset</a></div>
    </div>
  </form>

  <div class="panel">
    @include('staff.pesanan._table', ['orders' => $orders, 'showAction' => false, 'emptyText' => 'Belum ada pesanan yang selesai.'])
  </div>
  <div class="mt-3">{{ $orders->links('pagination::bootstrap-5') }}</div>
@endsection
