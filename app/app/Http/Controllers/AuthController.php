<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('home');
        }
        return view('pages.Auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        // ค้นหา User (รองรับทั้ง username และ email)
        $user = User::where('username', $request->username)
                    ->orWhere('email', $request->username)
                    ->first();

        $passwordValid = false;
        if ($user) {
            // เช็ค Hash ก่อน (สำหรับ user ใหม่)
            if (Hash::check($request->password, $user->password)) {
                $passwordValid = true;
            } 
            // เช็ค Plain Text (สำหรับ user เก่าใน DB ที่ยังไม่ได้ hash)
            elseif ($user->password === $request->password) {
                $passwordValid = true;
            }
        }

        if ($passwordValid) {
            Auth::login($user);
            $request->session()->regenerate();
            return redirect()->route('home');
        }

        return back()->withErrors([
            'username' => 'ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}