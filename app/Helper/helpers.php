<?php

use App\Models\Coupon;
use App\Models\Product;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
function image_upload($destination_image, $path, $old_file = null)
{
    // 1️التحقق من وجود الصورة
    if (!$destination_image || !$destination_image->isValid()) {
        return false;
    }

    // 2️ حذف الصورة القديمة إذا وجدت
    if ($old_file && Storage::disk('Product')->exists($old_file)) {
        Storage::disk('Product')->delete($old_file);
    }

    // 3  توليد اسم فريد (أطول عشان ما يتكرر)
    $filename = time() . '_' . Str::random(10) . '.' . $destination_image->getClientOriginalExtension();

    // 4️ تخزين الصورة وإرجاع المسار
    return $destination_image->storeAs($path, $filename, 'Product');
}

function applyCoupon($code,$total){

    $coupon = Coupon::query()->where('code', $code)->first();



    //  حساب الخصم (نسبة مئوية)
    $discount = ($total * $coupon->discount_amount) / 100;


    // إنقاص عدد الاستخدامات
    $coupon->decrement('limited_order');

    //  إرجاع السعر بعد الخصم
    return $total - $discount;
}
function applyCouponforview($code,$total){

    $coupon = Coupon::query()->where('code', $code)->first();

    // ✅ حساب الخصم (نسبة مئوية)
    $discount = ($total * $coupon->discount_amount) / 100;

    // ✅ إرجاع السعر بعد الخصم
    return $discount;
}



