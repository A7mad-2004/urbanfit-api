<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;

class productController extends Controller
{
    //
    public function index(Request $request){
        $name = $request->input('name');
        $category_id = $request->input('category_id');
        $sort = $request->input('sort', 'latest');
        $status = $request->input('status','letset');
        $products = Product::query()
        ->when($name,function (Builder $query) use ($name){
            $query->where('name','like','%'.$name.'%');
            })
            ->when($category_id,function (Builder $query) use ($category_id){
            $query->where('category_id',$category_id);
            })
            ->when($request->filled('status'),function (Builder $query) use ($status){
            $query->where('is_active',$status);
            })
            
            ->paginate(8);
        $categories = Category::query()->get();
        return view('admin.Product.index',compact('products','categories','category_id','sort','name' ,'status'));
    }
    public function create(){
        $categories = Category::query()->get();
        return view('admin.Product.create',compact('categories'));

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


        // add new produvt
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
        return redirect()->route('index.product')->with('success','Product created successfully');
        
       
        
    }
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::query()->get();

        return view('admin.Product.edit', compact('product', 'categories'));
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
            $imagePath = image_upload($request->file('image_path'),'products',$product->image_path);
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

        return redirect()->route('index.product')->with('success', 'Product updated successfully');
    }

    public function show($id)
    {
        $product = Product::query()->find('$id')->with('category');
        return view('product.show',compact('product'));

    }
   

    

//     public function update(Request $request, $id )
//     {

//         // 1. Validation بدون required للصورة
//         $validated = $request->validate([
//             'name' => 'required',
//             'cuntry' => 'required',
//             'city' => 'required',
//             'description' => 'required',
//             'destination_image' => 'nullable|image|max:2048', // nullable مش required
//             'is_active' => 'nullable',
//         ]);

//         // 2. Find the destination
//         $destination = Destination::findOrFail($id);

//         // 3. Handle image ONLY if new image uploaded
//         $imagePath = $destination->image; // Keep old image by default

//         if ($request->hasFile('destination_image')) {
//             $imagePath = image_upload($request->file('destination_image'), 'destination');
//         }

//         // 4. Handle is_active
//         $isActive = $request->has('is_active')? true : false;

//         // 5. Update
//         $destination->update([
//             'name' => $validated['name'],
//             'cuntry' => $validated['cuntry'],
//             'city' => $validated['city'],
//             'description' => $validated['description'],
//             'image' => $imagePath, // Use existing or new image
//             'is_active' => $isActive,
//         ]);

//         return redirect()->route('destinations.index')->with('success', 'Destination updated successfully');
//     }
//     
}
