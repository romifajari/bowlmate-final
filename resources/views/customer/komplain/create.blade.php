@extends('layouts.customer')
@section('title', 'Ajukan komplain')

@section('content')
  <a href="{{ route('customer.komplain.index') }}" class="text-decoration-none small"><i class="bi bi-chevron-left"></i> Kembali</a>
  <h1 class="page-title mt-2 mb-3">Ajukan komplain</h1>

  @if($orders->isEmpty())
    <div class="panel empty-state">
      <i class="bi bi-receipt"></i>
      Belum ada pesanan yang bisa dikomplain.
      <div class="mt-3"><a class="btn btn-primary" href="{{ route('customer.outlets') }}">Mulai pesan</a></div>
    </div>
  @else
    <form method="POST" action="{{ route('customer.komplain.store') }}" class="panel" style="max-width:640px">
      @csrf
      <div class="mb-3">
        <label for="order_id" class="form-label fw-semibold">Pesanan</label>
        <select id="order_id" name="order_id" class="form-select" required>
          <option value="">Pilih pesanan</option>
          @foreach($orders as $order)
            <option value="{{ $order->id }}" {{ (string) old('order_id', optional($selectedOrder)->id) === (string) $order->id ? 'selected' : '' }}>
              #{{ $order->id }} - {{ $order->created_at->format('d M Y, H:i') }} - Rp {{ number_format($order->total, 0, ',', '.') }}
            </option>
          @endforeach
        </select>
      </div>
      <div class="mb-3">
        <label for="subject" class="form-label fw-semibold">Judul komplain</label>
        <input id="subject" type="text" name="subject" value="{{ old('subject') }}" class="form-control" maxlength="255" required>
      </div>
      <div class="mb-4">
        <label for="description" class="form-label fw-semibold">Isi komplain</label>
        <textarea id="description" name="description" rows="5" class="form-control" maxlength="2000" required>{{ old('description') }}</textarea>
      </div>
      <div class="d-flex gap-2">
        <button class="btn btn-primary">Kirim komplain</button>
        <a href="{{ route('customer.komplain.index') }}" class="btn btn-outline-secondary">Batal</a>
      </div>
    </form>
  @endif
@endsection
