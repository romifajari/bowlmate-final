{{-- GET /checkout -> POST /pesanan  |  variabel: $cart, $total --}}
@extends('layouts.customer')
@section('title', 'Checkout')

@section('content')
  <a href="{{ url('/keranjang') }}" class="text-decoration-none small"><i class="bi bi-chevron-left"></i> Kembali ke keranjang</a>
  <h1 class="page-title mt-2 mb-1">Checkout</h1>
  <p class="text-muted mb-4">
    @if(isset($table))Meja {{ $table->table_number }} &middot; @endif{{ $seats ?? 1 }} kursi
  </p>

  <form method="POST" action="{{ url('/pesanan') }}">
    @csrf
    <div class="row g-4">
      <div class="col-lg-7">
        <h2 class="h5 mb-3">Pilih cara bayar</h2>

        <label class="pay-option">
          <input class="form-check-input mt-0" type="radio" name="payment_method" value="qris" {{ old('payment_method', 'qris') === 'qris' ? 'checked' : '' }}>
          <i class="bi bi-qr-code"></i>
          <span><strong>QRIS</strong><br><small class="text-muted">Bayar non-tunai dari aplikasi e-wallet atau mobile banking</small></span>
        </label>
        <label class="pay-option">
          <input class="form-check-input mt-0" type="radio" name="payment_method" value="cash" {{ old('payment_method') === 'cash' ? 'checked' : '' }}>
          <i class="bi bi-cash-stack"></i>
          <span><strong>Tunai</strong><br><small class="text-muted">Bayar langsung ke staff di meja</small></span>
        </label>

        @php $method = old('payment_method', 'qris'); @endphp

        <div class="alert alert-light border small mt-3 {{ $method === 'qris' ? '' : 'd-none' }}" data-pay-hint="qris">
          <i class="bi bi-info-circle"></i> Kode QRIS akan tampil di halaman pesananmu setelah kamu menekan <b>Pesan sekarang</b>.
        </div>
        <div class="alert alert-light border small mt-3 {{ $method === 'cash' ? '' : 'd-none' }}" data-pay-hint="cash">Siapkan uang pas atau kembalian akan diberikan oleh staff.</div>
      </div>

      <div class="col-lg-5">
        <div class="summary-box">
          <h2 class="h5 mb-3">Pesananmu</h2>
          @foreach($cart as $item)
            <div class="d-flex justify-content-between small mb-2">
              <span>{{ data_get($item, 'quantity') }} &times; {{ data_get($item, 'name') }}
                @if((int) data_get($item, 'discount', 0) > 0)
                  <span class="badge text-bg-warning ms-1">Promo</span>
                @endif
              </span>
              <span>Rp {{ number_format(data_get($item, 'subtotal', data_get($item, 'price', 0) * data_get($item, 'quantity', 1)), 0, ',', '.') }}</span>
            </div>
          @endforeach
          <hr>
          <div class="d-flex justify-content-between small mb-2">
            <span>Subtotal</span><span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
          </div>
          @if($discount > 0)
            <div class="d-flex justify-content-between small mb-2 text-success">
              <span>Diskon promo</span><span>-Rp {{ number_format($discount, 0, ',', '.') }}</span>
            </div>
          @endif
          <div class="d-flex justify-content-between align-items-center mb-3">
            <strong>Total</strong><span class="price-lg">Rp {{ number_format($total, 0, ',', '.') }}</span>
          </div>
          <button class="btn btn-primary w-100">Pesan sekarang</button>
        </div>
      </div>
    </div>
  </form>
@endsection
