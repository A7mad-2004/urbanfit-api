<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class categoryController extends Controller
{
    public function index(Request $request)
    {
        $name = $request->input('name');

        $categories = Category::query()
            ->withCount('products')
            ->when($name, function (Builder $query) use ($name) {
                $query->where('name', 'like', '%' . $name . '%');
            })
            ->latest()
            ->paginate(8);

        return response()->json([
            'success' => true,
            'message' => 'تم جلب التصنيفات بنجاح',
            'data' => [
                'categories' => $categories->getCollection()->map(fn($category) => array_merge($this->formatCategory($category), [
                    'products_count' => (int) $category->products_count,
                ]))->values(),
                'pagination' => [
                    'current_page' => $categories->currentPage(),
                    'last_page' => $categories->lastPage(),
                    'total' => $categories->total(),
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
            'name'  => 'required|string|max:255|unique:categories,name',
            'image' => 'nullable|image|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = image_upload($request->file('image'), 'categories');
        }

        $category = new Category();
        $category->name = $data['name'];
        $category->image = $imagePath;
        $category->save();

        return response()->json([
            'success' => true,
            'message' => 'تم إضافة التصنيف بنجاح',
            'data' => [
                'category' => $this->formatCategory($category),
            ],
        ], 201);
    }

    public function edit($id)
    {
        $category = Category::findOrFail($id);

        return response()->json([
            'success' => true,
            'message' => 'تم جلب بيانات التصنيف بنجاح',
            'data' => [
                'category' => $this->formatCategory($category),
            ],
        ], 200);
    }

    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $data = $request->validate([
            'name'  => 'required|string|max:255|unique:categories,name,' . $category->id,
            'image' => 'nullable|image|max:2048',
        ]);

        $imagePath = $category->image;
        if ($request->hasFile('image')) {
            $imagePath = image_upload($request->file('image'), 'categories', $category->image);
        }

        $category->update([
            'name'  => $data['name'],
            'image' => $imagePath,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'تم تحديث التصنيف بنجاح',
            'data' => [
                'category' => $this->formatCategory($category),
            ],
        ], 200);
    }

    public function destroy($id)
    {
        $category = Category::findOrFail($id);

        if ($category->products()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'هذا التصنيف يحتوي على منتجات لا يمكن حذفه',
            ], 409);
        }

        if ($category->image && Storage::disk('Product')->exists($category->image)) {
            Storage::disk('Product')->delete($category->image);
        }

        $category->delete();

        return response()->json([
            'success' => true,
            'message' => 'تم حذف التصنيف بنجاح',
        ], 200);
    }

    // شكل التصنيف اللي بيوصل للفرونت
    private function formatCategory(Category $category): array
    {
        return [
            'id' => $category->id,
            'name' => $category->name,
            'image_url' => $category->image
                ? asset('storage/' . $category->image)
                : null,
            'created_at' => $category->created_at,
        ];
    }
}
