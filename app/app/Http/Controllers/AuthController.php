<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\UserInformation;
use App\Models\Title;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Faculty;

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

        // ================================== เช็ค Api ของ BUU ก่อน ว่ามีบัญชีนี้มั้ย =======================================
        /* $Ldap = User::API_Oauth2('service-api/ldap.loginBuu','read','m4uWGFUSP39Wl7E0pRlEcvy4F75dCsJK');
        $Ldap2 = User::APILoginBuu('service-api/ldap.loginBuu','65160204','New-030846',$Ldap['access_token']); */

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
            $user->update(['is_google' => 0]); // 0 เมื่อ login ด้วยการกรอก password
            Auth::login($user);
            $request->session()->regenerate();
            return redirect()->intended(route('home'));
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

    // สมัครสมาชิก
    public function showRegister()
    {
        $titles = Title::all(); // ดึงคำนำหน้าทั้งหมด
        $faculties = Faculty::all();
        return view('pages.Auth.register', compact('titles', 'faculties'));
    }

    // นบันทึกข้อมูล Register
    public function register(Request $request)
    {
        // Validate ข้อมูล
        $request->validate([
            // เปลี่ยน email เป็น Array 
            'email' => [
                'required',
                'email',
                'max:255',
                'unique:User,email',
                
                // ถ้าลงท้ายด้วย @go.buu.ac.th ให้ error แดง
                function ($attribute, $value, $fail) {
                    if (str_ends_with($value, '@go.buu.ac.th')) {
                        $fail('บัญชีของบุคคลภายในมหาวิทยาลัยบูรพา สามารถลงชื่อเข้าใช้ได้เลย');
                    }
                },
            ],
            'username' => 'required|string|max:255|unique:User,username', // เช็ค Username ซ้ำ
            'password' => 'required|string|min:1|confirmed', // เช็ค Password ตรงกัน (ต้องมี input name="password_confirmation")
            'title_id' => 'required|exists:Title,title_id', // ต้องเลือกคำนำหน้าที่มีอยู่จริง
            'firstname'=> 'required|string|max:255',
            'lastname' => 'required|string|max:255',
            'firstname_en' => 'required|string|max:255',
            'lastname_en' => 'required|string|max:255', 
            'phone_number' => 'required|string|max:10',
            'contact_address' => 'nullable|string|max:255',
            'institute' => 'nullable|string|max:255',
            'faculty_id' => 'nullable|exists:Faculty,faculty_id',
            
            // เพิ่ม field อื่นๆ 
        ], [
            'username.unique' => 'ชื่อผู้ใช้งานนี้ถูกใช้ไปแล้ว',
            'email.unique' => 'อีเมลนี้ถูกใช้ไปแล้ว',
            'password.confirmed' => 'รหัสผ่านยืนยันไม่ตรงกัน',
            'title_id.required' => 'กรุณาเลือกคำนำหน้าชื่อ',
        ]);

        // ใช้ Transaction เพื่อความปลอดภัย (ถ้าตารางไหนพัง ให้ rollback ทั้งหมด)
        $user = DB::transaction(function () use ($request) {
            
            // 1. สร้าง User Login Data
            $newUser = User::create([
                'username' => $request->username,
                'password' => Hash::make($request->password),
                'email'    => $request->email,
                'role_id'  => 3,
                'status' => 'external', // หรือกำหนดตามเงื่อนไข
                'is_google' => 0,
            ]);

            // 2. สร้าง UserInformation 
            UserInformation::create([
                'username'  => $request->username,
                'title_id'  => $request->title_id,
                'firstname' => $request->firstname,
                'lastname'  => $request->lastname,
                'firstname_en' => $request->firstname_en,
                'lastname_en' => $request->lastname_en,
                'phone_number' => $request->phone_number,
                'institute' => $request->institute,
                'contact_address' => $request->contact_address,
                'faculty_id' => $request->faculty_id,
                'created_at' => now(),
            ]);

            return $newUser; // ส่งคืน User object ออกมา
        });
        
        Auth::login($user);
        return redirect()->route('home')->with('success', 'สมัครสมาชิกเรียบร้อย ยินดีต้อนรับเข้าสู่ระบบ');
    }

    public function loginTest()
    {
        $Ldap = User::API_Oauth2('service-api/ldap.loginBuu','read','m4uWGFUSP39Wl7E0pRlEcvy4F75dCsJK');
        $Ldap2 = User::APILoginBuu('service-api/ldap.loginBuu','65160204','New-030846',$Ldap['access_token']);
        dd($Ldap, $Ldap2);
    }


}