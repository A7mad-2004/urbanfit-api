<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\OrderStatusMail;
use App\Models\Coupon;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Mpdf\Mpdf;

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

        return response()->json([
            'success' => true,
            'message' => 'تم جلب الطلبات بنجاح',
            'data' => [
                'orders' => $orders->getCollection()->map(fn($order) => $this->formatOrder($order))->values(),
                'pagination' => [
                    'current_page' => $orders->currentPage(),
                    'last_page' => $orders->lastPage(),
                    'total' => $orders->total(),
                ],
            ],
        ], 200);
    }
     public function show(int $id){

        /** @var Order $order */
        $order = Order::query()
        ->with(['user', 'items.product', 'coupon'])
        ->findOrFail($id);
        $items = $order->items;

        $total = $items->sum(function ($item) {
            return $item->quantity * ($item->product->price ?? 0); // المنتج ممكن يكون محذوف
        });

        $discount = 0;
        if ($order->coupon) {
            $coupon = Coupon::query()->where('id', $order->coupon_id)->first();
            $discount = applyCouponforview($coupon->code, $total);
        }
        return response()->json([
            'success' => true,
            'message' => 'تم جلب الطلب بنجاح',
            'data' => [
                'order' => array_merge($this->formatOrder($order), [
                    'subtotal' => (float) $total,
                    'discount' => (float) $discount,
                    'coupon' => $order->coupon ? [
                        'code' => $order->coupon->code,
                        'discount_amount' => (float) $order->coupon->discount_amount,
                    ] : null,
                    'items' => $items->map(fn($item) => [
                        'id' => $item->id,
                        'quantity' => (int) $item->quantity,
                        'size' => $item->size,
                        'product' => $item->product ? [
                            'id' => $item->product->id,
                            'name' => $item->product->name,
                            'price' => (float) $item->product->price,
                            'image_url' => $item->product->image_path
                                ? asset('storage/' . $item->product->image_path)
                                : null,
                        ] : null,
                    ])->values(),
                ]),
            ],
        ], 200);
    }

    public function invoice(int $id)
    {
        // نفس منطق show بالضبط، بس بدل ما نعرض صفحة، منولّد ملف PDF ونرجعه
        $order = Order::query()
        ->with(['user', 'items.product', 'coupon'])
        ->findOrFail($id);
        $items = $order->items;

        $total = $items->sum(function ($item) {
            return $item->quantity * ($item->product->price ?? 0); // المنتج ممكن يكون محذوف
        });

        $discount = 0;
        if ($order->coupon) {
            $coupon = Coupon::query()->where('id', $order->coupon_id)->first();
            $discount = applyCouponforview($coupon->code, $total);
        }

        // بيحول view admin.order.invoice لملف PDF (mPDF بيدعم العربي والاتجاه RTL بشكل صحيح من نفسه)
        $mpdf = new Mpdf([
            'mode' => 'ar',
            'directionality' => 'rtl',
            'default_font' => 'dejavusans',
        ]);

        $html = view('admin.order.invoice', compact('order', 'total', 'discount'))->render();
        
        $mpdf->WriteHTML($html);

        return response($mpdf->Output('invoice-' . $order->id . '.pdf', 'S'), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="invoice-' . $order->id . '.pdf"',
        ]);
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

        // إيميل للزبون إذا الحالة تغيّرت فعلاً (قبول أو إلغاء)
        // لو الإيميل فشل ما بنوقف تغيير الحالة، بس بنسجّل الخطأ
        if ($order->wasChanged('status') && $order->user?->email) {
            try {
                Mail::to($order->user->email)->send(new OrderStatusMail($order));
            } catch (\Throwable $e) {
                Log::warning("Order #{$order->id} status mail failed: " . $e->getMessage());
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'تم تحديث حالة الطلب بنجاح',
            'data' => [
                'order' => $this->formatOrder($order),
            ],
        ], 200);
    }

    // شكل الطلب اللي بيوصل للفرونت
    private function formatOrder(Order $order): array
    {
        return [
            'id' => $order->id,
            'status' => $order->status,
            'total_amount' => (float) $order->total_amount,
            'payment_method' => $order->payment_method,
            'address' => $order->address,
            'created_at' => $order->created_at,
            'user' => $order->user ? [
                'id' => $order->user->id,
                'name' => $order->user->name,
                'email' => $order->user->email,
                'phone' => $order->user->phone,
            ] : null,
        ];
    }
}
