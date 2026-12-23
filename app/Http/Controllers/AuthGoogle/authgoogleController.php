<?php

namespace App\Http\Controllers\AuthGoogle;

use App\Http\Controllers\Controller;
use App\Mail\WelcomeMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Laravel\Socialite\Socialite;

class authgoogleController extends Controller
{
    //
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }
    public function callback(Request $request)
    {
        $frontend = config('app.frontend_url');

        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Exception $e) {
            Log::error('Google OAuth failed: ' . $e->getMessage());
            return redirect()->away($frontend . '/login?error=' . urlencode('حدث خطأ أثناء تسجيل الدخول باستخدام جوجل.'));
        }

        try {
            $user = User::firstOrCreate(
                ['email' => $googleUser->getEmail()],
                [
                    'name'     => $googleUser->getName() ?? $googleUser->getEmail(),
                    'email'    => $googleUser->getEmail(),
                    'password' => Hash::make(Str::random(24)),
                    'privacy'  => true,
                ]
            );

            // المستخدم الجديد ما بيرجع فيه role (القيمة الافتراضية من الداتابيز)، فبنعمل refresh
            if ($user->wasRecentlyCreated) {
                $user->refresh();

                // إيميل ترحيب للحساب الجديد بس. لو فشل ما بنوقف تسجيل الدخول
                try {
                    Mail::to($user->email)->send(new WelcomeMail($user));
                } catch (\Throwable $e) {
                    Log::warning('Welcome mail failed: ' . $e->getMessage());
                }
            }

            $token = $user->createToken('auth_token')->plainTextToken;

            // التوكن بالكوكي، والرابط فيه الدور بس عشان الفرونت يعرف وين يوجّه
            return redirect()->away($frontend . '/login?role=' . $user->role)
                ->withoutCookie('token') // نمسح أي كوكي token قديم على api.urbanfit.art
                ->cookie(
                    'token',                            // اسم الكوكي
                    $token,
                    60 * 24 * 7,                        // 7 أيام
                    '/',                                // path
                    config('app.cookie_domain'),        // domain
                    app()->environment('production'),   // secure
                    true,                               // HttpOnly
                    false,                              // raw
                    'Lax'                               // SameSite
                );
        } catch (\Exception $e) {
            Log::error('Google user save/login failed: ' . $e->getMessage());
            return redirect()->away($frontend . '/login?error=' . urlencode('حدث خطأ أثناء حفظ المستخدم أو تسجيل الدخول باستخدام جوجل.'));
        }
    }
   
}
