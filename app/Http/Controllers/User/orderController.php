<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class orderController extends Controller
{   
    public function index(Request $request)
    {
        $status = $request->input('status');

        $orders = Order::query()
            ->with('items.product')->where('user_id', Auth::id())
            ->when($status, function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();
        //
        $total_items = $orders->sum(function ($order) {
            return $order->items->sum('quantity');
        });


        return view('user.order.index', compact('orders', 'total_items', 'status'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'address' => 'required|string|max:255',
        ]);

        $user = Auth::user();
        $cart = Cart::query()->with(['items.product'])
            ->where('user_id', $user->id)
            ->first();
        if (!$cart || $cart->items->isEmpty()) {
            return back()->with('error', ' السلة فارغة ');
        }
        $items = $cart->items;
        $total = $request->input('total');

        foreach ($items as $item) {
            if ($item->quantity > $item->product->quantity) {
                return back()->with('error', 'المنتج  ' .  '( ' . $item->product->name . ' )' . ' الكمية المتبقية ' . $item->product->quantity);
            }
        }

        if ($request->input('coupon_code')) {
            $coupon = Coupon::query()->where('code', $request->input('coupon_code'))->first();
            if (!$coupon) {
                return redirect()->back()->with('error', 'الكوبون غير موجود');
            }
            if ($coupon->limited_order <= 0) {
                return redirect()->back()->with('error', 'الكوبون منتهي الصلاحية');
            }

            $total = applyCoupon($coupon->code, $total);
        }



        DB::transaction(function () use ($request, $items, $user, $total) {
            $coupon = null;
            if ($request->input('coupon_code')) {
                $coupon = Coupon::query()->where('code', $request->input('coupon_code'))->first();
            }

            $order = new Order();
            $order->user_id = $user->id;
            $order->total_amount = $total;
            $order->payment_method = 'الدفع عند الاستلام';
            $order->coupon_id = $coupon->id ?? $coupon;
            $order->address = $request->input('address');
            $order->save();
            //     dd($items->count(), $items->toArray());
            foreach ($items as $item) {
                OrderItem::query()->create([
                    'order_id' => $order->id,
                    'product_id' => $item->product->id,
                    'quantity' => $item->quantity,
                    'size' => $item->size,
                ]);
                $item->product->decrement('quantity', $item->quantity);
            }
            // جلب السلة الخاصة بالمستخدم
            $cart = Cart::where('user_id', Auth::id())->first();
            // $item = $cart->item;

            if ($cart) {
                //  (جميع العناصر من السلة)
                CartItem::where('cart_id', $cart->id)->delete();
            }
        });

        return redirect()->route('order.index')->with('success', ' Order is add');
    }
    public function show($id)
    {

        $user = Auth::user();
        $order = Order::query()
            ->where('id', $id)
            ->with('items.product')
            ->with('coupon')
            ->first();
        //     dd($order);
        $items = $order->items;
        $total = $items->sum(function ($item) {
            return $item->quantity * $item->product->price;
        });

        $discount = 0;
        if ($order->coupon) {
            $coupon = Coupon::query()->where('id', $order->coupon_id)->first();
            $discount = applyCouponforview($coupon->code, $total);
        }

        //     dd($items);
        return view('user.order.show', compact('order', 'items', 'discount', 'total'));
    }
    public function update(Request $request, $id) {}
    public function destroy($id)
    {
        $user = Auth::user();

        $order = Order::query()
            ->with('items.product')
            ->find($id);
        $items = $order->items;
        //  dd($items);
        if (!$order) {
            return redirect()->back()->with('error', 'الطلب غير موجود');
        }
        foreach ($items as $item) {
            $item->product->increment('quantity', $item->quantity);
        }
        $order->delete();
        return redirect()->back()->with('success', ' تم حذف الطلب بنجاح ');
    }
}
