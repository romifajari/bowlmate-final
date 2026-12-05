@extends('layouts.customer')
@section('title', 'Masukan saya')

@section('content')
  <div class="d-flex justify-content-between align-items-end flex-wrap gap-2 mb-3">
    <div>
      <h1 class="page-title mb-0">Masukan &amp; saran</h1>
      <p class="text-muted mb-0">Sampaikan pengalamanmu setelah pesanan selesai.</p>
    </div>
    <a href="{{ route('customer.feedback.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Beri masukan</a>
  </div>

  @if($feedbacks->isEmpty())
    <div class="panel empty-state"><i class="bi bi-chat-left-text"></i>Belum ada masukan.</div>
  @else
    <div class="vstack gap-3">
      @foreach($feedbacks as $feedback)
        <a class="summary-box text-decoration-none text-reset d-block" href="{{ route('customer.feedback.show', $feedback) }}">
          <div class="d-flex flex-wrap justify-content-between gap-2">
            <div class="grow">
              <div class="d-flex flex-wrap gap-2 align-items-center mb-1">
                <x-feedback-type-badge :type="$feedback->type" />
                <x-feedback-status-badge :status="$feedback->status" />
              </div>
              <div class="fw-semibold">{{ Str::limit($feedback->content, 110) }}</div>
              <div class="text-muted small">Pesanan #{{ $feedback->order_id }} &middot; {{ $feedback->created_at->format('d M Y, H:i') }}</div>
            </div>
          </div>
        </a>
      @endforeach
    </div>
    <div class="mt-3">{{ $feedbacks->links('pagination::bootstrap-5') }}</div>
  @endif
@endsection
