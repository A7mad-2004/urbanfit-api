<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Storage;

class productController extends Controller
{
    //
    public function index(Request $request)
    {
        $name = $request->input('name');
        $category_id = $request->input('category_id');
        $sort = $request->input('sort', 'latest');
        $status = $request->input('status', 'active');
        $products = Product::query()
            ->when($name, function (Builder $query) use ($name) {
                $query->where('name', 'like', '%' . $name . '%');
            })
            ->when($category_id, function (Builder $query) use ($category_id) {
                $query->where('category_id', $category_id);
            })
            ->when($request->filled('status'), function (Builder $query) use ($status) {
                $query->where('status', $status);
            })
            ->when(in_array($sort, ['asc', 'desc'], true), function (Builder $query) use ($sort) {
                $query->orderBy('price', $sort);
            })
            ->when($sort === 'latest', function (Builder $query) {
                $query->latest();
            })
            ->get();
        $categories = Category::query()->get();
        return response()->json([
            'success' => true,
            'message' => 'تم جلب المنتجات بنجاح',
            'data' => [
                'categories' => $categories,
                'products' => $products->map(fn($product) => $this->formatProduct($product))->values()
            ]
        ], 200);
    }
    public function formatProduct($product)
    {
        $result = [
            'id' => $product->id,
            'name' => $product->name,
            'status' => $product->status,
            'price' => (float) $product->price,
            'size' => $product->size,
            'created_at' => $product->created_at,
            'quantity' => (int) $product->quantity,
            'image_url' => $product->image_path
                ? asset('storage/' . $product->image_path)
                : null,
        ];
        return $result;
    }
    public function create()
    {
        $categories = Category::query()->get();
        return response()->json([
            'success' => true,
            'message' => 'تم جلب التصنيفات بنجاح',
            'data' => [
                'categories' => $categories,
            ]
        ], 200);
    }
    public function store(Request $request)
    {

        $data = $request->validate([
            'name'  => 'required',
            'description'  => 'required',
            'price'  => 'required|integer',
            'size'  => 'nullable|string|max:50',
            'category_id'  => 'required',
            'quantity'  => 'required|integer',
            'image_path' => 'required|image|max:2048',
        ]);


        $imagePath = image_upload($request->file('image_path'), 'products');


        // add new product
        $Product = new Product();
        $Product->name = $data['name'];
        $Product->description = $data['description'];
        $Product->price = $data['price'];
        $Product->size = $data['size'] ?? null;
        $Product->quantity = $data['quantity'];
        $Product->category_id = $data['category_id'];
        $Product->image_path = $imagePath;
        $Product->is_featured = $request->boolean('is_featured');
        $Product->save();
        $Product->refresh(); // عشان نجيب القيم الافتراضية من الداتابيز زي status
        return response()->json([
            'success' => true,
            'message' => 'تم إضافة المنتج بنجاح',
            'data' => [
                'product' => $this->formatProduct($Product),
            ]
        ], 201);
    }
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::query()->get();

        return response()->json([
            'success' => true,
            'message' => 'تم جلب بيانات المنتج بنجاح',
            'data' => [
                // الحقول الإضافية لازمة لتعبئة فورم التعديل
                'product' => array_merge($this->formatProduct($product), [
                    'description' => $product->description,
                    'category_id' => $product->category_id,
                    'is_featured' => $product->is_featured,
                ]),
                'categories' => $categories,
            ]
        ], 200);
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $data = $request->validate([
            'name' => 'required',
            'description' => 'required',
            'price' => 'required|integer',
            'size' => 'nullable|string|max:50',
            'category_id' => 'required',
            'quantity' => 'required|integer',
            'image_path' => 'nullable|image|max:2048',
        ]);

        $imagePath = $product->image_path;

        if ($request->hasFile('image_path')) {
            $imagePath = image_upload($request->file('image_path'), 'products', $product->image_path);
        }

        $product->update([
            'name' => $data['name'],
            'description' => $data['description'],
            'price' => $data['price'],
            'size' => $data['size'] ?? null,
            'category_id' => $data['category_id'],
            'quantity' => $data['quantity'],
            'image_path' => $imagePath,
            'is_featured' => $request->boolean('is_featured'),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'تم تحديث المنتج بنجاح',
            'data' => [
                'product' => $this->formatProduct($product),
            ]
        ], 200);
    }

    public function show($id)
    {
        $product = Product::query()->with('category')->findOrFail($id);
        return response()->json([
            'success' => true,
            'message' => 'تم جلب المنتج بنجاح',
            'data' => [
                'product' => array_merge($this->formatProduct($product), [
                    'description' => $product->description,
                    'category' => $product->category,
                    'is_featured' => $product->is_featured,
                ]),
            ]
        ], 200);
    }
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        if ($product->orderItem()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'هذا المنتج موجود فعليا في طلبات لا يمكن حذفه',
            ], 409);
        }
        if ($product->image_path && Storage::disk('Product')->exists($product->image_path)) {
            Storage::disk('Product')->delete($product->image_path);
        }

        $product->delete();
        return response()->json([
            'success' => true,
            'message' => 'تم حذف المنتج بنجاح',
        ], 200);
    }
}
