<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class shopController extends Controller
{
    public function index(Request $request)
    {
        $name = $request->input('name');
        $category_id = $request->input('category_id');
        $sort = $request->input('sort', 'latest');
        $tab = $request->input('tab', 'all');

        $bestSellerIds = collect();
        if ($tab === 'bestsellers') {
            $bestSellerIds = OrderItem::query()
                ->selectRaw('product_id, SUM(quantity) as total_sold')
                ->whereHas('order')
                ->groupBy('product_id')
                ->orderByDesc('total_sold')
                ->pluck('product_id');
        }

        $products = Product::query()
            ->with('category:id,name')
            ->where('quantity', ">",0)
            ->when($name, function (Builder $query) use ($name) {
                $query->where('name', 'like', '%' . $name . '%');
            })
            ->when($category_id, function (Builder $query) use ($category_id) {
                $query->where('category_id', $category_id);
            })
            ->when($tab === 'bestsellers', function (Builder $query) use ($bestSellerIds) {
                $query->whereIn('id', $bestSellerIds);
            })
            ->when($tab === 'featured', function (Builder $query) {
                $query->where('is_featured', true);
            })
            // ترتيب حسب السعر: asc (من الأقل) أو desc (من الأعلى)
            ->when(in_array($sort, ['asc', 'desc'], true), function (Builder $query) use ($sort) {
                $query->orderBy('price', $sort);
            })
         
            ->when($sort === 'latest', function (Builder $query) {
                $query->latest();
            })
            ->paginate(10)
            ->withQueryString();

        $categories = Category::query()->get(['id', 'name']);

        // نفس الشكل اللي بتقرأه صفحة /User/shop بالفرونت
        return response()->json([
            'success' => true,
            'data' => [
                'products' => $products->getCollection()->map(fn($product) => [
                    'id' => $product->id,
                    'name' => $product->name,
                    'price' => (float) $product->price,
                    'size' => $product->size,
                    'quantity' => (int) $product->quantity,
                    'is_featured' => (bool) $product->is_featured,
                    'image_url' => $product->image_path
                        ? asset('storage/' . $product->image_path)
                        : null,
                    'category' => $product->category ? [
                        'id' => $product->category->id,
                        'name' => $product->category->name,
                    ] : null,
                ])->values(),
                'categories' => $categories,
                'pagination' => [
                    'current_page' => $products->currentPage(),
                    'last_page' => $products->lastPage(),
                    'total' => $products->total(),
                ],
            ],
        ]);
    }
}
