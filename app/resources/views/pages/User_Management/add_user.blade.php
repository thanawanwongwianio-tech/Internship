@extends('layouts.main')

@section('content')
<div id="content-header"
    class="fixed top-16 left-4 lg:left-64 right-0 z-30 bg-gray-900 px-4 py-3 shadow-md transition-all duration-300 mt-4">
    <div class="text-md font-medium text-white">
        <span class="text-gray-400">การจัดการ / </span>
        <a href="{{ route('user_manage') }}" class="text-gray-400 hover:text-white transition">ข้อมูลผู้ใช้งานและสิทธิ์การใช้งาน / </a>
        <span class="text-white">เพิ่มข้อมูลผู้ใช้งาน</span>
    </div>
</div>

<div class="mt-20 px-4 lg:px-6 space-y-0.5">
    

    <div class="flex items-end relative z-10 space-x-1">
        <div class="flex items-center gap-2 bg-white text-yellow-600 text-sm font-bold px-6 py-3 rounded-t-lg shadow-sm border-t border-l border-r border-gray-200 relative -mb-px z-20 cursor-default">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
            ข้อมูลผู้ใช้งาน
        </div>
        <a href="#" class="flex items-center gap-2 bg-gray-300 text-gray-600 text-sm font-medium px-6 py-3 rounded-t-lg shadow-inner border-t border-l border-r border-gray-300 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path></svg>
            ข้อมูลส่วนตัว
        </a>
    </div>


        
        <div class="bg-white shadow-sm p-8 border border-gray-200 relative">
            <form action="#" method="POST">
                @csrf
                
                <div class="space-y-3 max-w-4xl mx-auto flex flex-col items-center"> 
                    
                    <div> 
                        <h3 class="text-lg font-bold text-gray-800 mb-2">อีเมล (Email) และชื่อผู้ใช้ (Username)</h3>
                        <div class="border border-gray-200 rounded-sm flex flex-col md:flex-row">
                            <div class="w-full md:w-[150px] p-3 flex items-center justify-start border-r border-gray-200">
                                <label for="email" class="font-bold text-gray-600 text-sm">อีเมล :</label>
                            </div>
                            <div class="p-2 bg-white flex items-center justify-start"> 
                                <input type="email" id="email" name="email" 
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg w-80 p-2" 
                                    placeholder="name@example.com" required>
                            </div>
                        </div>
                        <div class="border border-gray-200 rounded-sm flex flex-col md:flex-row">
                            <div class="w-full md:w-[150px] p-3 flex items-center justify-start border-r border-gray-200">
                                <label for="username" class="font-bold text-gray-600 text-sm">ชื่อผู้ใช้ :</label>
                            </div>
                            <div class="p-2 bg-white flex items-center justify-start"> 
                                <input type="text" id="username" name="username" 
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg w-80 p-2" 
                                    placeholder="กรอกชื่อผู้ใช้" required>
                            </div>
                        </div>
                    </div>


                    <div>
                        <h3 class="text-lg font-bold text-gray-800 mb-2">รหัสผ่าน (Password)</h3>
                        <div class="border border-gray-200 rounded-sm">
                            <div class="flex flex-col md:flex-row border-b border-gray-200">
                                <div class="w-full md:w-[150px] p-3 flex items-center justify-start border-r border-gray-200">
                                    <label for="password" class="font-bold text-gray-600 text-sm">รหัสผ่าน :</label>
                                </div>
                                <div class="p-2 bg-white relative flex items-center justify-start"> 
                                    <input type="password" id="password" name="password" 
                                        class="border border-gray-300 bg-gray-50 text-gray-900 text-sm rounded-lg focus:ring-yellow-400 focus:border-yellow-400 block w-80 p-2" 
                                        placeholder="••••••••" required>
                                </div>
                            </div>
                            <div class="flex flex-col md:flex-row">
                                <div class="w-full md:w-[150px] p-3 flex items-center justify-start border-r border-gray-200">
                                    <label for="password_confirmation" class="font-bold text-gray-600 text-sm">ยืนยันรหัสผ่าน :</label>
                                </div>
                                <div class="p-2 bg-white relative flex items-center justify-start"> 
                                    <input type="password" id="password_confirmation" name="password_confirmation" 
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-yellow-400 focus:border-yellow-400 block w-80 p-2" 
                                        placeholder="••••••••" required>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div>
                        <div class="rounded-sm flex flex-col md:flex-row">
                            <div class="w-full md:w-[150px] p-3 flex justify-end">
                                <label for="role" class="font-bold text-gray-600 text-sm">สิทธิ์การใช้งาน :</label>
                            </div>
                            <div class="bg-white flex"> 
                                <select id="role" name="role" 
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg w-64 p-2">
                                    <option selected disabled>เลือกสิทธิ์การใช้งาน</option>
                                    <option value="super_admin">SuperAdmin</option>
                                    <option value="admin">Admin</option>
                                    <option value="user">User</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-center gap-4 pt-4 w-full">
                        <!-- <button type="submit" 
                            class="text-gray-900 bg-blue-400 font-bold rounded-lg text-lg px-8 py-2 text-center shadow-md transition-all">
                            บันทึก
                        </button> -->
                        <a href="{{ route('add_info_user') }}" 
                            class="text-gray-900 bg-blue-400 font-bold rounded-lg text-lg px-8 py-2 text-center shadow-md transition-all">
                            บันทึก
                        </a> 
                        
                        <a href="{{ route('user_manage') }}" 
                            class="text-gray-600 bg-red-400 font-bold rounded-lg text-lg px-8 py-2 text-center shadow-md transition-all">
                            ยกเลิก
                        </a>
                    </div>

                </div>
            </form>
        </div>

</div>
@endsection