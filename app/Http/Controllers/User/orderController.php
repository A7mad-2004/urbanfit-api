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
    // الحالات الموجودة في جدول orders (enum)
    private const STATUSES = ['قيد_المراجعة', 'مقبول', 'مرفوض', 'مرجع', 'ملغي'];

    // GET /api/orders?status=قيد_المراجعة&page=1
    // طلبات المستخدم الحالي فقط، 10 بكل صفحة
    public function index(Request $request)
    {
        $status = $request->input('status');
        if ($status && !in_array($status, self::STATUSES, true)) {
            $status = null;
        }

        $orders = Order::query()
            ->with('items.product')
            ->where('user_id', $request->user()->id)
            ->when($status, fn($query) =>
            $query->where(
                'status',
                $status
            ))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return response()->json([
            'success' => true,
            'data' => [
                'orders' => $orders->getCollection()->map(fn($order) => $this->formatOrder($order))->values(),
                'pagination' => [
                    'current_page' => $orders->currentPage(),
                    'last_page' => $orders->lastPage(),
                    'total' => $orders->total(),
                ],
            ],
        ]);
    }

    // POST /api/orders  { address, coupon_code? }
    // المجموع بينحسب هون من السلة، مش من الفرونت
    public function store(Request $request)
    {
        $data = $request->validate([
            'address' => 'required|string|max:255',
            'coupon_code' => 'nullable|string',
        ], [
            'address.required' => 'الرجاء إدخال عنوان التوصيل',
        ]);

        $user = $request->user();
        $cart = Cart::query()->with('items.product')->where('user_id', $user->id)->first();

        if (!$cart || $cart->items->isEmpty()) {
            return response()->json(['success' => false, 'message' => 'السلة فارغة'], 422);
        }

        $items = $cart->items;

        foreach ($items as $item) {
            if (!$item->product) {
                return response()->json(['success' => false, 'message' => 'أحد المنتجات في السلة لم يعد متوفراً'], 422);
            }
            if ($item->quantity > $item->product->quantity) {
                return response()->json([
                    'success' => false,
                    'message' => 'المنتج (' . $item->product->name . ') الكمية المتبقية ' . $item->product->quantity,
                ], 422);
            }
        }

        $subtotal = $items->sum(fn($item) => $item->quantity * $item->product->price);

        $coupon = null;
        if (!empty($data['coupon_code'])) {
            $coupon = Coupon::query()->where('code', $data['coupon_code'])->first();
            if (!$coupon) {
                return response()->json(['success' => false, 'message' => 'الكوبون غير موجود'], 422);
            }
            if ($coupon->limited_order <= 0) {
                return response()->json(['success' => false, 'message' => 'الكوبون منتهي الصلاحية'], 422);
            }
        }

        $order = DB::transaction(function () use ($data, $items, $user, $cart, $coupon, $subtotal) {
            $total = $subtotal;
            if ($coupon) {
                $total = $subtotal - ($subtotal * $coupon->discount_amount) / 100;
                $coupon->decrement('limited_order');
                $coupon->increment('used_count'); // مرات استخدام الكوبون
            }

            $order = Order::create([
                'user_id' => $user->id,
                'total_amount' => round($total, 2),
                'payment_method' => 'الدفع عند الاستلام',
                'coupon_id' => $coupon?->id,
                'address' => $data['address'],
            ]);

            foreach ($items as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product->id,
                    'quantity' => $item->quantity,
                    'size' => $item->size,
                ]);
                $item->product->trackPurchase($user); // تسجيل تفاعل شراء
                $item->product->decrement('quantity', $item->quantity);
            }

            CartItem::where('cart_id', $cart->id)->delete();

            return $order;
        });

        return response()->json([
            'success' => true,
            'message' => 'تم إتمام الطلب بنجاح',
            'data' => ['order_id' => $order->id],
        ], 201);
    }

    // GET /api/orders/{id}
    public function show(Request $request, $id)
    {
        $order = Order::query()
            ->with(['items.product', 'coupon'])
            ->where('user_id', $request->user()->id)
            ->find($id);

        if (!$order) {
            return response()->json(['success' => false, 'message' => 'الطلب غير موجود'], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $this->formatOrder($order, true),
        ]);
    }

    // DELETE /api/orders/{id}
    // إلغاء الطلب: بيصير ملغي وبترجع الكميات للمخزون (مسموح بس لما يكون قيد_المراجعة)
    public function destroy(Request $request, $id)
    {
        $order = Order::query()
            ->with(['items.product', 'coupon'])
            ->where('user_id', $request->user()->id)
            ->find($id);

        if (!$order) {
            return response()->json(['success' => false, 'message' => 'الطلب غير موجود'], 404);
        }

        if ($order->status !== 'قيد_المراجعة') {
            return response()->json(['success' => false, 'message' => 'لا يمكن إلغاء طلب تمت معالجته'], 422);
        }

        DB::transaction(function () use ($order) {
            foreach ($order->items as $item) {
                $item->product?->increment('quantity', $item->quantity);
            }
            $order->coupon?->increment('limited_order');
            $order->coupon?->decrement('used_count'); // الطلب انلغى فالاستخدام ما بينحسب
            $order->update(['status' => 'ملغي']);
        });

        return response()->json([
            'success' => true,
            'message' => 'تم إلغاء الطلب بنجاح',
            'data' => $this->formatOrder($order->fresh(['items.product', 'coupon'])),
        ]);
    }

    // شكل الطلب اللي بيوصل للفرونت
    // $detailed = true لصفحة تفاصيل الطلب (عنوان، دفع، كوبون، خصم)
    private function formatOrder(Order $order, bool $detailed = false): array
    {
        $items = $order->items->map(fn($item) => [
            'id' => $item->id,
            'quantity' => $item->quantity,
            'size' => $item->size,
            'product' => $item->product ? [
                'id' => $item->product->id,
                'name' => $item->product->name,
                'price' => (float) $item->product->price,
                'image_url' => $item->product->image_path
                    ? asset('storage/' . $item->product->image_path)
                    : null,
            ] : null,
        ])->values();

        $result = [
            'id' => $order->id,
            'status' => $order->status ?? 'قيد_المراجعة',
            'total_amount' => (float) $order->total_amount,
            'created_at' => $order->created_at?->toIso8601String(),
            'items_count' => $order->items->count(),
            'total_quantity' => (int) $order->items->sum('quantity'),
            'items' => $items,
        ];

        if ($detailed) {
            $subtotal = (float) $order->items->sum(
                fn($item) => $item->quantity * ($item->product->price ?? 0)
            );

            $result['address'] = $order->address;
            $result['payment_method'] = $order->payment_method;
            $result['subtotal'] = round($subtotal, 2);
            // الخصم = الفرق بين المجموع قبل الكوبون والمبلغ المحفوظ بالطلب
            $result['discount'] = $order->coupon
                ? round(max(0, $subtotal - (float) $order->total_amount), 2)
                : 0;
            $result['coupon'] = $order->coupon ? [
                'code' => $order->coupon->code,
                'discount_amount' => (float) $order->coupon->discount_amount,
            ] : null;
        }

        return $result;
    }
}
