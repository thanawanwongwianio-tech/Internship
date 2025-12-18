<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use App\Models\UserInformation;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Carbon\Carbon;

class GoogleAuthController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    public function callback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Exception $e) {
            return redirect('/login')->with('error', 'การเชื่อมต่อ Google ล้มเหลว');
        }

        $email = $googleUser->getEmail();
        
        // 1. เช็คว่ามี User นี้อยู่แล้วหรือไม่ (ดูจาก email)
        $user = User::where('email', $email)->first();

        if ($user) {
            // ถ้ามีแล้ว Login เลย
            Auth::login($user);
            return redirect()->route('home'); // ไปหน้า Homepage
        } else {
            // --- ถ้ายังไม่มี -> สมัครใหม่ (Register Logic) ---

            // สร้าง Username จากคำหน้า @
            $username = explode('@', $email)[0];

            // เช็ค Domain
            $isInternal = str_ends_with($email, '@go.buu.ac.th');
            
            // กำหนด Status และ Institute
            if ($isInternal) {
                $status = 'internal'; // หรือ '1' (บุคคลภายใน)
                $institute = 'มหาวิทยาลัยบูรพา';
            } else {
                $status = 'external'; // หรือ '0' (บุคคลภายนอก)
                $institute = null;
            }

            //  แยกชื่อ-นามสกุลจาก Google
            $firstname = $googleUser->user['given_name'] ?? $googleUser->getName(); 
            $lastname = $googleUser->user['family_name'] ?? '';

            // สร้าง User หลัก
            $newUser = User::create([
                'username'   => $username,
                'email'      => $email,
                'password'   => bcrypt(Str::random(16)), // รหัสสุ่ม
                'status'     => $status,
                'role_id'    => 3, // Role เริ่มต้นเป็น 3 (User)
                'created_at' => Carbon::now(),
            ]);

            // สร้าง UserInformation
            UserInformation::create([
                'username'        => $username,
                'firstname'       => $firstname,
                'lastname'        => $lastname,
                'institute'       => $institute,
                'title'           => null, // ให้เป็น NULL ตามเงื่อนไข
                'faculty_id'      => null,
                'department_id'   => null,
                'phone_number'    => null,
                'contact_address' => null,
                'created_at'      => Carbon::now(),
            ]);

            // Login ทันที
            Auth::login($newUser);
            return redirect()->route('home');
        }
    }
}