@extends('layouts.main')

@section('content')
<div id="content-header"
    class="fixed top-16 left-4 lg:left-64 right-0 z-30 bg-gray-900 px-4 py-3 shadow-md transition-all duration-300 mt-4">
    <div class="text-md font-medium text-white">
        <span class="text-gray-400">การจัดการ / </span>
        <a href="{{ route('user_manage') }}" class="text-gray-400 hover:text-white transition">ข้อมูลและสิทธิ์ผู้ใช้งาน / </a>
        <span class="text-white">เพิ่มข้อมูลผู้ใช้งาน</span>
    </div>
</div>

<div class="mt-24 px-4 lg:px-6 pb-8">
    
    <div class="flex items-end pl-1 relative z-10 space-x-1">
        <div class="flex items-center gap-2 bg-white text-yellow-600 text-sm font-bold px-6 py-3 rounded-t-lg shadow-sm border-t border-l border-r border-gray-200 relative -mb-px z-20 cursor-default">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
            ข้อมูลผู้ใช้งาน
        </div>

        <a href="#" class="flex items-center gap-2 bg-gray-300 hover:bg-gray-200 text-gray-600 text-sm font-medium px-6 py-3 rounded-t-lg shadow-inner border-t border-l border-r border-gray-300 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path></svg>
            ข้อมูลส่วนตัว
        </a>
    </div>

    <div class="bg-gray-200 p-6 rounded-b-lg rounded-tr-lg shadow-md relative z-0">
        
        <div class="mb-4 border-b border-gray-300 pb-2">
            <h2 class="text-xl font-bold text-gray-800">เพิ่มข้อมูลผู้ใช้งาน</h2>
        </div>

        <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-200">
            <form action="#" method="POST">
                @csrf
                
                <div class="border border-gray-200 rounded-sm overflow-hidden">
                    
                    <div class="flex flex-col md:flex-row border-b border-gray-200">
                        <div class="w-full md:w-[250px] bg-gray-50 p-4 flex items-center justify-start md:justify-end border-r border-gray-200">
                            <label for="email" class="font-bold text-gray-600 text-sm">อีเมล (Email) :</label>
                        </div>
                        <div class="flex-1 p-3 bg-white">
                            <input type="email" id="email" name="email" 
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-yellow-400 focus:border-yellow-400 block w-full p-2.5" 
                                placeholder="name@example.com" required>
                        </div>
                    </div>

                    <div class="flex flex-col md:flex-row border-b border-gray-200">
                        <div class="w-full md:w-[250px] bg-gray-50 p-4 flex items-center justify-start md:justify-end border-r border-gray-200">
                            <label for="password" class="font-bold text-gray-600 text-sm">รหัสผ่าน (Password) :</label>
                        </div>
                        <div class="flex-1 p-3 bg-white relative">
                            <input type="password" id="password" name="password" 
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-yellow-400 focus:border-yellow-400 block w-full p-2.5" 
                                placeholder="••••••••" required>
                        </div>
                    </div>

                    <div class="flex flex-col md:flex-row border-b border-gray-200">
                        <div class="w-full md:w-[250px] bg-gray-50 p-4 flex items-center justify-start md:justify-end border-r border-gray-200">
                            <label for="password_confirmation" class="font-bold text-gray-600 text-sm">ยืนยันรหัสผ่าน :</label>
                        </div>
                        <div class="flex-1 p-3 bg-white relative">
                            <input type="password" id="password_confirmation" name="password_confirmation" 
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-yellow-400 focus:border-yellow-400 block w-full p-2.5" 
                                placeholder="••••••••" required>
                        </div>
                    </div>

                    <div class="flex flex-col md:flex-row"> <div class="w-full md:w-[250px] bg-gray-50 p-4 flex items-center justify-start md:justify-end border-r border-gray-200">
                            <label for="role" class="font-bold text-gray-600 text-sm">สิทธิ์การใช้งาน :</label>
                        </div>
                        <div class="flex-1 p-3 bg-white">
                            <select id="role" name="role" 
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-yellow-400 focus:border-yellow-400 block w-full p-2.5">
                                <option selected disabled>เลือกสิทธิ์การใช้งาน</option>
                                <option value="super_admin">SuperAdmin</option>
                                <option value="admin">Admin</option>
                                <option value="user">User</option>
                            </select>
                        </div>
                    </div>

                </div>

                <div class="flex justify-center gap-4 pt-8">
                    <button type="submit" 
                        class="text-gray-900 bg-yellow-400 hover:bg-yellow-500 focus:ring-4 focus:outline-none focus:ring-yellow-300 font-bold rounded-lg text-lg px-10 py-2.5 text-center shadow-md transition-all">
                        บันทึก
                    </button>
                    
                    <a href="{{ route('user_manage') }}" 
                        class="text-gray-600 bg-gray-200 hover:bg-gray-300 focus:ring-4 focus:outline-none focus:ring-gray-100 font-bold rounded-lg text-lg px-10 py-2.5 text-center shadow-md transition-all">
                        ยกเลิก
                    </a>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection