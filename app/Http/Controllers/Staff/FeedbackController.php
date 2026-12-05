<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Http\Requests\FeedbackUpdateRequest;
use App\Models\Feedback;
use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    // Daftar masukan untuk outlet pengelola
    // URL: GET /staff/masukan
    public function index(Request $request)
    {
        $query = Feedback::with(['user', 'order'])
            ->whereHas('order', fn ($order) => $order->where('outlet_id', $this->outletId()));

        if ($request->filled('cari')) {
            $cari = $request->cari;
            $query->where(function ($sub) use ($cari) {
                $sub->where('content', 'like', '%'.$cari.'%')
                    ->orWhereHas('user', fn ($user) => $user->where('name', 'like', '%'.$cari.'%'))
                    ->orWhereHas('order', fn ($order) => $order->where('id', ctype_digit($cari) ? (int) $cari : 0));
            });
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $feedbacks = $query->latest()->paginate(10)->withQueryString();

        $counts = [
            'positive' => Feedback::whereHas('order', fn ($order) => $order->where('outlet_id', $this->outletId()))
                ->where('type', 'positive')->count(),
            'negative' => Feedback::whereHas('order', fn ($order) => $order->where('outlet_id', $this->outletId()))
                ->where('type', 'negative')->count(),
        ];

        return view('staff.feedback.index', compact('feedbacks', 'counts'));
    }

    // Detail masukan dan pesanan terkait
    // URL: GET /staff/masukan/{feedback}
    public function show(Feedback $feedback)
    {
        $this->ensureOutlet($feedback);

        $feedback->load(['user', 'order.items.menu', 'order.table', 'handler']);

        return view('staff.feedback.show', compact('feedback'));
    }

    // Simpan status dan tanggapan masukan
    // URL: PATCH /staff/masukan/{feedback}
    public function update(FeedbackUpdateRequest $request, Feedback $feedback)
    {
        $this->ensureOutlet($feedback);

        $data = $request->validated();

        $feedback->update([
            'status' => $data['status'],
            'response' => $data['response'] ?? null,
            'handled_by' => auth()->id(),
            'handled_at' => now(),
        ]);

        return redirect()->route('staff.feedback.show', $feedback)
            ->with('success', 'Masukan berhasil diperbarui.');
    }

    private function ensureOutlet(Feedback $feedback): void
    {
        abort_unless($feedback->order->outlet_id === $this->outletId(), 403);
    }

    private function outletId(): int
    {
        $outletId = auth()->user()->outlet_id;

        abort_unless($outletId, 403);

        return (int) $outletId;
    }
}
