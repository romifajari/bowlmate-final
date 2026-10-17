@extends('layouts.customer')
@section('title', 'Keranjang')

@section('content')
  <h1 class="page-title">Keranjang</h1>

  <div id="cart-content">
    @include('customer._keranjang-content', compact('cart', 'total'))
  </div>
@endsection
