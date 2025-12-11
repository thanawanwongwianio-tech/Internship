<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserInformation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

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
        return view('pages.User_Management.add_info_user', compact('user'));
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
                'institute' => $request->organization, 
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
}