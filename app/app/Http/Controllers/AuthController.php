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

        // ค้นหา User (ได้ทั้ง username และ email)
        $user = User::where('username', $request->username)
                    ->orWhere('email', $request->username)
                    ->first();

        $passwordValid = false;

        if ($user) {
            // แก้Error ตรงนี้
            
            // เช็คแบบ Plain Text ก่อน
            // เพื่อรองรับ User เก่าที่เป็นรหัส '1234' และป้องกัน Error Bcrypt
            if ($user->password === $request->password) {
                $passwordValid = true;
                
                // อาจจะสั่ง Hash เก็บลง DB อัตโนมัติเลยก็ได้
                // $user->password = Hash::make($request->password);
                // $user->save();
            } 
            // ถ้าไม่ตรง ให้ลองเช็คแบบ Hash 
            else {
                try {
                    // กรณีที่ Password ใน DB เป็น Plain Text แล้ว User พิมพ์รหัสผิด
                    // ระบบจะพยายามเอา Plain Text ใน DB ไปเช็ค Hash แล้วพัง
                    if (Hash::check($request->password, $user->password)) {
                        $passwordValid = true;
                    }
                } catch (\Exception $e) {
                    // ถ้าเช็ค Hash แล้ว Error (แสดงว่าใน DB ไม่ใช่ Hash) = หัสผิด
                    $passwordValid = false;
                }
            }
        }

        if ($passwordValid) {
            Auth::login($user);
            $request->session()->regenerate();
            return redirect()->route('home');
        }

        return back()->withErrors([
            'username' => 'ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง',
        ])->onlyInput('username');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}