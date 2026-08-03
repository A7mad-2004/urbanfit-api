<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Models\Order;
use Illuminate\Http\Request;

class adminorderController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->input('status');
        $orderId = $request->input('order_id');

        $orders = Order::query()
            ->with('user')
            ->when($status, function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->when($orderId, function ($query) use ($orderId) {
                $query->where('id', 'like', '%' . $orderId . '%');
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.order.index', compact('orders', 'status', 'orderId'));
    }
     public function show(int $id){

        /** @var Order $order */
        $order = Order::query()
        ->with(['user', 'items.product', 'coupon'])
        ->findOrFail($id);
        $items = $order->items;
          
        $total = $items->sum(function ($item) {
            return $item->quantity * $item->product->price;
        });

        $discount = 0;
        if ($order->coupon) {
            $coupon = Coupon::query()->where('id', $order->coupon_id)->first();
            $discount = applyCouponforview($coupon->code, $total);
        }
        return view('admin.order.order_show', compact('order','total','discount'));
    }

    public function updateStatus(Request $request, int $id)
    {
        $request->validate([
            'status' => 'required',
        ]);

        /** @var Order $order */
        $order = Order::query()->findOrFail($id);
        $order->update([
            'status' => $request->input('status')
            ]);

       

        return redirect()->route('AdminOrders.show', $order->id)->with('success', );
    }
}
