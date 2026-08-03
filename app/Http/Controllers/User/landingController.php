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
         $products = Product::query()->get()->take(3);
        return view('User.home.landing', compact('user','products'));
    }
}
