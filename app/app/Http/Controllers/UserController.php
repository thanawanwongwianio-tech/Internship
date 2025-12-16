<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserInformation;
use App\Models\Faculty;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function index(Request $request)
    {
        // 1. รับค่า Sort & Direction (และตรวจสอบความถูกต้องทันที)
        $sortColumn = $request->get('sort', 'created_at'); 
        
        // ตรวจสอบ direction: ถ้าไม่ใช่ 'asc' ให้บังคับเป็น 'desc' เสมอ (กัน Error InvalidArgumentException)
        $rawDirection = $request->get('direction', 'desc');
        $sortDirection = strtolower($rawDirection) === 'asc' ? 'asc' : 'desc';

        // 2. เริ่ม Query
        $query = User::with('information');

        // 3. Search Logic (แก้ Ambiguous โดยใส่ชื่อตารางนำหน้า)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                // *** แก้ตรงนี้: ใส่ User. นำหน้า ***
                $q->where('User.username', 'like', "%{$search}%")
                  ->orWhere('User.email', 'like', "%{$search}%")
                  ->orWhereHas('information', function($subQ) use ($search) {
                      // ส่วนนี้ค้นหาในตาราง UserInformation (ไม่ต้องใส่ User. เพราะอยู่ใน Scope ของ Relation)
                      $subQ->where('firstname', 'like', "%{$search}%")
                           ->orWhere('lastname', 'like', "%{$search}%");
                  });
            });
        }

        // 4. Sort Logic
        if ($sortColumn === 'name') {
            // เรียงตามชื่อ (ต้อง Join)
            $query->leftJoin('UserInformation', 'User.username', '=', 'UserInformation.username')
                  ->orderBy('UserInformation.firstname', $sortDirection)
                  ->select('User.*'); // เลือกเฉพาะข้อมูล User เพื่อไม่ให้ ID ตีกัน
        } elseif ($sortColumn === 'faculty') {
            // เรียงตามคณะ
            $query->leftJoin('UserInformation', 'User.username', '=', 'UserInformation.username')
                  ->orderBy('UserInformation.faculty_id', $sortDirection)
                  ->select('User.*');
        } else {
            // เรียงตามคอลัมน์ปกติของ User
            // ตรวจสอบว่าคอลัมน์มีอยู่จริงไหม เพื่อป้องกัน Error
            $validColumns = ['username', 'email', 'status', 'role_id', 'created_at'];
            
            if (in_array($sortColumn, $validColumns)) {
                // *** ใส่ User. นำหน้าเพื่อกัน Ambiguous ***
                $query->orderBy('User.' . $sortColumn, $sortDirection);
            } else {
                // Default Case
                $query->orderBy('User.created_at', 'desc');
            }
        }

        // 5. Pagination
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
            'password' => 'required|min:8|confirmed',   
            'role' => 'required',                     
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
        
        // ดึงข้อมูลคณะและแผนกทั้งหมด
        $faculties = Faculty::all(); 
        $departments = Department::all();

        // ส่งตัวแปรไปที่ View
        return view('pages.User_Management.add_info_user', compact('user', 'faculties', 'departments'));
    }

    public function storeInfo(Request $request, $username)
    {
        $user = User::findOrFail($username);

        $request->validate([
            'title' => 'required',    
            'firstname' => 'required',  
            'lastname' => 'required',   
            'status' => 'required',      // นิสิต/บุคคลภายใน/บุคคลภายนอก
            'phone' => 'nullable',   
        ]);

        // ถ้าจุดไหนพัง ให้ยกเลิกการบันทึกทั้งหมด
        DB::transaction(function () use ($request, $user) {
            
            $user->update([
                'status' => $request->status
            ]);

            UserInformation::create([
                'username' => $user->username,      // FK User
                'title' => $request->title,        
                'firstname' => $request->firstname,
                'lastname' => $request->lastname,   
                'phone_number' => $request->phone,
                'contact_address' => $request->address,
                'institute' => $request->institute, 
                'faculty_id' => $request->faculty,   
                'department_id' => $request->department, 
            ]);
        });

        return redirect()->route('user_manage')->with('success', 'บันทึกข้อมูลส่วนตัวเรียบร้อยแล้ว');
    }

    public function destroy($username)
    {
        $user = User::findOrFail($username);   
        // ลบ UserInformation ก่อน 
        UserInformation::where('username', $username)->delete();
        $user->delete();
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

        // ต้องเช็ค Password เดิมก่อน
        if ($request->filled('current_password') || $request->filled('password')) {
            $request->validate([
                'current_password' => 'required',
                'password' => 'required|min:8|confirmed',
            ]);

            // เช็ครหัสเดิมว่าถูกไหม
            if (!Hash::check($request->current_password, $user->password)) {
                return back()->withErrors(['current_password' => 'รหัสผ่านเดิมไม่ถูกต้อง']);
            }

            // ถ้าถูก ให้อัปเดตรหัสผ่านใหม่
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
        $user = User::with('information')->findOrFail($username);
        
        // ดึงข้อมูลคณะและแผนกทั้งหมด
        $faculties = Faculty::all();
        $departments = Department::all();

        return view('pages.User_Management.edit_info_user', compact('user', 'faculties', 'departments'));
    }

    // update ข้อมูลผูส่วนตัว
    public function updateInfo(Request $request, $username)
    {
        $user = User::findOrFail($username);

        $request->validate([
            'title' => 'required',
            'firstname' => 'required',
            'lastname' => 'required',
            'status' => 'required',
            'phone' => 'nullable',
            'address' => 'nullable',
        ]);

        DB::transaction(function () use ($request, $user) {
            
            $user->update(['status' => $request->status]);

            // ใช้ updateOrCreate เพื่อรองรับกรณีที่ User เก่าอาจยังไม่มีข้อมูลส่วนตัว
            UserInformation::updateOrCreate(
                ['username' => $user->username], 
                [
                    'title' => $request->title,
                    'firstname' => $request->firstname,
                    'lastname' => $request->lastname,
                    'phone_number' => $request->phone,
                    'contact_address' => $request->address,
                    'institute' => $request->institute,
                    'faculty_id' => $request->faculty,
                    'department_id' => $request->department,
                ]
            );
        });

        return redirect()->route('user.edit_info', ['username' => $user->username])
                         ->with('success', 'บันทึกข้อมูลส่วนตัวเรียบร้อยแล้ว');
    }
}