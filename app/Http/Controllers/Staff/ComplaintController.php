<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Http\Requests\ComplaintUpdateRequest;
use App\Models\Complaint;
use Illuminate\Http\Request;

class ComplaintController extends Controller
{
    // Daftar komplain untuk outlet pengelola
    // URL: GET /staff/komplain  (variabel: $complaints)
    public function index(Request $request)
    {
        $query = Complaint::with(['user', 'order'])
            ->whereHas('order', fn ($order) => $order->where('outlet_id', $this->outletId()));

        if ($request->filled('cari')) {
            $cari = $request->cari;
            $query->where(function ($sub) use ($cari) {
                $sub->where('subject', 'like', '%'.$cari.'%')
                    ->orWhereHas('user', fn ($user) => $user->where('name', 'like', '%'.$cari.'%'))
                    ->orWhereHas('order', fn ($order) => $order->where('id', ctype_digit($cari) ? (int) $cari : 0));
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $complaints = $query->latest()->paginate(10)->withQueryString();

        return view('staff.komplain.index', compact('complaints'));
    }

    // Detail komplain dan pesanan terkait
    // URL: GET /staff/komplain/{complaint}
    public function show(Complaint $complaint)
    {
        $this->ensureOutlet($complaint);

        $complaint->load(['user', 'order.items.menu', 'order.table', 'handler']);

        return view('staff.komplain.show', compact('complaint'));
    }

    // Simpan status dan tanggapan komplain
    // URL: PATCH /staff/komplain/{complaint}
    public function update(ComplaintUpdateRequest $request, Complaint $complaint)
    {
        $this->ensureOutlet($complaint);

        $data = $request->validated();

        $complaint->update([
            'status' => $data['status'],
            'response' => $data['response'] ?? null,
            'handled_by' => auth()->id(),
            'handled_at' => now(),
        ]);

        return redirect()->route('staff.komplain.show', $complaint)
            ->with('success', 'Komplain berhasil diperbarui.');
    }

    private function ensureOutlet(Complaint $complaint): void
    {
        abort_unless($complaint->order->outlet_id === $this->outletId(), 403);
    }

    private function outletId(): int
    {
        $outletId = auth()->user()->outlet_id;

        abort_unless($outletId, 403);

        return (int) $outletId;
    }
}
