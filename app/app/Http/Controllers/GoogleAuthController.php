<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserInformation;
use App\Models\Title;
use App\Models\Faculty;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Exception;

class GoogleAuthController extends Controller
{
    // รับ parameter type (login หรือ register) มาเก็บไว้ใน Session ก่อนส่งไป Google
    public function redirect($type)
    {
        session(['google_auth_type' => $type]);
        return Socialite::driver('google')->redirect();
    }

    public function callback()
    {
        try {
            // ใช้ stateless() เพื่อลดปัญหา Session Mismatch
            $googleUser = Socialite::driver('google')->stateless()->user();
            //dd($googleUser);
        } catch (Exception $e) {
            return redirect()->route('login')->with('error', 'Google Login Failed');
        }

        $email = $googleUser->getEmail();
        $type = session('google_auth_type'); // ดึงค่าที่ฝากไว้ (login หรือ register)

        // ตรวจสอบว่ามี User นี้ในระบบหรือไม่
        $existingUser = User::where('email', $email)->first();

        // ---------------------------------------------------------
        // CASE 1: กดมาจากหน้า LOGIN
        // ---------------------------------------------------------
        if ($type == 'login') {
            if ($existingUser) {
                // มีข้อมูล -> Login สำเร็จ
                
                Auth::login($existingUser);
                return redirect()->route('home');
            } else {
                // เงื่อนไขข้อ 1: ไม่มีข้อมูล -> เด้งกลับหน้า Login แจ้งเตือน
                return redirect()->route('login')->with('error', 'ไม่พบข้อมูลผู้ใช้นี้ในระบบ กรุณาสมัครสมาชิก');
            }
        }

        // ---------------------------------------------------------
        // CASE 2: กดมาจากหน้า REGISTER
        // ---------------------------------------------------------
        if ($type == 'register') {
            if ($existingUser) {
                return redirect()->route('login')->with('error', 'อีเมลนี้เป็นสมาชิกอยู่แล้ว กรุณาเข้าสู่ระบบ');
            } else {
                // --- [ส่วนที่เพิ่ม Logic เช็คภาษา] ---
                $givenName = $googleUser->user['given_name'] ?? '';
                $familyName = $googleUser->user['family_name'] ?? '';

                // ตั้งค่าเริ่มต้นให้ว่างไว้ก่อน
                $data = [
                    'email' => $email,
                    'firstname' => '',      // ไทย
                    'lastname' => '',       // ไทย
                    'firstname_en' => '',   // Eng
                    'lastname_en' => '',    // Eng
                ];

                // เช็คว่ามีตัวอักษรไทยหรือไม่ (ใช้ Regex \p{Thai})
                $isThai = preg_match('/[\p{Thai}]/u', $givenName) || preg_match('/[\p{Thai}]/u', $familyName);

                if ($isThai) {
                    // ถ้ามีไทย ให้ลงช่องไทย
                    $data['firstname'] = $givenName;
                    $data['lastname'] = $familyName;
                } else {
                    // ถ้าไม่มีไทย (ตีว่าเป็น Eng) ให้ลงช่อง Eng
                    $data['firstname_en'] = $givenName;
                    $data['lastname_en'] = $familyName;
                }

                session(['google_register_data' => $data]);
                return redirect()->route('auth.google.continue');
            }
        }

        // กรณี Session หายหรืออื่นๆ ให้กลับไปหน้า Login
        return redirect()->route('login');
    }

    // แสดงหน้าฟอร์มกรอกข้อมูลส่วนที่ขาด
    public function showContinueForm()
    {
        $googleData = session('google_register_data');

        // ถ้าไม่มี Session (กด refresh หรือเข้าผ่าน URL ตรงๆ) ให้ดีดออก
        if (!$googleData) {
            return redirect()->route('register')->with('error', 'หมดเวลาทำรายการ กรุณาลองใหม่อีกครั้ง');
        }

        $titles = Title::all();
        $faculties = Faculty::all();
        // dd($googleData);
        return view('pages.Auth.google_continue', compact('googleData', 'titles', 'faculties'));
    }

