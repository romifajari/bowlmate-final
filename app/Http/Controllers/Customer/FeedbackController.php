<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\FeedbackRequest;
use App\Models\Feedback;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class FeedbackController extends Controller
{
    // Daftar masukan milik pelanggan
    // URL: GET /masukan
    public function index(Request $request)
    {
        $feedbacks = Feedback::with('order')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(10);

        return view('customer.feedback.index', compact('feedbacks'));
    }

    // Form masukan, hanya untuk pesanan yang sudah selesai
    // URL: GET /masukan/create
    public function create(Request $request)
    {
        $orders = Order::where('user_id', $request->user()->id)
            ->where('status', 'done')
            ->whereDoesntHave('feedbacks')
            ->latest()
            ->get();

        $selectedOrder = $request->filled('order_id')
            ? $orders->firstWhere('id', (int) $request->order_id)
            : null;

        return view('customer.feedback.create', compact('orders', 'selectedOrder'));
    }

    // Simpan masukan baru
    // URL: POST /masukan
    public function store(FeedbackRequest $request)
    {
        $order = Order::where('user_id', $request->user()->id)
            ->where('status', 'done')
            ->find($request->order_id);

        if (! $order) {
            throw ValidationException::withMessages([
                'order_id' => 'Masukan hanya bisa dikirim untuk pesanan yang sudah selesai.',
            ]);
        }

        if ($order->feedbacks()->exists()) {
            return back()->with('error', 'Pesanan ini sudah diberi masukan.');
        }

        $feedback = Feedback::create([
            'order_id' => $order->id,
            'user_id' => $request->user()->id,
            'type' => $request->type,
            'content' => $request->content,
            'status' => 'open',
        ]);

        return redirect()->route('customer.feedback.show', $feedback)
            ->with('success', 'Masukan berhasil dikirim.');
    }

    // Detail masukan milik pelanggan
    // URL: GET /masukan/{feedback}
    public function show(Request $request, Feedback $feedback)
    {
        abort_unless($feedback->user_id === $request->user()->id, 403);

        $feedback->load(['order', 'handler']);

        return view('customer.feedback.show', compact('feedback'));
    }
}
