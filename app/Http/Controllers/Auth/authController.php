<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\WelcomeMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class authController extends Controller
{
    //
    // public function login()
    // {

    //     return view('Auth.page.login');
    // }
    public function sccesslogin(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);
        $remember = $request->has('remember') ?? false; // Check if 'remember me' is checked 
        // login attempt with remember me functionality
        if (!Auth::attempt($data, $remember)) {
            return response()->json([
                'success' => false,
                'message' => 'لم يتم تسجيل دخولك بنجاح يرجى انشاء حساب ',
                'data' => $data['email']
            ], 400);
        }
        $user = $request->user();
        // $request->session()->regenerate();
        $token = $user->createToken('auth_token')->plainTextToken;

        $response = match (Auth::user()->role) {
            'admin' => response()->json([
                'success' => true,
                'message' => 'تم تسجيل دخولك بنجاح',
                'data'    => Auth::user()->role,
            ], 200),

            'user' => response()->json([
                'success' => true,
                'message' => 'تم تسجيل دخولك بنجاح',
                'data'    => Auth::user()->role,
            ], 200),

            default => response()->json([
                'success' => false,
                'message' => 'صلاحية المستخدم غير معروفة',
            ], 403),
        };
        // نمسح أي كوكي token قديم محفوظ على api.urbanfit.art بس، عشان ما يضل في كوكيين بنفس الاسم
        return $response->withoutCookie('token')->cookie(
            'token',                                   // اسم الكوكي
            $token,                                    // JWT
            60 * 24 * 7,                               // 7 أيام
            '/',                                       // path
            config('app.cookie_domain'),               // domain
            app()->environment('production'),          // 🔑 secure — false في localhost
            true,                                      // 🔑 HttpOnly
            false,                                     // raw
            'Lax'                                      // SameSite
        );
    }
    // public function register()
    // {
    //     return view('Auth.page.signin');
    // }

    public function sccessregister(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',

            ],
            'phone' => 'required|string|max:15',
        ]);
        // Create the user
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'phone' => $data['phone'],
        ]);

        if (!Auth::attempt(['email' => $data['email'], 'password' => $data['password']], true)) {
            return response()->json([
                'success' => false,
                'message' => 'لم يتم تسجيل دخولك بنجاح يرجى انشاء حساب ',
                'data' => $data['email']
            ], 400);
        }


        $token = $user->createToken('auth_token')->plainTextToken;
        // لو الإيميل فشل ما بنوقف التسجيل (الحساب انعمل أصلاً)
        try {
            Mail::to($user->email)->send(new WelcomeMail($user));
        } catch (\Throwable $e) {
            Log::warning('Welcome mail failed: ' . $e->getMessage());
        }
        $stutas = true;
        if (!$user) {
            $stutas = false;
        }
        return response()->json([
            'success' => $stutas,
            'data' => $user->role,
            'message' => ' تم انشاء حسابك بنجاح ',
        ], 200)->withoutCookie('token')->cookie( // نمسح القديم ونحط الجديد
            'token',                                   // اسم الكوكي
            $token,                                    // JWT
            60 * 24 * 7,                               // 7 أيام
            '/',                                       // path
            config('app.cookie_domain'),               // domain
            app()->environment('production'),          // 🔑 secure — false في localhost
            true,                                      // 🔑 HttpOnly
            false,                                     // raw
            'Lax'                                      // SameSite
        );
    }

    public function logout(Request $request)
    {
        $user = $request->user();
        // if (!$user) {
        //     $request->user()->currentAccessToken()->delete();
        // }
        // // Auth::logout();
        // return response()->json([
        //     'success' => true,
        //     'message' => 'تم تسجيل الخروج بنجاح',
        // ], 200);
        $request->user()->currentAccessToken()->delete(); // يحذف الـ token من الداتابيس

        return response()->json(['success' => true])
            ->withoutCookie('token', '/', config('app.cookie_domain')) // ← يحذف الكوكي من المتصفح
            ->withoutCookie('token'); // ← ويحذف القديم لو موجود على api.urbanfit.art
    }
}
