@if($cartQty > 0)
  <a href="{{ url('/keranjang') }}" class="cart-bar">
    <span><i class="bi bi-basket3"></i> {{ $cartQty }} item</span>
    <strong>@if($cartSum > 0)Rp {{ number_format($cartSum, 0, ',', '.') }} &middot; @endif Lihat keranjang</strong>
  </a>
@endif
