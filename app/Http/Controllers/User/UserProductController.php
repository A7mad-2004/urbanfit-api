<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Awais69735\Recommendation\Facades\Recommendation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserProductController extends Controller
{
    //
    public function show($id)
    {
        // الراوت مفتوح للكل، فلازم نحدد sanctum عشان نعرف المستخدم إذا مسجل
        $user = Auth::guard('sanctum')->user();
        $product = Product::query()->with('category')->findOrFail($id);
        if ($user) {
            $product->trackView($user);
        }
        // المنتجات الرائجة
        // دوال المكتبة بترجع RecommendationResult، والمنتج نفسه جوا model
        $trending = Recommendation::trending('week', 4)->pluck('model');
        // حسب الفئة
        $categoryRecommendations = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id) // استبعاد المنتج الحالي
            ->inRandomOrder() // ترتيب عشوائي لكي لا تظهر نفس المنتجات دائماً
            ->take(4) // جلب 4 منتجات من نفس الفئة
            ->get();
        // حسب التعاونية
        $recommendations = Recommendation::itemBased($product, 10)->pluck('model');

        // لو ما في توصيات يعني المنتج جديد رجعلو توصيات عامة (بدون المنتج الحالي)
        if ($recommendations->isEmpty()) {
            $recommendations = Product::popular(5)
                ->pluck('model')
                ->where('id', '!=', $product->id)
                ->take(4);
        }
        return response()->json([
            'success' => true,
            'data' => [
                'product' => $this->formatProduct($product),
                'recommendations' => $recommendations->values()->map(fn($item) => $this->formatProduct($item)),
                'categoryRecommendations' => $categoryRecommendations->map(fn($item) => $this->formatProduct($item)),
                'trending' => $trending->map(fn($item) => $this->formatProduct($item)),
            ],
        ]);
    }
    public function edit($id)
    {
        // 1. جلب عنصر السلة (مع التأكد أنه يخص المستخدم الحالي)
        $cart_item = CartItem::query()->where('id', $id)->with('product.category')
            ->whereHas('cart', function ($query) {
                $query->where('user_id', Auth::id());
            })
            ->first();

        // 2. التحقق: إذا لم يوجد عنصر السلة، أرجع خطأ 404
        if (!$cart_item) {
            return response()->json([
                'success' => false,
                'message' => 'عنصر السلة غير موجود أو لا تملك صلاحية الوصول إليه'
            ], 404);
        }

        // 3. التحقق: إذا كان المنتج المرتبط محذوفاً
        if (!$cart_item->product) {
            return response()->json([
                'success' => false,
                'message' => 'المنتج المرتبط بهذا العنصر لم يعد موجوداً'
            ], 404);
        }

        // 4. إرجاع البيانات كـ JSON
        return response()->json([
            'success' => true,
            'data' => [
                'cart_item' => [
                    'id' => $cart_item->id,
                    'quantity' => (int) $cart_item->quantity,
                    'size' => $cart_item->size,
                ],
                'product' => $this->formatProduct($cart_item->product),
            ]
        ], 200);
    }
    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'quantity' => 'required|integer|min:1',
            'size' => 'nullable|string|max:50',
        ], [
            'quantity.required' => 'الرجاء إدخال الكمية',
            'quantity.min' => 'الكمية لازم تكون 1 على الأقل',
        ]);
        $quantity = $data['quantity'];
        // إذا ما انبعت مقاس بنخلي المقاس القديم
        $size = $data['size'] ?? null;

        $cart_item = CartItem::query()->where('id', $id)->with('product.category')
            ->whereHas('cart', function ($query) {
                $query->where('user_id', Auth::id());
            })->first();

        // عنصر السلة مش موجود أو مش تبع هالمستخدم
        if (!$cart_item) {
            return response()->json([
                'success' => false,
                'message' => 'عنصر السلة غير موجود أو لا تملك صلاحية الوصول إليه'
            ], 404);
        }

        // المنتج المرتبط انحذف
        $product = $cart_item->product;
        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'المنتج المرتبط بهذا العنصر لم يعد موجوداً'
            ], 404);
        }

        if ($product->quantity < $quantity) {
            return response()->json([
                'success' => false,
                'message' => 'المنتج متبقي فقط ' . $product->quantity . ' قطعة'
            ], 422);
        }

        $cart_item->update([
            'quantity' => $quantity,
            'size' => $size ?? $cart_item->size,
        ]);

        // نفس شكل رد edit
        return response()->json([
            'success' => true,
            'message' => 'تم التحديث بنجاح',
            'data' => [
                'cart_item' => [
                    'id' => $cart_item->id,
                    'quantity' => (int) $cart_item->quantity,
                    'size' => $cart_item->size,
                ],
                'product' => $this->formatProduct($product),
            ]
        ], 200);
    }

    // شكل المنتج اللي بيوصل للفرونت (نفس الـ interface Product بصفحة /User/product/[id])
    private function formatProduct(Product $product): array
    {
        return [
            'id' => $product->id,
            'name' => $product->name,
            'description' => $product->description,
            'price' => (float) $product->price,
            'size' => $product->size,
            'quantity' => (int) $product->quantity,
            'sku' => $product->sku ?? null,
            'image_url' => $product->image_path
                ? asset('storage/' . $product->image_path)
                : null,
            'created_at' => $product->created_at?->toIso8601String(),
            'category' => $product->category ? [
                'id' => $product->category->id,
                'name' => $product->category->name,
            ] : null,
        ];
    }
}
