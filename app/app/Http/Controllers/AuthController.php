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
            // --- แก้ไขจุดที่ Error ตรงนี้ ---
            
            // 1. ลองเช็คแบบ Plain Text (ข้อความธรรมดา) ก่อน
            // เพื่อรองรับ User เก่าที่เป็นรหัส '1234' และป้องกัน Error Bcrypt
            if ($user->password === $request->password) {
                $passwordValid = true;
                
                // (แนะนำ) ถ้าอยากให้ระบบปลอดภัยขึ้น คุณอาจจะสั่ง Hash เก็บลง DB อัตโนมัติเลยก็ได้
                // $user->password = Hash::make($request->password);
                // $user->save();
            } 
            // 2. ถ้าไม่ตรง ให้ลองเช็คแบบ Hash (สำหรับ User ใหม่หรือ User ที่ Hash แล้ว)
            else {
                try {
                    // ใส่ Try-Catch ครอบไว้ เพื่อป้องกัน RuntimeException 
                    // กรณีที่ Password ใน DB เป็น Plain Text แล้ว User พิมพ์รหัสผิด
                    // ระบบจะพยายามเอา Plain Text ใน DB ไปเช็ค Hash แล้วพัง
                    if (Hash::check($request->password, $user->password)) {
                        $passwordValid = true;
                    }
                } catch (\Exception $e) {
                    // ถ้าเช็ค Hash แล้ว Error (แสดงว่าใน DB ไม่ใช่ Hash) ให้ถือว่ารหัสผิดไปเลย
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