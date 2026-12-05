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

        $total = Order::sum('total_amount');
        $user_count = User::query()->count();
        $order_count = Order::query()->count();
        // آخر 10 طلبات كـ array عادي (الفرونت بيعمل orders.map)
        $orders = Order::query()
            ->with('user:id,name')
            ->latest()
            ->take(10)
            ->get();

        return response()->json([
            'user_count' => $user_count,
            'order_count' => $order_count,
            'orders' => $orders,
            'sales' => round((float) $total, 2),
        ], 200);
    }
}
