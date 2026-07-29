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
            ->when($sort === 'price_asc', function (Builder $query) {
                $query->orderBy('price', 'asc');
            })
            ->when($sort === 'price_desc', function (Builder $query) {
                $query->orderBy('price', 'desc');
            })
            ->when($sort === 'latest', function (Builder $query) {
                $query->latest();
            })
            ->paginate(4)
            ->withQueryString();

        $categories = Category::query()->get();

        return view('User.Shop.index', compact('products', 'categories', 'name', 'category_id', 'sort', 'tab'));
    }
}
