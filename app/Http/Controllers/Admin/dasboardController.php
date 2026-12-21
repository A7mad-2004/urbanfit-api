<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;

class dasboardController extends Controller
{
    //
    public function index()
    {

        $total = Order::where('status', 'مقبول')->sum('total_amount'); // الإيرادات من الطلبات المقبولة بس
        // العملاء بس (بدون حسابات الأدمن)
        $user_count = User::where('role', 'user')->count();
        $new_users = User::where('role', 'user')->where('created_at', '>=', now()->subDays(7))->count();
        $buyers = User::where('role', 'user')->has('orders')->count();
        $order_count = Order::query()->count();
        // عدد الطلبات لكل حالة: { "قيد_المراجعة": 3, "ملغي": 2 }
        $order_statuses = Order::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');
            // [
            //   " type stutas " : num
            //   " type stutas " : num
            //     ]
        // آخر 10 طلبات كـ array عادي (الفرونت بيعمل orders.map)
        $orders = Order::query()
            ->with('user:id,name')
            ->latest()
            ->take(10)
            ->get();

        return response()->json([
            'user_count' => $user_count,
            'new_users' => $new_users,
            'buyers' => $buyers,
            'order_count' => $order_count,
            'order_statuses' => $order_statuses,
            'orders' => $orders,
            'sales' => round((float) $total, 2),
        ], 200);
    }
}
