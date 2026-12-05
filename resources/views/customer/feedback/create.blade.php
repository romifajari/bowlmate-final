@extends('layouts.customer')
@section('title', 'Beri masukan')

@section('content')
  <a href="{{ route('customer.feedback.index') }}" class="text-decoration-none small"><i class="bi bi-chevron-left"></i> Kembali</a>
  <h1 class="page-title mt-2 mb-3">Beri masukan</h1>

  @if($orders->isEmpty())
    <div class="panel empty-state">
      <i class="bi bi-receipt"></i>
      Belum ada pesanan selesai yang bisa diberi masukan.
      <div class="mt-3"><a class="btn btn-primary" href="{{ route('customer.outlets') }}">Mulai pesan</a></div>
    </div>
  @else
    <form method="POST" action="{{ route('customer.feedback.store') }}" class="panel" style="max-width:640px">
      @csrf
      <div class="mb-3">
        <label for="order_id" class="form-label fw-semibold">Pesanan</label>
        <select id="order_id" name="order_id" class="form-select" required>
          <option value="">Pilih pesanan selesai</option>
          @foreach($orders as $order)
            <option value="{{ $order->id }}" {{ (string) old('order_id', optional($selectedOrder)->id) === (string) $order->id ? 'selected' : '' }}>
              #{{ $order->id }} - {{ $order->created_at->format('d M Y, H:i') }} - Rp {{ number_format($order->total, 0, ',', '.') }}
            </option>
          @endforeach
        </select>
      </div>

      <div class="mb-3">
        <div class="form-label fw-semibold">Jenis masukan</div>
        <div class="d-flex flex-wrap gap-3">
          <div class="form-check">
            <input class="form-check-input" type="radio" name="type" id="type-positive" value="positive" {{ old('type', 'positive') === 'positive' ? 'checked' : '' }} required>
            <label class="form-check-label" for="type-positive"><i class="bi bi-emoji-smile text-success"></i> Masukan positif</label>
          </div>
          <div class="form-check">
            <input class="form-check-input" type="radio" name="type" id="type-negative" value="negative" {{ old('type') === 'negative' ? 'checked' : '' }}>
            <label class="form-check-label" for="type-negative"><i class="bi bi-emoji-frown text-danger"></i> Masukan negatif</label>
          </div>
        </div>
        <div class="form-text">Positif: pujian dan apresiasi. Negatif: keluhan, kritik, atau saran perbaikan.</div>
      </div>

      <div class="mb-4">
        <label for="content" class="form-label fw-semibold">Isi masukan</label>
        <textarea id="content" name="content" rows="5" class="form-control" maxlength="2000" required>{{ old('content') }}</textarea>
      </div>

      <div class="d-flex gap-2">
        <button class="btn btn-primary">Kirim masukan</button>
        <a href="{{ route('customer.feedback.index') }}" class="btn btn-outline-secondary">Batal</a>
      </div>
    </form>
  @endif
@endsection
