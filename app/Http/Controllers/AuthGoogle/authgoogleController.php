<?php

namespace App\Http\Controllers\AuthGoogle;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Laravel\Socialite\Socialite;

class authgoogleController extends Controller
{
    //
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }
   public function callback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Exception $e) {
            Log::error('Google OAuth failed: ' . $e->getMessage());
            return redirect()->route('login')->with('error', 'حدث خطأ أثناء تسجيل الدخول باستخدام جوجل.');
        }

        try {
            $user = User::firstOrCreate(
                ['email' => $googleUser->getEmail()],
                [
                    'name' => $googleUser->getName() ?? $googleUser->getEmail(),
                    'email' => $googleUser->getEmail(),
                    'password' => Hash::make(Str::random(24)),
                    'privacy' => true,
                ]
            );

            Auth::login($user);
            session()->regenerate();
            return match (trim(Auth::user()->role)) {
                'admin' => redirect()->intended(route('admin.dashboard')),
                'user' => redirect()->intended(route('landing')),
                default => tap(redirect()->route('login'), fn () => Auth::logout())
                    ->with('error', 'حسابك غير مصرح له بالدخول.'),
            };
        } catch (\Exception $e) {
            Log::error('Google user save/login failed: ' . $e->getMessage());
            return redirect()->route('login')->with('error', 'فشل حفظ أو تسجيل الدخول باستخدام جوجل.');
        }
    }
}
