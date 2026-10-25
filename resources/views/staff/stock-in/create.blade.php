@extends('layouts.staff')
@section('title', 'Catat stok masuk')

@section('content')
  <h1 class="page-title mb-3">Catat stok masuk</h1>

  @if($menus->isEmpty())
    <div class="panel empty-state">
      <i class="bi bi-egg-fried"></i>
      Belum ada menu di outlet ini.
      <div class="mt-3"><a class="btn btn-primary" href="{{ route('staff.menu.create') }}">Tambah menu</a></div>
    </div>
  @else
    <form method="POST" action="{{ route('staff.stock-in.store') }}" class="panel">
      @csrf
      <div class="row g-3 mb-3">
        <div class="col-md-4">
          <label for="received_date" class="form-label fw-semibold">Tanggal terima</label>
          <input id="received_date" type="date" name="received_date" value="{{ old('received_date', now()->toDateString()) }}" max="{{ now()->toDateString() }}" class="form-control" required>
        </div>
        <div class="col-md-8">
          <label for="note" class="form-label fw-semibold">Catatan</label>
          <input id="note" type="text" name="note" value="{{ old('note') }}" class="form-control" placeholder="Contoh: Kiriman supplier pagi">
        </div>
      </div>

      <h2 class="h5 mb-2">Daftar menu</h2>
      <div id="stock-rows" class="vstack gap-2 mb-3">
        @php
          $oldItems = old('items', [['menu_id' => '', 'quantity' => 1]]);
        @endphp
        @foreach($oldItems as $index => $item)
          <div class="row g-2 align-items-end stock-row">
            <div class="col-md-8">
              <label class="form-label small fw-semibold">Menu</label>
              <select name="items[{{ $index }}][menu_id]" class="form-select" required>
                <option value="">Pilih menu</option>
                @foreach($menus as $menu)
                  <option value="{{ $menu->id }}" {{ (string) ($item['menu_id'] ?? '') === (string) $menu->id ? 'selected' : '' }}>{{ $menu->name }} (stok {{ $menu->stock }})</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label small fw-semibold">Jumlah</label>
              <input type="number" name="items[{{ $index }}][quantity]" min="1" max="10000" value="{{ $item['quantity'] ?? 1 }}" class="form-control" required>
            </div>
            <div class="col-md-1 d-grid">
              <button type="button" class="btn btn-outline-danger stock-remove" aria-label="Hapus baris">Hapus</button>
            </div>
          </div>
        @endforeach
      </div>

      <button type="button" class="btn btn-outline-primary btn-sm mb-4" id="stock-add">Tambah baris</button>

      <div class="d-flex gap-2">
        <button class="btn btn-primary">Simpan stok masuk</button>
        <a href="{{ route('staff.stock-in.index') }}" class="btn btn-outline-secondary">Batal</a>
      </div>
    </form>

    <template id="stock-row-template">
      <div class="row g-2 align-items-end stock-row">
        <div class="col-md-8">
          <label class="form-label small fw-semibold">Menu</label>
          <select name="items[__INDEX__][menu_id]" class="form-select" required>
            <option value="">Pilih menu</option>
            @foreach($menus as $menu)
              <option value="{{ $menu->id }}">{{ $menu->name }} (stok {{ $menu->stock }})</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-3">
          <label class="form-label small fw-semibold">Jumlah</label>
          <input type="number" name="items[__INDEX__][quantity]" min="1" max="10000" value="1" class="form-control" required>
        </div>
        <div class="col-md-1 d-grid">
          <button type="button" class="btn btn-outline-danger stock-remove" aria-label="Hapus baris">Hapus</button>
        </div>
      </div>
    </template>
  @endif
@endsection

@push('scripts')
  <script src="{{ asset('js/stock-in.js') }}"></script>
@endpush
