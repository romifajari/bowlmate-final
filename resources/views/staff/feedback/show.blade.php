@extends('layouts.staff')
@section('title', 'Masukan #'.$feedback->id)

@section('content')
  <a href="{{ route('staff.feedback.index') }}" class="text-decoration-none small"><i class="bi bi-chevron-left"></i> Kembali</a>
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-2 mb-3">
    <h1 class="page-title mb-0">Masukan #{{ $feedback->id }}</h1>
    <div class="d-flex flex-wrap gap-2">
      <x-feedback-type-badge :type="$feedback->type" />
      <x-feedback-status-badge :status="$feedback->status" />
    </div>
  </div>

  <div class="row g-3">
    <div class="col-lg-7">
      <div class="panel mb-3">
        <h2 class="h5 mb-3">Isi masukan</h2>
        <p class="mb-2">{{ $feedback->content }}</p>
        <p class="small text-muted mb-0">
          {{ optional($feedback->user)->name }} &middot; {{ $feedback->created_at->format('d M Y, H:i') }}
        </p>
      </div>

      <div class="panel">
        <h2 class="h5 mb-3">Tanggapan</h2>
        <form method="POST" action="{{ route('staff.feedback.update', $feedback) }}">
          @csrf @method('PATCH')
          <div class="mb-3">
            <label for="status" class="form-label fw-semibold">Status</label>
            <select id="status" name="status" class="form-select" required>
              @foreach(['open' => 'Baru', 'in_progress' => 'Diproses', 'resolved' => 'Selesai'] as $value => $label)
                <option value="{{ $value }}" {{ old('status', $feedback->status) === $value ? 'selected' : '' }}>{{ $label }}</option>
              @endforeach
            </select>
          </div>
          <div class="mb-3">
            <label for="response" class="form-label fw-semibold">Tanggapan</label>
            <textarea id="response" name="response" rows="4" class="form-control" maxlength="2000">{{ old('response', $feedback->response) }}</textarea>
          </div>
          <button class="btn btn-primary">Simpan</button>
        </form>
        @if($feedback->handled_at)
          <p class="small text-muted mt-3 mb-0">Terakhir ditangani {{ $feedback->handled_at->format('d M Y, H:i') }} oleh {{ optional($feedback->handler)->name ?: 'pengelola' }}.</p>
        @endif
      </div>
    </div>

    <div class="col-lg-5">
      <div class="panel mb-3">
        <h2 class="h5 mb-3">Info pesanan</h2>
        <dl class="row mb-0">
          <dt class="col-5 text-muted fw-normal">Pelanggan</dt><dd class="col-7">{{ optional($feedback->user)->name }}</dd>
          <dt class="col-5 text-muted fw-normal">Pesanan</dt><dd class="col-7">#{{ $feedback->order_id }}</dd>
          <dt class="col-5 text-muted fw-normal">Meja</dt><dd class="col-7">{{ optional(optional($feedback->order)->table)->table_number }}</dd>
          <dt class="col-5 text-muted fw-normal">Total</dt><dd class="col-7">Rp {{ number_format(optional($feedback->order)->total ?? 0, 0, ',', '.') }}</dd>
        </dl>
      </div>

      <div class="panel">
        <h2 class="h5 mb-3">Item pesanan</h2>
        <ul class="list-unstyled mb-0 small">
          @foreach(optional($feedback->order)->items ?? [] as $item)
            <li class="d-flex justify-content-between mb-1">
              <span>{{ $item->quantity }} &times; {{ optional($item->menu)->name }}</span>
              <span>Rp {{ number_format($item->price * $item->quantity - $item->discount, 0, ',', '.') }}</span>
            </li>
          @endforeach
        </ul>
      </div>
    </div>
  </div>
@endsection
