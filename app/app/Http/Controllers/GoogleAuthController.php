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
    // 1. Redirect ไป Google โดยระบุ Type (login หรือ register) เก็บไว้ใน Session
    public function redirect($type)
    {
        session(['google_auth_type' => $type]);
        return Socialite::driver('google')->redirect();
    }

    // 2. Callback จาก Google
    public function callback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (Exception $e) {
            return redirect()->route('login')->with('error', 'Google Login Failed');
            //dd($e->getMessage());
        }

        $email = $googleUser->getEmail();
        $type = session('google_auth_type'); // ดึงค่า type ที่เราเก็บไว้

        // ตรวจสอบว่ามี User นี้อยู่แล้วหรือไม่
        $existingUser = User::where('email', $email)->first();

        // --- กรณี Login ---
        if ($type == 'login') {
            if ($existingUser) {
                // เจอ User -> Login สำเร็จ
                Auth::login($existingUser);
                return redirect()->route('home');
            } else {
                // ไม่เจอ User -> เด้งกลับไปหน้า Login แจ้งเตือน
                return redirect()->route('login')->with('error', 'ไม่พบข้อมูลผู้ใช้นี้ในระบบ กรุณาสมัครสมาชิก');
            }
        }

        // --- กรณี Register ---
        if ($type == 'register') {
            if ($existingUser) {
                // มี User แล้ว -> เด้งไปหน้า Login แจ้งว่ามีสมาชิกแล้ว
                return redirect()->route('login')->with('error', 'อีเมลนี้เป็นสมาชิกอยู่แล้ว กรุณาเข้าสู่ระบบ');
            } else {
                // ยังไม่มี User -> **ยังไม่บันทึกลง DB**
                // เก็บข้อมูลจาก Google ลง Session แล้วพาไปหน้ากรอกข้อมูลเพิ่มเติม
                session([
                    'google_register_data' => [
                        'email' => $email,
                        'firstname' => $googleUser->user['given_name'] ?? '',
                        'lastname' => $googleUser->user['family_name'] ?? '',
                    ]
                ]);
                
                return redirect()->route('auth.google.continue');
            }
        }
        
        return redirect()->route('login');
    }

    // 3. แสดงหน้ากรอกข้อมูลเพิ่มเติม (เฉพาะคนที่มาจาก Google Register)
    public function showContinueForm()
    {
        $googleData = session('google_register_data');

        // ถ้าไม่มี Session ข้อมูล Google (อาจจะเข้ามาตรงๆ หรือ Refresh นานไป) ให้กลับไปเริ่มใหม่
        if (!$googleData) {
            return redirect()->route('register')->with('error', 'หมดเวลาทำรายการ หรือการเข้าถึงไม่ถูกต้อง');
        }

        // ดึงข้อมูลสำหรับ Dropdown
        $titles = Title::all();
        $faculties = Faculty::all();

        return view('pages.Auth.google-continue', compact('googleData', 'titles', 'faculties'));
    }

    // 4. บันทึกข้อมูลจริงลง Database (เมื่อกดปุ่มบันทึกจากหน้า continue)
    public function storeGoogleUser(Request $request)
    {
        $googleData = session('google_register_data');

        if (!$googleData) {
            return redirect()->route('register')->with('error', 'เกิดข้อผิดพลาด กรุณาลองใหม่อีกครั้ง');
        }

        // Validate ข้อมูลที่บังคับกรอก
        $request->validate([
            'title_id' => 'required',
            'phone_number' => 'required',
            'institute' => 'required',
            'contact_address' => 'required', // อาจจะ Nullable ได้ถ้าไม่บังคับ
            // firstname, lastname ได้จาก google แต่เช็คเผื่อไว้
            'firstname' => 'required',
            'lastname' => 'required',
        ]);

        // สร้าง Username (Logic เดิม)
        $email = $googleData['email'];
        $baseUsername = explode('@', $email)[0];
        $username = $baseUsername;
        $counter = 1;
        while (User::where('username', $username)->exists()) {
            $username = $baseUsername . $counter;
            $counter++;
        }

        // กำหนด Status
        $status = 'external';
        if (str_ends_with($email, '@go.buu.ac.th')) {
            $status = 'internal';
        }

        // 1. สร้าง User
        $newUser = User::create([
            'username' => $username,
            'email' => $email,
            'password' => bcrypt(Str::random(16)), // รหัสผ่านสุ่ม
            'status' => $status,
            'role_id' => 3,
            'created_at' => now(),
        ]);

        // 2. สร้าง UserInformation
        UserInformation::create([
            'username' => $username,
            'firstname' => $request->firstname, // รับค่าจาก Form (ซึ่งอาจจะ Readonly มา)
            'lastname' => $request->lastname,
            'institute' => $request->institute,
            'status' => $status,
            'title_id' => $request->title_id,
            'phone_number' => $request->phone_number,
            'contact_address' => $request->contact_address,
            'faculty_id' => $request->faculty_id, // รับค่า NULL ได้ถ้าไม่ได้เลือก (แต่ใน Form ควรบังคับถ้าจำเป็น)
            'department_id' => null, // อาจจะยังไม่มีให้เลือกในขั้นตอนนี้
            'created_at' => now(),
        ]);

        // Clear Session
        session()->forget(['google_register_data', 'google_auth_type']);

        // Login และไปหน้า Home
        Auth::login($newUser);
        return redirect()->route('home')->with('success', 'ลงทะเบียนสำเร็จ');
    }
} */