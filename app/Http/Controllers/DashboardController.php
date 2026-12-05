<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use App\Models\Menu;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    // Dashboard sesuai role pengguna
    // URL: GET /dashboard
    public function index(Request $request)
    {
        $user = $request->user()->load(['role', 'outlet']);

        if ($user->isStaff()) {
            if (! $user->outlet_id) {
                return redirect()->route('profile.edit')
                    ->with('error', 'Akun pengelola belum terhubung ke outlet.');
            }

            $todayOrders = Order::where('outlet_id', $user->outlet_id)
                ->whereDate('created_at', today())
                ->count();

            $todayRevenue = DB::table('payments')
                ->join('orders', 'orders.id', '=', 'payments.order_id')
                ->where('orders.outlet_id', $user->outlet_id)
                ->where('payments.status', 'paid')
                ->whereDate('payments.paid_at', today())
                ->sum('orders.total');

            $lowStock = Menu::where('outlet_id', $user->outlet_id)
                ->where('stock', '>', 0)
                ->where('stock', '<=', 5)
                ->count();

            $outOfStock = Menu::where('outlet_id', $user->outlet_id)
                ->where(fn ($query) => $query->where('stock', '<', 1)->orWhere('is_available', false))
                ->count();

            $totalStock = (int) Menu::where('outlet_id', $user->outlet_id)->sum('stock');

            $feedbackBase = fn () => Feedback::whereHas(
                'order',
                fn ($query) => $query->where('outlet_id', $user->outlet_id)
            )->whereIn('status', ['open', 'in_progress']);

            $openFeedback = $feedbackBase()->count();
            $positiveFeedback = $feedbackBase()->where('type', Feedback::TYPE_POSITIVE)->count();
            $negativeFeedback = $feedbackBase()->where('type', Feedback::TYPE_NEGATIVE)->count();

            $recentOrders = Order::with(['table', 'user', 'payment'])
                ->where('outlet_id', $user->outlet_id)
                ->whereIn('status', ['pending', 'confirmed', 'processing', 'ready'])
                ->latest()
                ->take(5)
                ->get();

            return view('dashboard.staff', compact(
                'todayOrders',
                'todayRevenue',
                'lowStock',
                'outOfStock',
                'totalStock',
                'openFeedback',
                'positiveFeedback',
                'negativeFeedback',
                'recentOrders'
            ));
        }

        $activeOrders = Order::where('user_id', $user->id)
            ->whereIn('status', ['pending', 'confirmed', 'processing', 'ready'])
            ->count();

        $doneOrders = Order::where('user_id', $user->id)
            ->where('status', 'done')
            ->count();

        $openFeedback = Feedback::where('user_id', $user->id)
            ->whereIn('status', ['open', 'in_progress'])
            ->count();

        $totalPaid = DB::table('payments')
            ->join('orders', 'orders.id', '=', 'payments.order_id')
            ->where('orders.user_id', $user->id)
            ->where('payments.status', 'paid')
            ->sum('orders.total');

        $recentOrders = Order::with(['payment', 'table'])
            ->where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard.customer', compact(
            'activeOrders',
            'doneOrders',
            'openFeedback',
            'totalPaid',
            'recentOrders'
        ));
    }
}
