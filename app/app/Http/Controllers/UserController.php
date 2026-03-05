<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserInformation;
use App\Models\Faculty;
use App\Models\Department;
use App\Models\Title;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $sortColumn = $request->get('sort', 'created_at'); 
        
        // ตรวจสอบ direction: ถ้าไม่ใช่ 'asc' ให้บังคับเป็น 'desc' เสมอ 
        $rawDirection = $request->get('direction', 'desc');
        $sortDirection = strtolower($rawDirection) === 'asc' ? 'asc' : 'desc';

        $query = User::with('information.title');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('User.username', 'like', "%{$search}%")
                  ->orWhere('User.email', 'like', "%{$search}%")
                  ->orWhereHas('information', function($subQ) use ($search) {
                      $subQ->where('firstname', 'like', "%{$search}%")
                           ->orWhere('lastname', 'like', "%{$search}%");
                  });
            });
        }

        if ($sortColumn === 'name') {
            $query->leftJoin('UserInformation', 'User.username', '=', 'UserInformation.username')
                  ->orderBy('UserInformation.firstname', $sortDirection)
                  ->select('User.*'); 
        } elseif ($sortColumn === 'faculty') {
            $query->leftJoin('UserInformation', 'User.username', '=', 'UserInformation.username')
                  ->orderBy('UserInformation.faculty_id', $sortDirection)
                  ->select('User.*');
        } else {
            $validColumns = ['username', 'email', 'status', 'role_id', 'created_at'];
            
            if (in_array($sortColumn, $validColumns)) {
                $query->orderBy('User.' . $sortColumn, $sortDirection);
            } else {
                $query->orderBy('User.created_at', 'desc');
            }
        }


        $users = $query->paginate(10)->appends($request->all());

        return view('pages.User_Management.user_manage', compact('users'));
    }

    public function create()
    {
        return view('pages.User_Management.add_user');
    }

    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|string|unique:User,username', 
            'email' => 'required|email|unique:User,email',      
            'password' => 'required|min:1|confirmed',   
            'role' => 'required'
        ], [
        'email.unique' => 'อีเมลนี้ถูกใช้งานไปแล้ว กรุณาใช้อีเมลอื่น',
        'username.unique' => 'ชื่อผู้ใช้5นี้ถูกใช้งานไปแล้ว กรุณาใช้ชื่อผู้ใช้อื่น',
    ]);

        $user = User::create([
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password), // เข้ารหัส Password ก่อนบันทึก
            'role_id' => $request->role,  
            'status' => 'รอระบุ',
        ]);

        return redirect()->route('user.create_info', ['username' => $user->username])
                         ->with('success', 'สร้างบัญชีเรียบร้อย กรุณากรอกข้อมูลส่วนตัวต่อ');
    }

    public function createInfo($username)
    {
        $user = User::findOrFail($username);
        $faculties = Faculty::all(); 
        $departments = Department::all();
        $titles = Title::all();

        return view('pages.User_Management.add_info_user', compact('user', 'faculties', 'departments', 'titles'));
    }

    public function storeInfo(Request $request, $username)
    {
        $user = User::findOrFail($username);

        $request->validate([
            'title_id' => 'required|exists:titles,title_id',
            'firstname' => 'required|string|max:255',
            'lastname' => 'required|string|max:255',
            'firstname_en' => 'required|string|max:255', // เพิ่ม
            'lastname_en' => 'required|string|max:255',  // เพิ่ม
            'phone_number' => 'required|string|max:20',
            'contact_address' => 'nullable|string',
            // ... (เงื่อนไข required_if เดิมของ affiliation ปล่อยไว้เหมือนเดิม)
            'faculty_id' => 'nullable|exists:faculties,faculty_id',
            'department' => 'nullable|exists:departments,department_id',
            'institute' => 'nullable|string|max:255',
        ]);

        // ถ้าจุดไหนพัง ให้ยกเลิกการบันทึกทั้งหมด
        DB::transaction(function () use ($request, $user) {
            
            $user->update([
                'status' => $request->status
            ]);

            UserInformation::create([
                'username'  => $request->username, // FK เชื่อมกับ User
                'title_id'  => $request->title_id,
                'firstname' => $request->firstname,
                'lastname'  => $request->lastname,
                'firstname_en' => $request->firstname_en, 
                'lastname_en' => $request->lastname_en,   
                'phone_number' => $request->phone_number,
                'institute' => $request->institute, 
                'contact_address' => $request->contact_address, 
                'faculty_id' => $request->faculty_id,
                'department_id' => $request->department, // [แก้ไข] ระบุ department_id ให้ตรงกับ column
                'created_at' => now(),   
            ]);
        });

        return redirect()->route('user_manage')->with('success', 'บันทึกข้อมูลส่วนตัวเรียบร้อยแล้ว');
    }

    public function destroy($username)
    {
        $user = User::findOrFail($username);
        
        // ลบ UserInformation ก่อน (สั่ง update ข้อมูลผ่าน Builder โดยตรง)
        UserInformation::where('username', $user->username)
                       ->update(['deleted_at' => now()]);
        // ลบ User
        $user->deleted_at = now();
        $user->save();
        return redirect()->route('user_manage')->with('success', 'ลบผู้ใช้งานเรียบร้อยแล้ว');
    }

    public function edit($username)
    {
        $user = User::findOrFail($username);
        return view('pages.User_Management.edit_user', compact('user'));
    }

    // update ข้อมูลผู้ใช้งาน
    public function update(Request $request, $username)
    {
        $user = User::findOrFail($username);

        $request->validate([
            'username' => 'required|string|unique:User,username,'.$user->username.',username', 
            'email' => 'required|email|unique:User,email,'.$user->username.',username', 
            'role' => 'required',
        ]);

        // เช็ค Password เดิม
        //if ($request->filled('current_password') || $request->filled('password')) {
           // $request->validate([
               // 'current_password' => 'required',
                //'password' => 'required|min:1|confirmed',
            //]);

            // เช็ครหัสเดิมว่าถูกไหม
           // if (!Hash::check($request->current_password, $user->password)) {
                //return back()->withErrors(['current_password' => 'รหัสผ่านเดิมไม่ถูกต้อง']);
            //}

            // ถ้าถูก ให้อัปเดตรหัสผ่านใหม่
           // $user->password = Hash::make($request->password);
        //}
        // ตรวจสอบว่า user ต้องการเปลี่ยนรหัสผ่านหรือไม่ (ดูว่ามีการกรอกช่อง password มาไหม)
        if ($request->filled('password')) {
            
            // ถ้าจะเปลี่ยนรหัสใหม่ ต้องกรอกรหัสเดิม และรหัสใหม่ต้องยืนยันถูกต้อง
            $request->validate([
                'current_password' => 'required',
                'password' => 'min:1|confirmed',
            ]);

            $isCorrect = false;

            // เช็ครหัสเดิม (รองรับทั้ง Hash และ Plain Text)
            try {
                // 1. ลองเช็คแบบ Hash (มาตรฐาน) ก่อน
                if (\Illuminate\Support\Facades\Hash::check($request->current_password, $user->password)) {
                    $isCorrect = true;
                }
            } catch (\Exception $e) {
                // 2. ถ้าเจอ Error แปลว่าเป็น Plain text ให้ลองเช็คตรงๆ
                if ($request->current_password === $user->password) {
                    $isCorrect = true;
                }
            }

            // ถ้าเช็คทั้ง 2 วิธีแล้วยังไม่ถูก ให้แจ้งเตือน
            if (!$isCorrect) {
                 return back()->withErrors(['current_password' => 'รหัสผ่านเดิมไม่ถูกต้อง']);
            }

            // **สำคัญ: ถ้าผ่านแล้ว ให้บันทึกรหัสผ่านใหม่ (เข้ารหัสด้วย)**
            $user->password = Hash::make($request->password);
        }

        $user->username = $request->username;
        $user->email = $request->email;
        $user->role_id = $request->role;
        $user->save();

        return redirect()->route('user.edit', ['username' => $user->username])
                         ->with('success', 'อัปเดตข้อมูลผู้ใช้งานเรียบร้อยแล้ว');
    }

    public function editInfo($username)
    {
        $user = User::with('information.title')->findOrFail($username);
        $faculties = Faculty::all();
        $departments = Department::all();
        $titles = Title::all();

        return view('pages.User_Management.edit_info_user', compact('user', 'faculties', 'departments', 'titles'));
    }

    // update ข้อมูลผูส่วนตัว
    public function updateInfo(Request $request, $username)
    {
        $user = User::findOrFail($username);

        $request->validate([
            'title_id' => 'required',
            'firstname' => 'required',
            'lastname' => 'required',
            'firstname_en' => 'required',
            'lastname_en' => 'required',
            'status' => 'required',
            'phone_number' => 'required',
            'contact_address' => 'nullable',
            'institute' => 'nullable',
        ]);

        DB::transaction(function () use ($request, $user) {
            
            $user->update(['status' => $request->status]);

            // updateOrCreate , User เก่าอาจยังไม่มีข้อมูลส่วนตัว
            UserInformation::updateOrCreate(
                ['username' => $user->username], 
                [
                    'title_id'  => $request->title_id,
                    'firstname' => $request->firstname,
                    'lastname'  => $request->lastname,
                    'firstname_en' => $request->firstname_en,
                    'lastname_en' => $request->lastname_en,
                    'phone_number' => $request->phone_number,
                    'institute' => $request->institute, // รับค่าจากฟอร์ม (ถ้ามี)
                    'contact_address' => $request->contact_address, // รับค่าจากฟอร์ม (ถ้ามี)
                    'faculty_id' => $request->faculty_id,
                    'department_id' => $request->department,
                ]
            );
        });

        return redirect()->route('user.edit_info', ['username' => $user->username])
                         ->with('success', 'บันทึกข้อมูลส่วนตัวเรียบร้อยแล้ว');
    }
    
    // ยกเลิกและลบ User ที่เพิ่งสร้างค้างไว้
    public function cancelCreation($username)
    {
        // ใช้ clear cache หรือค้นหาแบบดึงตัวที่ติด SoftDelete มาด้วย เผื่อในกรณีที่มันเผลอ soft delete ไปแล้ว
        $user = User::withTrashed()->where('username', $username)->first();
        
        if ($user) {
            // ใช้ forceDelete() แทน delete() เพื่อลบออกจาก Database อย่างถาวร
            $user->forceDelete(); 
        }

        return redirect()->route('user_manage')->with('success', 'ยกเลิกการเพิ่มผู้ใช้งานเรียบร้อยแล้ว');
    }
}