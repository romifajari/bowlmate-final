@extends('layouts.customer')
@section('title', 'Masukan #'.$feedback->id)

@section('content')
  <a href="{{ route('customer.feedback.index') }}" class="text-decoration-none small"><i class="bi bi-chevron-left"></i> Kembali</a>
  <h1 class="page-title mt-2 mb-3">Masukan #{{ $feedback->id }}</h1>

  <div class="summary-box mb-3">
    <div class="d-flex flex-wrap justify-content-between gap-2 mb-2">
      <div class="d-flex flex-wrap gap-2">
        <x-feedback-type-badge :type="$feedback->type" />
        <x-feedback-status-badge :status="$feedback->status" />
      </div>
      <span class="small text-muted">{{ $feedback->created_at->format('d M Y, H:i') }}</span>
    </div>
    <p class="mb-2">{{ $feedback->content }}</p>
    <p class="small text-muted mb-0">Pesanan #{{ $feedback->order_id }}</p>
  </div>

  <div class="summary-box">
    <h2 class="h5 mb-2">Tanggapan pengelola</h2>
    @if($feedback->response)
      <p class="mb-2">{{ $feedback->response }}</p>
      <p class="small text-muted mb-0">Ditanggapi {{ $feedback->handled_at ? $feedback->handled_at->format('d M Y, H:i') : '-' }} oleh {{ optional($feedback->handler)->name ?: 'pengelola' }}.</p>
    @else
      <p class="text-muted mb-0">Masukanmu sudah diterima dan sedang ditangani.</p>
    @endif
  </div>
@endsection
