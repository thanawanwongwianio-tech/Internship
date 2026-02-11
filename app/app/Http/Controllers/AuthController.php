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
use Exception;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('home');
        }
        return view('pages.Auth.login');
    }

    private function completeLogin($user, $request)
    {
        // dd($user);
        Auth::login($user);
        $request->session()->regenerate();
        return redirect()->intended(route('home'));
    }

    private function splitFullName($fullname)
    {
        // ลบช่องว่างหน้า-หลัง และจัดการช่องว่างตรงกลางที่พิมพ์เกินให้เหลือ 1 เคาะ
        $cleanName = trim(preg_replace('/\s+/', ' ', $fullname));

        $parts = explode(' ', $cleanName, 2);

        return [
            'firstname_en' => $parts[0] ?? '',          // ถ้ามีค่าก็เอาคำแรก
            'lastname_en'  => $parts[1] ?? ''           // ถ้าไม่มีคำหลัง (พิมพ์มาแค่ชื่อ) จะได้ค่าว่าง
        ];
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

        if ($user && !is_null($user->password)) {
            if (Hash::check($request->password, $user->password)) {
                return $this->completeLogin($user,$request);
            } else {
                throw ValidationException::withMessages(['msg' => 'ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง2']);
            }
        }

        try {
            $accessToken = Cache::remember('buu_oauth_token', 50 * 60, function () {
                $ldapData = User::API_Oauth2('service-api/ldap.loginBuu', 'read', 'm4uWGFUSP39Wl7E0pRlEcvy4F75dCsJK');
                Log::info('Fetched new BUU OAuth token' . json_encode($ldapData));
                return $ldapData['access_token'] ?? null;
            });

            // Log::info('accessToken' . json_encode($accessToken));
            if (!$accessToken) {
                throw new Exception('Cannot get access token');
            }

            $api = User::APILoginBuu('service-api/ldap.loginBuu', $request['username'], $request['password'], $accessToken);
            // API มอ susses

            if (isset($api['status']) && $api['status'] !== 'fail') {
                $apiData = $api['result'];

                $fullname = $apiData['fullname']; // สมมติรับค่ามาเป็น "สมชาย ใจดี"

                // เรียกใช้ฟังก์ชันแยกชื่อ
                $nameParts = $this->splitFullName($fullname);

                // นำไปใช้งาน
                $firstname_en = $nameParts['firstname_en']; 
                $lastname_en = $nameParts['lastname_en'];

                // ค้นหา User ที่มีอยู่แล้ว (เช็คทั้ง Username หรือ Email)
                $user = User::where('username', $request['username'])
                    ->orWhere('email', $apiData['email'])
                    ->first();
                

                if ($user) {
                    // กรณี "ซ้ำ": ให้ทำการ Sync ข้อมูลจากมอทับลงไป (หรือเลือก Update เฉพาะจุด)
                    $user->update([
                        'username'  => $request['username'], // เผื่อกรณี Email ซ้ำแต่ Username ในระบบไม่ตรงกับมอ
                        'email' => $apiData['email'],
                        'firstname_en' => $firstname_en,
                        'lastname_en' => $lastname_en,
                        'is_google' => 2,
                        'status'   => 'internal',
                        'password' => null, // ลบรหัสผ่านเก่าออก
                    ]);
                    
                } else {
                    // กรณี "ไม่ซ้ำเลย": สร้างใหม่
                    $user = User::create([
                        'username'   => $request['username'],
                        'email'  => $apiData['email'],
                        'firstname_en' => $firstname_en,
                        'lastname_en' => $lastname_en,
                        'status'   => 'internal',
                        'is_google' => 1,
                        'role_id'     => 3,
                    ]);
                    UserInformation::create([
                        'username' => $request['username'],
                        'firstname_en' => $firstname_en,
                        'lastname_en' => $lastname_en,
                        'department_id' => null, 
                        'created_at' => now(),
                    ]);
              
                }

                return $this->completeLogin($user, $request);
            }
        } catch (Exception $e) {
            Log::error('BUU API Error: ' . $e->getMessage());
            throw ValidationException::withMessages(['msg' => 'เกิดปัญหาขัดข้องชั่วคราว กรุณาลองใหม่ภายหลัง']);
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