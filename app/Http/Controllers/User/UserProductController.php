<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserProductController extends Controller
{
    //
      public function show($id)
    {
        $product = Product::query()->with('category')->findOrFail($id);
        return view('User.product.show', compact('product'));

    }
    public function edit($id){

          $cart_item = CartItem::query()->where('id',$id)->with('product')
              ->whereHas('cart', function ($query) {
                  $query->where('user_id', Auth::id());
              })
              ->first();
          $product = $cart_item->product;
          return view('User.product.edit', compact('product','cart_item'));
    }
    public function update(Request $request, $id){
          $data = $request->validate([
              'quantity' => 'required',
              'size' => 'nullable',
          ]);
          $quantity = $data['quantity'] ?? 1;
          $size = $data['size'] ?? " ";

        $cart_item = CartItem::query()->where('id',$id)->with('product')
            ->whereHas('cart', function ($query) {
                $query->where('user_id', Auth::id());
            })->first();
        $product = $cart_item->product;

        if ($product->quantity < $quantity) {
            return back()->with('error', 'المنتج متبقي فقط ' .$product->quantity  . ' قطعة');
        }
        $cart_item->update([
            'quantity' => $quantity,
            'size' => $size,
            ]);

        return redirect()->route('cart.index')->with('success', 'تم تحديث بنجاح  ');





    }
}
