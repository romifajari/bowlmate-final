@extends('layouts.staff')
@section('title', 'Stok masuk #'.$stockIn->id)

@section('content')
  <a href="{{ route('staff.stock-in.index') }}" class="text-decoration-none small"><i class="bi bi-chevron-left"></i> Kembali</a>
  <h1 class="page-title mt-2 mb-3">Stok masuk #{{ $stockIn->id }}</h1>

  <div class="row g-3">
    <div class="col-lg-4">
      <div class="panel">
        <dl class="row mb-0">
          <dt class="col-5 text-muted fw-normal">Tanggal</dt><dd class="col-7">{{ $stockIn->received_date->format('d M Y') }}</dd>
          <dt class="col-5 text-muted fw-normal">Dicatat oleh</dt><dd class="col-7">{{ optional($stockIn->user)->name }}</dd>
          <dt class="col-5 text-muted fw-normal">Total stok</dt><dd class="col-7">{{ $stockIn->total_quantity }}</dd>
          <dt class="col-5 text-muted fw-normal">Catatan</dt><dd class="col-7">{{ $stockIn->note ?: '-' }}</dd>
        </dl>
      </div>
    </div>
    <div class="col-lg-8">
      <div class="panel">
        <h2 class="h5 mb-3">Rincian menu</h2>
        <div class="table-responsive">
          <table class="table mb-0">
            <thead><tr><th>Menu</th><th class="text-end">Jumlah</th></tr></thead>
            <tbody>
              @foreach($stockIn->items as $item)
                <tr>
                  <td>{{ optional($item->menu)->name }}</td>
                  <td class="text-end">{{ $item->quantity }}</td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
@endsection
