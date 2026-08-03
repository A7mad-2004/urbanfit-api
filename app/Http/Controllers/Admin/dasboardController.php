<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;

class dasboardController extends Controller
{
    //
    public function index(){
        $user_count = User::query()->count();
        $order_count = Order::query()->count();
        $orders = Order::query()
        ->with('user')
        ->latest()
        ->paginate(10);
        
        return view('admin.dashboard' ,compact('user_count','order_count','orders'));
    }

}
