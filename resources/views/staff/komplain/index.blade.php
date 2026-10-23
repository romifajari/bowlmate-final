@extends('layouts.staff')
@section('title', 'Komplain')

@section('content')
  <h1 class="page-title mb-3">Komplain</h1>

  <form method="GET" action="{{ route('staff.komplain.index') }}" class="panel mb-3">
    <div class="row g-2 align-items-end">
      <div class="col-md-5">
        <label for="cari" class="form-label fw-semibold">Cari komplain</label>
        <input id="cari" type="search" name="cari" value="{{ request('cari') }}" class="form-control" placeholder="Judul, pelanggan, atau nomor pesanan">
      </div>
      <div class="col-md-3">
        <label for="status" class="form-label fw-semibold">Status</label>
        <select id="status" name="status" class="form-select">
          <option value="">Semua status</option>
          @foreach(['open' => 'Baru', 'in_progress' => 'Diproses', 'resolved' => 'Selesai', 'rejected' => 'Ditolak'] as $value => $label)
            <option value="{{ $value }}" {{ request('status') === $value ? 'selected' : '' }}>{{ $label }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-2 d-grid"><button class="btn btn-primary">Cari</button></div>
      <div class="col-md-2 d-grid"><a class="btn btn-outline-secondary" href="{{ route('staff.komplain.index') }}">Reset</a></div>
    </div>
  </form>

  <div class="panel">
    @if($complaints->isEmpty())
      <div class="empty-state"><i class="bi bi-chat-left-text"></i>Belum ada komplain.</div>
    @else
      <div class="table-responsive">
        <table class="table mb-0">
          <thead><tr><th>Pesanan</th><th>Pelanggan</th><th>Judul</th><th>Status</th><th>Dibuat</th><th class="text-end">Aksi</th></tr></thead>
          <tbody>
            @foreach($complaints as $complaint)
              <tr>
                <td>#{{ $complaint->order_id }}</td>
                <td>{{ optional($complaint->user)->name }}</td>
                <td>{{ $complaint->subject }}</td>
                <td><x-complaint-badge :status="$complaint->status" /></td>
                <td class="small">{{ $complaint->created_at->format('d M Y, H:i') }}</td>
                <td class="text-end"><a href="{{ route('staff.komplain.show', $complaint) }}" class="btn btn-sm btn-outline-primary">Tangani</a></td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @endif
  </div>

  <div class="mt-3">{{ $complaints->links('pagination::bootstrap-5') }}</div>
@endsection
