@extends('layouts.customer')
@section('title', 'Komplain saya')

@section('content')
  <div class="d-flex justify-content-between align-items-end flex-wrap gap-2 mb-3">
    <div>
      <h1 class="page-title mb-0">Komplain saya</h1>
      <p class="text-muted mb-0">Sampaikan kendala pesananmu ke pengelola outlet.</p>
    </div>
    <a href="{{ route('customer.komplain.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Ajukan komplain</a>
  </div>

  @if($complaints->isEmpty())
    <div class="panel empty-state"><i class="bi bi-chat-left-text"></i>Belum ada komplain.</div>
  @else
    <div class="vstack gap-3">
      @foreach($complaints as $complaint)
        <a class="summary-box text-decoration-none text-reset d-block" href="{{ route('customer.komplain.show', $complaint) }}">
          <div class="d-flex flex-wrap justify-content-between gap-2">
            <div>
              <div class="fw-bold">{{ $complaint->subject }}</div>
              <div class="text-muted small">Pesanan #{{ $complaint->order_id }} &middot; {{ $complaint->created_at->format('d M Y, H:i') }}</div>
            </div>
            <x-complaint-badge :status="$complaint->status" class="align-self-start" />
          </div>
        </a>
      @endforeach
    </div>
    <div class="mt-3">{{ $complaints->links('pagination::bootstrap-5') }}</div>
  @endif
@endsection
