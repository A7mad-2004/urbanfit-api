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

        return view('admin.Category.index', compact('categories', 'name'));
    }

    public function create()
    {
        return view('admin.Category.create');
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

        return redirect()->route('categories.index')->with('success', 'تم إضافة التصنيف بنجاح');
    }

    public function edit($id)
    {
        $category = Category::findOrFail($id);

        return view('admin.Category.edit', compact('category'));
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

        return redirect()->route('categories.index')->with('success', 'تم تحديث التصنيف بنجاح');
    }

    public function destroy($id)
    {
        $category = Category::findOrFail($id);

        if ($category->products()->exists()) {
            return redirect()->back()->with('error', 'هذا التصنيف يحتوي على منتجات لا يمكن حذفه');
        }

        if ($category->image && Storage::disk('Product')->exists($category->image)) {
            Storage::disk('Product')->delete($category->image);
        }

        $category->delete();

        return redirect()->route('categories.index')->with('success', 'تم حذف التصنيف بنجاح');
    }
}
