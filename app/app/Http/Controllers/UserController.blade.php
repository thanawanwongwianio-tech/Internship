<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserInformation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash; // ตัวช่วยเข้ารหัสรหัสผ่าน
use Illuminate\Support\Facades\DB;   // ตัวช่วยจัดการ Database Transaction

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('information')->orderBy('created_at', 'desc')->paginate(10);
        return view('pages.User_Management.user_manage', compact('users'));
    }

    public function create()
    {
        return view('pages.User_Management.add_user');
    }

    //บันทึก ข้อมูลผู้ใช้งาน
    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:User,email', 
            'password' => 'required|min:8|confirmed',
            'role' => 'required',
        ]);

        $roleMap = [
            'super_admin' => 1,
            'admin' => 2,
            'user' => 3
        ];

        $user = User::create([
            'username' => $request->email, // ใช้ email เป็น username ตามที่ตกลง
            'email' => $request->email,
            'password' => Hash::make($request->password), // เข้ารหัส Password
            'role_id' => $roleId,
            'is_internal' => 1, // ค่าเริ่มต้น: สมมติว่าเป็นคนในไว้ก่อน (หรือรับจาก Form)
        ]);

        // --- ส่งไปหน้าถัดไป หรือกลับหน้ารายการ ---
        // ถ้าต้องการให้ไปกรอกข้อมูลส่วนตัวต่อทันที ให้ Redirect ไปหน้า createInfo
        return redirect()->route('user.create_info', ['username' => $user->username])
                         ->with('success', 'สร้างบัญชีผู้ใช้สำเร็จ กรุณากรอกข้อมูลส่วนตัวต่อ');
    }

    /**
     * 4. แสดงฟอร์ม "เพิ่มข้อมูลส่วนตัว" (Step 2: Info)
     * URI: GET /users/{username}/info/create
     */
    public function createInfo($username)
    {
        // ค้นหา User ก่อนว่ามีจริงไหม
        $user = User::findOrFail($username);

        // ส่งข้อมูล user ไปที่หน้า View เพื่อแสดงชื่อ หรือเช็คสถานะ
        return view('pages.User_Management.add_info_user', compact('user'));
    }

    /**
     * 5. บันทึก "ข้อมูลส่วนตัว" ลงตาราง UserInformation (Step 2 Store)
     * URI: POST /users/{username}/info
     */
    public function storeInfo(Request $request, $username)
    {
        // --- ค้นหา User ---
        $user = User::findOrFail($username);

        // --- ตรวจสอบข้อมูล (Validation) ---
        // ตรงนี้คุณสามารถเพิ่มเงื่อนไขได้ว่า ถ้าเป็นคนนอก ต้องกรอกอะไรบ้าง
        $request->validate([
            'prefix' => 'required',
            'fullname_th' => 'required',
            'phone' => 'required',
            // เพิ่ม Validation อื่นๆ ตามฟอร์ม
        ]);

        // --- บันทึกข้อมูลลงตาราง UserInformation ---
        UserInformation::create([
            'username' => $user->username, // ผูก Foreign Key
            'title' => $request->prefix,
            'firstname' => $request->fullname_th, // สมมติว่าในฟอร์มส่งมาเป็นก้อนเดียว อาจต้อง split หรือปรับฟอร์มให้แยกชื่อ-นามสกุล
            'lastname' => '', // *หมายเหตุ: Database แยก firstname/lastname แต่ฟอร์มส่งมาเป็น fullname_th อาจต้องแก้ฟอร์มหรือตัดคำที่นี่
            'phone_number' => $request->phone,
            'contact_address' => $request->address,
            // 'faculty_id' => ... รับค่าจากฟอร์ม
            // 'department_id' => ... รับค่าจากฟอร์ม
        ]);
        
        // --- อัปเดตสถานะ is_internal ของ User (ถ้ามีการเปลี่ยนในหน้านี้) ---
        if ($request->status == 'outsider') {
             $user->update(['is_internal' => 0]);
        } else {
             $user->update(['is_internal' => 1]);
        }

        return redirect()->route('user_manage')->with('success', 'บันทึกข้อมูลส่วนตัวเรียบร้อยแล้ว');
    }

    /**
     * 6. ลบผู้ใช้งาน (Delete)
     * URI: DELETE /users/{username}
     */
    public function destroy($username)
    {
        // ใช้ DB Transaction เพื่อความปลอดภัย (ลบทั้งคู่ หรือไม่ลบเลย)
        DB::transaction(function () use ($username) {
            // ลบข้อมูลส่วนตัวก่อน (ถ้ามี)
            UserInformation::where('username', $username)->delete();
            
            // ลบ User หลัก
            User::where('username', $username)->delete();
        });

        return redirect()->route('user_manage')->with('success', 'ลบผู้ใช้งานเรียบร้อยแล้ว');
    }
}