    // บันทึกข้อมูลที่กรอกใน google_continue(ขอ้มูลที่ขาดหลัง Register Google) ลง Database
    public function storeGoogleUser(Request $request)
    {
        $googleData = session('google_register_data');

        if (!$googleData) {
            return redirect()->route('register')->with('error', 'เกิดข้อผิดพลาด กรุณาลองใหม่อีกครั้ง');
        }

        //เช็คข้อมูล User, UserInformation ที่ได้จากการกรอก ก่อนบันทึกลง Database
        //dd($request->all(),  $googleData);

        // Validate ข้อมูล
        $request->validate([
            'firstname' => 'nullable|string',
            'lastname' => 'nullable|string',
            'firstname_en' => 'nullable|string',
            'lastname_en' => 'nullable|string',
            'title_id' => 'required',
            'phone_number' => 'required',
            'institute' => 'nullable',
            'contact_address' => 'nullable',
            'faculty_id' => 'nullable', // แล้วแต่ requirement ว่าบังคับไหม
        ]);

        // สร้าง Username (Logic เดิม: ใช้ชื่อหน้า email + ตัวเลขรัน)
        $email = $googleData['email'];
        $baseUsername = explode('@', $email)[0];
        $username = $baseUsername;
        $counter = 1;
        while (User::where('username', $username)->exists()) {
            $username = $baseUsername . $counter;
            $counter++;
        }

        // ตรวจสอบ Status (Logic เดิม)
        $status = 'external';
        if (str_ends_with($email, '@go.buu.ac.th')) {
            $status = 'internal';
        }

        // 1. บันทึก Table User
        //dd($request->all());
        $newUser = User::create([
            'username' => $username,
            'email' => $email,
            'password' => bcrypt(Str::random(16)), // สุ่มรหัสผ่าน
            'status' => $status,
            'role_id' => 3, // Default User Role
            'is_google' => 1,
            'created_at' => now(),
        ]);

        // 2. บันทึก Table UserInformation
        
        UserInformation::create([
            'username' => $username,
            // ถ้า Google ให้มา (ไม่ NULL) ให้ใช้ข้อมูลใน session
            // แต่ถ้า Google ให้มาเป็น NULL หรือ empty string ให้ใช้ค่าจาก $request ที่ผู้ใช้กรอก
            'firstname' => !empty($googleData['firstname']) ? $googleData['firstname'] : $request->firstname, 
            'lastname' => !empty($googleData['lastname']) ? $googleData['lastname'] : $request->lastname,
            'firstname_en' => !empty($googleData['firstname_en']) ? $googleData['firstname_en'] : $request->firstname_en,
            'lastname_en' => !empty($googleData['lastname_en']) ? $googleData['lastname_en'] : $request->lastname_en,
            'title_id' => $request->title_id,
            'phone_number' => $request->phone_number,
            'institute' => $request->institute,
            'contact_address' => $request->contact_address,
            'faculty_id' => $request->faculty_id,
            'department_id' => null, 
            'status' => $status,
            'created_at' => now(),
        ]);

        // ล้าง Session
        session()->forget(['google_register_data', 'google_auth_type']);

        // Login เข้าใช้งานทันที
        Auth::login($newUser);

        return redirect()->route('home')->with('success', 'สมัครสมาชิกสำเร็จ');
    }

}

/* namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserInformation;
use App\Models\Title;
use App\Models\Faculty;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Exception;

class GoogleAuthController extends Controller
{
    public function redirect($type)
    {
        return Socialite::driver('google')->redirect();
    }

    public function callback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (Exception $e) {
            return redirect()->route('login')->with('error', 'Google Login Failed');
        }

        $email = $googleUser->getEmail();
        $googleFirstname = $googleUser->user['given_name'] ?? '';
        $googleLastname = $googleUser->user['family_name'] ?? '';

        // ค้นหา User จาก Email เป็นหลัก 
        $user = User::where('email', $email)->first();

        if ($user) {
            // กรณีเจอ Email นี้ในระบบแล้ว -> Login เลย
            Auth::login($user);
            return redirect()->route('home');
        } else {
            // กรณีไม่เจอ ต้องสมัครสมาชิกใหม่

            $status = 'external'; 
            $institute = null;

            if (str_ends_with($email, '@go.buu.ac.th')) {
                $status = 'internal'; 
                $institute = 'มหาวิทยาลัยบูรพา';
            }

            $baseUsername = explode('@', $email)[0];
            $username = $baseUsername;
            $counter = 1;

            while (User::where('username', $username)->exists()) {
                $username = $baseUsername . $counter; // เช่น somchai1, somchai2
                $counter++;
            }

            $newUser = User::create([
                'username' => $username, // ได้ Username ที่ไม่ซ้ำแน่นอน
                'email' => $email,
                'password' => bcrypt(Str::random(16)), 
                'status' => $status,
                'role_id' => 3, // Default Role = User
                'created_at' => now(),
            ]);

            UserInformation::create([
                'username' => $username,
                'firstname' => $googleFirstname,
                'lastname' => $googleLastname,
                'institute' => $institute,
                'status' => $status,
                'title' => null,
                'phone_number' => null,
                'contact_address' => null,
                'faculty_id' => null,
                'department_id' => null,
                'created_at' => now(),
            ]);

            Auth::login($newUser);
            return redirect()->route('home');
        }
    }
} */
