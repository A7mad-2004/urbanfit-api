<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Coupon;
use App\Models\Product;
use Awais69735\Recommendation\Enums\InteractionType;
use Awais69735\Recommendation\Facades\Recommendation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Log;

class cartController extends Controller
{


    public function index(Request $request)
    {
        $user = $request->user();

        $cart = Cart::query()->with(['items.product'])
            ->where('user_id', $user->id)
            ->first();
        // collection
        // dd($cart);
        if (!$cart) {
            // نفس شكل الرد تحت عشان الفرونت بيقرأ res.data.data.items
            return response()->json([
                'stutas' => true,
                'data' => ['items' => [], 'total' => 0],
            ]);
        } else {
            // المنتجات المحذوفة بنشيلها من السلة عشان ما يصير خطأ
            $items = $cart->items->filter(fn($item) => $item->product)->values();

            // رابط الصورة الكامل للفرونت
            $items->each(fn($item) => $item->product->setAttribute(
                'image_url',
                $item->product->image_path ? asset('storage/' . $item->product->image_path) : null
            ));

            $total = $items->sum(function ($item) {
                return  $item->quantity * $item->product->price;
            });
            // استخراج الاي ديز منتجات الموجودة في السلة المستخدم
            // $recommendations = collect();
            // $cartProductIds = $cart->items->pluck('product_id')->toArray();
            // foreach ($items as $item) {

            //     if (!$item->product) {
            //         continue;
            //     }

            //     $suggestions = Recommendation::itemBased(
            //         $item->product,
            //         4
            //     );

            //     $recommendations = $recommendations->merge($suggestions);
            // }
            // //  استبعاد المنتجات التي في السلة أصلاً من التوصيات
            // $recommendations = $recommendations
            //     ->whereNotIn('id', $cartProductIds)
            //     ->unique('id')
            //     ->take(4)
            //     ->values();

            // // لو ما في توصيات يعني المستخدم جديد رجعلو توصيات عامة 
            // if ($recommendations->isEmpty()) {
            //     $recommendations = Product::getPopular(4);
            // }
            return response()->json(
                [
                    'stutas' => true,
                    'message ' => "تم جلب البيانات بنجاح",
                    'data' => [
                        'items' => $items,
                        'total' => $total,
                        // 'recommendations' => $recommendations,
                    ],
                ],
                200
            );
            // return view('User.Cart.cart', compact('items', 'total', 'recommendations'));
        }
    }
    public function store(Request $request, $id)
    {

        $product = Product::findOrFail($id);
        $user = $request->user();

        // 1. التحقق من البيانات (كمية اختيارية، مقاس اختياري)
        $data = $request->validate([
            'size' => 'nullable|string',
            'quantity' => 'nullable|integer|min:1',
        ]);

        // 2. التحقق من توفر الكمية
        $quantity = $data['quantity'] ?? 1;
        $size = $data['size'] ?? "M"; // مقاس افتراضي

        if ($product->quantity < $quantity) {
            return response()->json([
                'success' => false,
                'message' => 'المنتج متبقي فقط ' . $product->quantity . ' قطعة'
            ], 400);
        }

        // 3. جلب أو إنشاء السلة
        $cart = Cart::firstOrCreate(['user_id' => $user->id]);

        // 4. التحقق من وجود المنتج مسبقاً
        $existingItem = CartItem::where('cart_id', $cart->id)
            ->where('product_id', $product->id)
            ->first();

        if ($existingItem) {
            return response()->json([
                'success' => false,
                'message' => 'المنتج مضاف إلى السلة مسبقاً'
            ], 409); // 409 Conflict
        }

        // 5. إضافة المنتج للسلة وتسجيل التفاعل
        CartItem::create([
            'cart_id' => $cart->id,
            'product_id' => $product->id,
            'size' => $size,
            'quantity' => $quantity,
        ]);


        $product->trackInteraction(
            InteractionType::ADDED_TO_CART,
            $user
        );

        return response()->json([
            'success' => true,
            'message' => 'تم إضافة المنتج للسلة بنجاح'
        ], 201);
    }

    public function clear(Request $request)
    {
        $user = $request->user();
        // جلب السلة الخاصة بالمستخدم
        $cart = Cart::where('user_id', $user->id);
        // $item = $cart->item;

        if ($cart) {
            //  (جميع العناصر من السلة)
            CartItem::where('cart_id', $cart->id)->delete();

            // أو: $cart->items()->delete();
        }

        return response()->json(
            [
                'success' => true,
                'message' => 'تم تفريغ السلة بنجاح',
                'lacation' => 'cart.index',

            ],
            200
        );
        // return redirect()->route('cart.index')->with('success', ' تم تفريغ السلة بنجاح');
    }
    public function remove(Request $request, $id)
    {
        $user = $request->user();
        //  البحث عن العنصر في السلة
        $cartItem = CartItem::where('id', $id)
            ->whereHas('cart', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->first();

        if (! $cartItem) {
            return response()->json([
                'success' => false,
                'message' => 'المنتج غير موجود في السلة',
            ], 404);
        }

        //  حذف العنصر
        $cartItem->delete();
        return response()->json([
            'success' => true,
            'message' => 'تم حذف المنتج من السلة',
        ]);
    }
    public function apply(Request $request)
    {
        $data = $request->validate([
            'coupon_code' => 'required|string',
            'total' => 'required|numeric',
        ]);

        $coupon = Coupon::query()->where('code', $data['coupon_code'])->first();
        if (!$coupon) {
            return response()->json([
                'valid' => false,
                'message' => 'الكود غير موجود',
            ], 422);
        }

        // تحقق من صلاحية الكود
        if ($coupon->limited_order <= 0) {
            return response()->json([
                'valid' => false,
                'message' => 'انتهت صلاحية الكود',
            ], 422);
        }

        $total = $data['total'];
        $discount = applyCouponforview($coupon->code, $total);
        $newTotal = $total - $discount;

        return response()->json([
            'valid' => true,
            'message' => 'تم تطبيق الكوبون بنجاح',
            'total' => round($total, 2),
            'discount' => round($discount, 2),
            'new_total' => round($newTotal, 2),
        ]);
    }
}
