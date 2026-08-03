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

        return view('admin.Coupon.index', compact('coupons', 'code'));
    }

    public function create()
    {
        return view('admin.Coupon.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'code'            => 'required|string|max:255|unique:coupons,code',
            'discount_amount' => 'required|numeric|min:0|max:100',
            'limited_order'   => 'required|integer|min:0',
        ]);

        Coupon::create($data);

        return redirect()->route('coupons.index')->with('success', 'تم إضافة الكوبون بنجاح');
    }

    public function edit($id)
    {
        $coupon = Coupon::findOrFail($id);

        return view('admin.Coupon.edit', compact('coupon'));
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

        return redirect()->route('coupons.index')->with('success', 'تم تحديث الكوبون بنجاح');
    }

    public function destroy($id)
    {
        $coupon = Coupon::findOrFail($id);
        $coupon->delete();

        return redirect()->route('coupons.index')->with('success', 'تم حذف الكوبون بنجاح');
    }
}
