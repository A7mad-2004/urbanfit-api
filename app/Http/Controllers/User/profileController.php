<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class profileController extends Controller
{
//     public function edit()
//     {
//         $user = Auth::user();
//         return view('User.Profile.edit', compact('user'));
//     }

    // GET /api/profile
    // بيانات المستخدم الحالي لصفحة /User/profile
    public function show(Request $request)
    {
        return response()->json([
            'success' => true,
            'data' => $request->user()->only(['name', 'email', 'phone']),
        ]);
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'required|string|max:15',
        ]);

        $user->update($data);
        return response()->json(['message' => 'تم تحديث بياناتك بنجاح'], 200);
        // return back()->with('success', 'تم تحديث بياناتك بنجاح');
    }

    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'current_password' => 'required|current_password',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user->update([
            'password' => Hash::make($data['password']),
        ]);

        return response()->json(['message' => 'تم تغيير كلمة المرور بنجاح'], 200);
    }
}
