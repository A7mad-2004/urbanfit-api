<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class couponController extends Controller
{
    public function index(Request $request)
    {
        $code = $request->input('code');

        $coupons = Coupon::query()
            ->when($code, function (Builder $query) use ($code) {
                $query->where('code', 'like', '%' . $code . '%');
            })
            ->latest()
            ->paginate(8);

        return response()->json([
            'success' => true,
            'message' => 'تم جلب الكوبونات بنجاح',
            'data' => [
                'coupons' => $coupons->getCollection()->map(fn($coupon) => $this->formatCoupon($coupon))->values(),
                'pagination' => [
                    'current_page' => $coupons->currentPage(),
                    'last_page' => $coupons->lastPage(),
                    'total' => $coupons->total(),
                ],
            ],
        ], 200);
    }

    public function create()
    {
        // ما في بيانات لازمة لفورم الإضافة
        return response()->json([
            'success' => true,
            'data' => [],
        ], 200);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'code'            => 'required|string|max:255|unique:coupons,code',
            'discount_amount' => 'required|numeric|min:0|max:100',
            'limited_order'   => 'required|integer|min:0',
        ]);

        $coupon = Coupon::create($data);

        return response()->json([
            'success' => true,
            'message' => 'تم إضافة الكوبون بنجاح',
            'data' => [
                'coupon' => $this->formatCoupon($coupon),
            ],
        ], 201);
    }

    public function edit($id)
    {
        $coupon = Coupon::findOrFail($id);

        return response()->json([
            'success' => true,
            'message' => 'تم جلب بيانات الكوبون بنجاح',
            'data' => [
                'coupon' => $this->formatCoupon($coupon),
            ],
        ], 200);
    }

    public function update(Request $request, $id)
    {
        $coupon = Coupon::findOrFail($id);

        $data = $request->validate([
            'code'            => 'required|string|max:255|unique:coupons,code,' . $coupon->id,
            'discount_amount' => 'required|numeric|min:0|max:100',
            'limited_order'   => 'required|integer|min:0',
        ]);

        $coupon->update($data);

        return response()->json([
            'success' => true,
            'message' => 'تم تحديث الكوبون بنجاح',
            'data' => [
                'coupon' => $this->formatCoupon($coupon),
            ],
        ], 200);
    }

    public function destroy($id)
    {
        $coupon = Coupon::findOrFail($id);
        $coupon->delete();

        return response()->json([
            'success' => true,
            'message' => 'تم حذف الكوبون بنجاح',
        ], 200);
    }

    // شكل الكوبون اللي بيوصل للفرونت
    private function formatCoupon(Coupon $coupon): array
    {
        return [
            'id' => $coupon->id,
            'code' => $coupon->code,
            'discount_amount' => (float) $coupon->discount_amount,
            'limited_order' => (int) $coupon->limited_order,
            'used_count' => (int) $coupon->used_count,
            'created_at' => $coupon->created_at,
        ];
    }
}
