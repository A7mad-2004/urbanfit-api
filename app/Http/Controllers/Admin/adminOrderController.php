<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Models\Order;
use Illuminate\Http\Request;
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

    public function invoice(int $id)
    {
        // نفس منطق show بالضبط، بس بدل ما نعرض صفحة، منولّد ملف PDF ونرجعه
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

       

        return redirect()->route('AdminOrders.show', $order->id)->with('success', );
    }
}
