<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\ComplaintRequest;
use App\Models\Complaint;
use App\Models\Order;
use Illuminate\Http\Request;

class ComplaintController extends Controller
{
    // Daftar komplain milik pelanggan
    // URL: GET /komplain
    public function index(Request $request)
    {
        $complaints = Complaint::with('order')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(10);

        return view('customer.komplain.index', compact('complaints'));
    }

    // Form komplain, bisa membawa order_id dari halaman status
    // URL: GET /komplain/create
    public function create(Request $request)
    {
        $orders = Order::where('user_id', $request->user()->id)
            ->latest()
            ->get();

        $selectedOrder = $request->filled('order_id')
            ? $orders->firstWhere('id', (int) $request->order_id)
            : null;

        return view('customer.komplain.create', compact('orders', 'selectedOrder'));
    }

    // Simpan komplain baru
    // URL: POST /komplain
    public function store(ComplaintRequest $request)
    {
        $order = Order::where('user_id', $request->user()->id)
            ->findOrFail($request->order_id);

        $complaint = Complaint::create([
            'order_id' => $order->id,
            'user_id' => $request->user()->id,
            'subject' => $request->subject,
            'description' => $request->description,
            'status' => 'open',
        ]);

        return redirect()->route('customer.komplain.show', $complaint)
            ->with('success', 'Komplain berhasil dikirim.');
    }

    // Detail komplain milik pelanggan
    // URL: GET /komplain/{complaint}
    public function show(Request $request, Complaint $complaint)
    {
        abort_unless($complaint->user_id === $request->user()->id, 403);

        $complaint->load(['order', 'handler']);

        return view('customer.komplain.show', compact('complaint'));
    }
}
