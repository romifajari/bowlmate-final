@extends('layouts.customer')
@section('title', 'Komplain #'.$complaint->id)

@section('content')
  <a href="{{ route('customer.komplain.index') }}" class="text-decoration-none small"><i class="bi bi-chevron-left"></i> Kembali</a>
  <h1 class="page-title mt-2 mb-3">Komplain #{{ $complaint->id }}</h1>

  <div class="summary-box mb-3">
    <div class="d-flex flex-wrap justify-content-between gap-2 mb-2">
      <h2 class="h5 mb-0">{{ $complaint->subject }}</h2>
      <x-complaint-badge :status="$complaint->status" class="align-self-start" />
    </div>
    <p class="mb-2">{{ $complaint->description }}</p>
    <p class="small text-muted mb-0">Pesanan #{{ $complaint->order_id }} &middot; {{ $complaint->created_at->format('d M Y, H:i') }}</p>
  </div>

  <div class="summary-box">
    <h2 class="h5 mb-2">Tanggapan pengelola</h2>
    @if($complaint->response)
      <p class="mb-2">{{ $complaint->response }}</p>
      <p class="small text-muted mb-0">Ditanggapi {{ $complaint->handled_at ? $complaint->handled_at->format('d M Y, H:i') : '-' }} oleh {{ optional($complaint->handler)->name ?: 'pengelola' }}.</p>
    @else
      <p class="text-muted mb-0">Komplainmu sudah diterima dan sedang ditangani.</p>
    @endif
  </div>
@endsection
