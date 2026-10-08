@extends('layouts.staff')
@section('title', 'Kelola kategori')

@section('content')
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <div>
      <h1 class="page-title mb-0">Kategori</h1>
      <p class="text-muted mb-0">Kategori menu dipakai bersama oleh semua outlet.</p>
    </div>
    <a href="{{ route('staff.kategori.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah kategori</a>
  </div>

  <form method="GET" action="{{ route('staff.kategori.index') }}" class="panel mb-3">
    <div class="row g-2 align-items-end">
      <div class="col-md-8">
        <label for="cari" class="form-label fw-semibold">Cari kategori</label>
        <input id="cari" type="search" name="cari" value="{{ request('cari') }}" class="form-control" placeholder="Nama kategori">
      </div>
      <div class="col-md-2 d-grid"><button class="btn btn-primary">Cari</button></div>
      <div class="col-md-2 d-grid"><a class="btn btn-outline-secondary" href="{{ route('staff.kategori.index') }}">Reset</a></div>
    </div>
  </form>

  <div class="panel">
    @if($categories->isEmpty())
      <div class="empty-state"><i class="bi bi-tags"></i>Belum ada kategori.</div>
    @else
      <div class="table-responsive">
        <table class="table mb-0">
          <thead><tr><th>Nama kategori</th><th>Jumlah menu</th><th class="text-end">Aksi</th></tr></thead>
          <tbody>
            @foreach($categories as $category)
              <tr>
                <td class="fw-semibold">{{ $category->name }}</td>
                <td>{{ $category->menus_count }}</td>
                <td class="text-end text-nowrap">
                  <a href="{{ route('staff.kategori.edit', $category) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                  <form method="POST" action="{{ route('staff.kategori.destroy', $category) }}" class="d-inline" data-confirm="Hapus kategori {{ $category->name }}?">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger">Hapus</button>
                  </form>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @endif
  </div>

  <div class="mt-3">{{ $categories->links('pagination::bootstrap-5') }}</div>
@endsection
