@extends('layouts.staff')
@section('title', 'Masukan & saran')

@section('content')
  <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
    <div>
      <h1 class="page-title mb-0">Masukan &amp; saran</h1>
      <p class="text-muted mb-0">{{ optional(auth()->user()->outlet)->name }}</p>
    </div>
    <div class="d-flex gap-2">
      <span class="badge text-bg-success">Positif: {{ $counts['positive'] }}</span>
      <span class="badge text-bg-danger">Negatif: {{ $counts['negative'] }}</span>
    </div>
  </div>

  <form method="GET" action="{{ route('staff.feedback.index') }}" class="panel mb-3">
    <div class="row g-2 align-items-end">
      <div class="col-md-4">
        <label for="cari" class="form-label fw-semibold">Cari masukan</label>
        <input id="cari" type="search" name="cari" value="{{ request('cari') }}" class="form-control" placeholder="Isi masukan, nama, atau nomor pesanan">
      </div>
      <div class="col-md-3">
        <label for="type" class="form-label fw-semibold">Jenis</label>
        <select id="type" name="type" class="form-select">
          <option value="">Semua jenis</option>
          <option value="positive" {{ request('type') === 'positive' ? 'selected' : '' }}>Masukan positif</option>
          <option value="negative" {{ request('type') === 'negative' ? 'selected' : '' }}>Masukan negatif</option>
        </select>
      </div>
      <div class="col-md-3">
        <label for="status" class="form-label fw-semibold">Status</label>
        <select id="status" name="status" class="form-select">
          <option value="">Semua status</option>
          @foreach(['open' => 'Baru', 'in_progress' => 'Diproses', 'resolved' => 'Selesai'] as $value => $label)
            <option value="{{ $value }}" {{ request('status') === $value ? 'selected' : '' }}>{{ $label }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-2 d-grid"><button class="btn btn-primary">Cari</button></div>
    </div>
  </form>

  <div class="panel">
    @if($feedbacks->isEmpty())
      <div class="empty-state"><i class="bi bi-chat-left-text"></i>Belum ada masukan.</div>
    @else
      <div class="vstack gap-2">
        @foreach($feedbacks as $feedback)
          <div class="summary-box d-flex flex-wrap justify-content-between gap-2">
            <div class="grow">
              <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                <x-feedback-type-badge :type="$feedback->type" />
                <x-feedback-status-badge :status="$feedback->status" />
                <span class="small text-muted">#{{ $feedback->id }}</span>
              </div>
              <div class="fw-semibold">{{ Str::limit($feedback->content, 120) }}</div>
              <div class="small text-muted">
                {{ optional($feedback->user)->name }} &middot; Pesanan #{{ $feedback->order_id }} &middot;
                {{ $feedback->created_at->format('d M Y, H:i') }}
              </div>
            </div>
            <a href="{{ route('staff.feedback.show', $feedback) }}" class="btn btn-sm btn-outline-primary align-self-start">Tanggapi</a>
          </div>
        @endforeach
      </div>
    @endif
  </div>

  <div class="mt-3">{{ $feedbacks->links('pagination::bootstrap-5') }}</div>
@endsection
