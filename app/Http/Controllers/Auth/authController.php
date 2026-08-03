<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class authController extends Controller
{
    //
    public function login(){
        return view('Auth.page.login');

    }
    public function sccesslogin(Request $request){
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);
        $remember = $request->has('remember'); // Check if 'remember me' is checked 
     // login attempt with remember me functionality
        if (!Auth::attempt($data, $remember)) {
            return back()->with('error', 'Invalid Credentials');
        }
        return match (Auth::user()->role) {
            'admin' =>
             redirect()->intended(route('admin.dashboard')),
            'user' =>
            redirect()->intended(route('landing')),
            default => $this->logout($request),
        };

        // return back()->with('error', 'Invalid Credentials');
    }
    public function register(){
        return view('Auth.page.signin');
    }
    
    public function sccessregister(Request $request){
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'phone' => 'required|string|max:15',
        ]);
        
    
        // Create the user
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'phone' => $data['phone'],
        ]);

    
        // Redirect to the login  page
      return redirect()->intended('login')->with('success', 'تم إنشاء الحساب بنجاح!');
    }
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

   
}
