<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Coupon;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Log;

class cartController extends Controller
{


    public function index()
    {
        $user = Auth::user();

        $cart = Cart::query()->with(['items.product'])
            ->where('user_id',$user->id)
            ->first();
        // collection
//        dd($cart);
        $items = $cart->items;
//        dd($items);
        //

        $total = $items->sum(function ($item) {
            return  $item->quantity * $item->product->price;
        });
//
        return view('User.Cart.cart', compact('items', 'total'));
    }
    public function add(Request $request,$id)
    {


           $product = Product::query()->find($id);
           $user = Auth::user();
//           dd($user->name);
          $data =  $request->validate([

               'size' => 'nullable|string',
               'quantity' => 'nullable|string',
           ]);
          if ($product->quantity < $data['quantity']) {
              return back()->with('error' , 'المنتج متبقي فقط هه الكمية '.$product->quantity);
          }
          $quantity = $data['quantity'] ? $data['quantity'] : 0;
          $size = $data['size'] ?? " ";
//                  dd([$quantity, $size]);

          $cart = Cart::query()->firstOrCreate(
                 ['user_id' => $user->id],
                 ['user_id' => $user->id]
     );
//          dd($cart);
        $existingItem = CartItem::where('cart_id', $cart->id)
            ->where('product_id', $product->id)
            ->first();
        if ($existingItem) {
            return back()->with('exist', 'المنتج مضاف الى السلة ');

        }else{
            CartItem::query()->create(
                [
                    'cart_id' => $cart->id,
                    'product_id' => $product->id,
                    'size'  => $size,
                    'quantity' => $quantity,
                ]
            );
            return back()->with('success', 'تم إضافة المنتج للسلة');
        }




    }
        public function clear()
    {
        // جلب السلة الخاصة بالمستخدم
        $cart = Cart::where('user_id', Auth::id())->first();
        // $item = $cart->item;

        if ($cart) {
            //  (جميع العناصر من السلة)
            CartItem::where('cart_id', $cart->id)->delete();

            // أو: $cart->items()->delete();
        }


        return redirect()->route('cart.index')->with('success', ' تم تفريغ السلة بنجاح');
    }
      public function remove(Request $request, $id)
    {
        //  البحث عن العنصر في السلة
        $cartItem = CartItem::where('id', $id)
            ->whereHas('cart', function ($query) {
                $query->where('user_id', Auth::id());
            })
            ->first();

        if (!$cartItem) {
          return back()->with('error','product not found');
        }

        //  حذف العنصر
        $cartItem->delete();
        return back()->with('success','product not found');
    }
    public function apply(Request $request)
    {
        $data = $request->validate([
            'coupon_code' => 'required|string',
            'total' => 'nullable|numeric',
        ]);

        $coupon = Coupon::query()->where('code',$data['coupon_code'])->first();
        if (!$coupon){
            return back()->with('error','الكود غير موجود ');
        }
//        // تحقق من الصلاحية الكود
        if ($coupon->limited_order = 0) {
            return back()->with('error', 'انتهت صلاحية الكود');
        }


        $newTotal = applyCouponforview($data['coupon_code'], $data['total']);
       return back()->with('discount',  $newTotal);

    }
}
