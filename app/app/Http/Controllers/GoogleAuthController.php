<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserInformation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Exception;

class GoogleAuthController extends Controller
{
    // รับ $type ไว้เหมือนเดิมเพื่อให้ตรงกับ Route แต่ไม่ได้ใช้งานแล้ว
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
        // กันเหนียว: ถ้า Google ไม่ส่งชื่อมา ให้ใช้ string ว่าง
        $googleFirstname = $googleUser->user['given_name'] ?? '';
        $googleLastname = $googleUser->user['family_name'] ?? '';

        // --- 1. ค้นหา User จาก Email เป็นหลัก (เพื่อความปลอดภัยสูงสุด) ---
        $user = User::where('email', $email)->first();

        if ($user) {
            // กรณีเจอ Email นี้ในระบบแล้ว -> Login เลย
            Auth::login($user);
            return redirect()->route('home');
        } else {
            // กรณีไม่เจอ -> ต้องสมัครสมาชิกใหม่

            // --- 2. กำหนด Status และ Institute ---
            $status = 'external'; 
            $institute = null;

            if (str_ends_with($email, '@go.buu.ac.th')) {
                $status = 'internal'; 
                $institute = 'มหาวิทยาลัยบูรพา';
            }

            // --- 3. สร้าง Username และตรวจสอบไม่ให้ซ้ำ (Unique Check) ---
            $baseUsername = explode('@', $email)[0];
            $username = $baseUsername;
            $counter = 1;

            // วนลูปเช็คว่า Username นี้มีคนใช้ไปหรือยัง? ถ้ามีแล้วให้เติมเลขต่อท้าย
            while (User::where('username', $username)->exists()) {
                $username = $baseUsername . $counter; // เช่น somchai1, somchai2
                $counter++;
            }

            // --- 4. สร้าง User ใหม่ (ลงตาราง User) ---
            $newUser = User::create([
                'username' => $username, // ได้ Username ที่ไม่ซ้ำแน่นอน
                'email' => $email,
                'password' => bcrypt(Str::random(16)), 
                'status' => $status,
                'role_id' => 3, // Default Role = User
                'created_at' => now(),
            ]);

            // --- 5. สร้าง UserInformation (กำหนดค่า NULL ตามที่ขอ) ---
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