<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckisAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check() && Auth::user()->role === 'admin') {
            return $next($request);
        }
        if ($request->expectsJson()) {
            return response()->json([
                'success' => false,
                'message' => 'غير مصرح لك بالدخول. هذه الصفحة للمديرين فقط.'
            ], 403);
        }
        abort(403, 'ما إلك صلاحية توصل لهاي الصفحة');
    }
}
