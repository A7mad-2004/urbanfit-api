<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class landingController extends Controller
{
    //
    public function landing()
    {
        $user = Auth::user();
        $products = Product::query()->take(4)->get()->map(function ($product) {
            return [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'size' => $product->size, 
                'image_url' => $product->image_path
                    ? asset('storage/' . $product->image_path)
                    : null,
            ];
        });
        // إذا كان هناك منتجات، تكون الحالة true
        $status = $products->isNotEmpty();


        return response()->json([
            'status' => $status,
            'data' => [
                'products' => $products,
            ]
        ], 200);
    }
    // return view('User.home.landing', compact('user','products'));
}
