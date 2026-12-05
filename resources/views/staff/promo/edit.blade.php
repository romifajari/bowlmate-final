@extends('layouts.staff')
@section('title', 'Ubah promo')

@section('content')
  <a href="{{ route('staff.promo.index') }}" class="text-decoration-none small"><i class="bi bi-chevron-left"></i> Kembali</a>
  <h1 class="page-title mt-2 mb-3">Ubah promo</h1>

  <form method="POST" action="{{ route('staff.promo.update', $promotion) }}" class="panel" style="max-width:760px">
    @csrf @method('PUT')
    @include('staff.promo._form')

    <div class="d-flex gap-2 mt-4">
      <button class="btn btn-primary">Simpan perubahan</button>
      <a href="{{ route('staff.promo.index') }}" class="btn btn-outline-secondary">Batal</a>
    </div>
  </form>
@endsection
