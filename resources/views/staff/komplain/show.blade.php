@extends('layouts.staff')
@section('title', 'Komplain #'.$complaint->id)

@section('content')
  <a href="{{ route('staff.komplain.index') }}" class="text-decoration-none small"><i class="bi bi-chevron-left"></i> Kembali</a>
  <h1 class="page-title mt-2 mb-3">Komplain #{{ $complaint->id }}</h1>

  <div class="row g-3">
    <div class="col-lg-7">
      <div class="panel mb-3">
        <h2 class="h5">{{ $complaint->subject }}</h2>
        <p class="mb-2">{{ $complaint->description }}</p>
        <p class="small text-muted mb-0">Dikirim {{ $complaint->created_at->format('d M Y, H:i') }} oleh {{ optional($complaint->user)->name }}</p>
      </div>

      <div class="panel">
        <h2 class="h5 mb-3">Pesanan terkait</h2>
        <p class="mb-2">Pesanan #{{ $complaint->order_id }} &middot; Meja {{ optional(optional($complaint->order)->table)->table_number }}</p>
        <ul class="list-group list-group-flush">
          @foreach(optional($complaint->order)->items ?? [] as $item)
            <li class="list-group-item px-0 d-flex justify-content-between">
              <span>{{ optional($item->menu)->name }} x {{ $item->quantity }}</span>
              <span>Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</span>
            </li>
          @endforeach
        </ul>
      </div>
    </div>

    <div class="col-lg-5">
      <div class="panel">
        <h2 class="h5 mb-3">Tanggapan pengelola</h2>
        <p class="small text-muted">Status saat ini: <x-complaint-badge :status="$complaint->status" /></p>

        <form method="POST" action="{{ route('staff.komplain.update', $complaint) }}">
          @csrf @method('PATCH')
          <div class="mb-3">
            <label for="status" class="form-label fw-semibold">Status</label>
            <select id="status" name="status" class="form-select" required>
              @if($complaint->status === 'open')
                <option value="open" selected disabled>Baru</option>
              @endif
              @foreach(['in_progress' => 'Diproses', 'resolved' => 'Selesai', 'rejected' => 'Ditolak'] as $value => $label)
                <option value="{{ $value }}" {{ old('status', $complaint->status) === $value ? 'selected' : '' }}>{{ $label }}</option>
              @endforeach
            </select>
          </div>
          <div class="mb-3">
            <label for="response" class="form-label fw-semibold">Tanggapan</label>
            <textarea id="response" name="response" rows="5" class="form-control">{{ old('response', $complaint->response) }}</textarea>
            <div class="form-text">Wajib diisi saat status selesai atau ditolak.</div>
          </div>
          <button class="btn btn-primary">Simpan tanggapan</button>
        </form>

        @if($complaint->handled_at)
          <p class="small text-muted mt-3 mb-0">Terakhir ditangani {{ $complaint->handled_at->format('d M Y, H:i') }} oleh {{ optional($complaint->handler)->name }}.</p>
        @endif
      </div>
    </div>
  </div>
@endsection
