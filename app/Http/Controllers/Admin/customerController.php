<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class customerController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $customers = User::query()
            ->where('role', 'user')
            ->when($search, function (Builder $query) use ($search) {
                $query->where(function (Builder $query) use ($search) {
                    $query->where('name', 'like', '%' . $search . '%')
                        ->orWhere('email', 'like', '%' . $search . '%')
                        ->orWhere('phone', 'like', '%' . $search . '%');
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return response()->json([
            'success' => true,
            'message' => 'تم جلب العملاء بنجاح',
            'data' => [
                'customers' => $customers->getCollection()->map(fn($customer) => $this->formatCustomer($customer))->values(),
                'pagination' => [
                    'current_page' => $customers->currentPage(),
                    'last_page' => $customers->lastPage(),
                    'total' => $customers->total(),
                ],
            ],
        ], 200);
    }

    public function show(int $id)
    {
        $customer = User::query()
            ->where('role', 'user')
            ->findOrFail($id);

        $orders = $customer->orders()
            ->where('status', 'مقبول') // الطلبات المقبولة بس
            ->with('items')
            ->latest()
            ->paginate(10);

        return response()->json([
            'success' => true,
            'message' => 'تم جلب بيانات العميل بنجاح',
            'data' => [
                'customer' => $this->formatCustomer($customer),
                'orders' => $orders->getCollection()->map(fn($order) => [
                    'id' => $order->id,
                    'status' => $order->status,
                    'total_amount' => (float) $order->total_amount,
                    'total_quantity' => (int) $order->items->sum('quantity'),
                    'created_at' => $order->created_at,
                ])->values(),
                'pagination' => [
                    'current_page' => $orders->currentPage(),
                    'last_page' => $orders->lastPage(),
                    'total' => $orders->total(),
                ],
            ],
        ], 200);
    }

    // شكل العميل اللي بيوصل للفرونت
    private function formatCustomer(User $customer): array
    {
        // طلبات هالعميل المقبولة بس (نفس طريقة الداشبورد)
        $orders = Order::where('user_id', $customer->id)->where('status', 'مقبول');

        $orders_count = $orders->count();
        $total = $orders->sum('total_amount');
        $items_count = OrderItem::whereIn('order_id', $orders->pluck('id'))->sum('quantity');

        return [
            'id' => $customer->id,
            'name' => $customer->name,
            'email' => $customer->email,
            'phone' => $customer->phone,
            'orders_count' => $orders_count,
            'items_count' => (int) $items_count,
            'total_spent' => (float) $total,
            'created_at' => $customer->created_at,
        ];
    }
}
