@extends('layouts.main')

@section('content')
<div id="content-header"
    class="fixed top-16 left-4 lg:left-64 right-0 z-30 bg-gray-900 px-4 py-2 shadow-md transition-all duration-300 mt-4">
    <div class="text-md font-medium text-white">
        <span class="text-gray-400">การจัดการ / </span>
        <a href="{{ route('user_manage') }}" class="text-gray-400 hover:text-white transition">ข้อมูลผู้ใช้งานและสิทธิ์การใช้งาน / </a>
        <span class="text-white">เพิ่มข้อมูลส่วนตัว</span>
    </div>
</div>

<div class="mt-20 px-4 lg:px-6 pb-2 h-[calc(100vh-120px)] flex flex-col">

    <div class="flex items-end pl-1 relative z-10 space-x-1 shrink-0">
        <a href="{{ route('add_user') }}" class="flex items-center gap-2 bg-gray-300 hover:bg-gray-200 text-gray-600 text-sm font-medium px-6 py-2 rounded-t-lg shadow-inner border-t border-l border-r border-gray-300 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
            ข้อมูลผู้ใช้งาน
        </a>

        <div class="flex items-center gap-2 bg-white text-yellow-600 text-sm font-bold px-6 py-2 rounded-t-lg shadow-sm border-t border-l border-r border-gray-200 relative -mb-px z-20 cursor-default">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path></svg>
            ข้อมูลส่วนตัว
        </div>
    </div>

    <div class="bg-gray-200 p-4 rounded-b-lg rounded-tr-lg shadow-md relative z-0 flex-1 flex flex-col overflow-hidden">
        
        <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-200 h-full overflow-y-auto">
            <form action="#" method="POST" class="h-full flex flex-col">
                @csrf
                
                <div class="space-y-4 max-w-5xl mx-auto w-full flex-1">
                    
                    <div class="flex flex-col w-full space-y-4">
                        <div class="w-full">
                            <h3 class="text-base font-bold text-gray-800 mb-2 pl-2 border-l-4 border-yellow-400 w-full text-left">ข้อมูลส่วนตัว</h3>
                            
                            <div class="mb-4">
                                <div class="border border-gray-200 rounded-sm overflow-hidden flex flex-col md:flex-row w-full md:w-1/2">
                                    <div class="w-full md:w-[150px] bg-gray-50 p-2 flex items-center justify-start border-r border-gray-200">
                                        <label for="prefix" class="font-bold text-gray-600 text-sm pl-2">คำนำหน้า :</label>
                                    </div>
                                    <div class="p-2 bg-white flex items-center justify-start flex-1">
                                        <select id="prefix" name="prefix" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-yellow-400 focus:border-yellow-400 block w-full p-2">
                                            <option selected disabled>เลือกคำนำหน้า</option>
                                            <option value="boy">เด็กชาย</option>
                                            <option value="girl">เด็กหญิง</option>
                                            <option value="mr">นาย</option>
                                            <option value="ms">นางสาว</option>
                                            <option value="mrs">นาง</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-4">
                                <div class="border border-gray-200 rounded-sm overflow-hidden flex flex-col md:flex-row">
                                    <div class="w-full md:w-[150px] bg-gray-50 p-2 flex items-center justify-start border-r border-gray-200">
                                        <label for="fullname_th" class="font-bold text-gray-600 text-sm pl-2">ชื่อ - นามสกุล :</label>
                                    </div>
                                    <div class="p-2 bg-white flex items-center justify-start flex-1">
                                        <input type="text" id="fullname_th" name="fullname_th" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-yellow-400 focus:border-yellow-400 block w-full p-2" placeholder="ระบุชื่อ-นามสกุล">
                                    </div>
                                </div>
                                <div class="border border-gray-200 rounded-sm overflow-hidden flex flex-col md:flex-row">
                                    <div class="w-full md:w-[150px] bg-gray-50 p-2 flex items-center justify-start border-r border-gray-200">
                                        <label for="fullname_en" class="font-bold text-gray-600 text-sm pl-2">ชื่อ (อังกฤษ) :</label>
                                    </div>
                                    <div class="p-2 bg-white flex items-center justify-start flex-1">
                                        <input type="text" id="fullname_en" name="fullname_en" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-yellow-400 focus:border-yellow-400 block w-full p-2" placeholder="Name - Surname">
                                    </div>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="border border-gray-200 rounded-sm overflow-hidden flex flex-col md:flex-row h-fit">
                                    <div class="w-full md:w-[150px] bg-gray-50 p-2 flex items-center justify-start border-r border-gray-200">
                                        <label for="phone" class="font-bold text-gray-600 text-sm pl-2">เบอร์โทรศัพท์ :</label>
                                    </div>
                                    <div class="p-2 bg-white flex items-center justify-start flex-1">
                                        <input type="tel" id="phone" name="phone" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-yellow-400 focus:border-yellow-400 block w-full p-2" placeholder="08xxxxxxxx">
                                    </div>
                                </div>
                                <div class="border border-gray-200 rounded-sm overflow-hidden flex flex-col md:flex-row">
                                    <div class="w-full md:w-[150px] bg-gray-50 p-2 flex items-start pt-3 justify-start border-r border-gray-200">
                                        <label for="address" class="font-bold text-gray-600 text-sm pl-2">ที่อยู่ติดต่อได้ :</label>
                                    </div>
                                    <div class="p-2 bg-white flex items-center justify-start flex-1">
                                        <textarea id="address" name="address" rows="2" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-yellow-400 focus:border-yellow-400 block w-full p-2 resize-none" placeholder="ระบุที่อยู่ติดต่อ"></textarea>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                    <div class="flex flex-col w-full space-y-4 mt-6">
                        <div class="w-full">
                            <h3 class="text-base font-bold text-gray-800 mb-2 pl-2 border-l-4 border-yellow-400 w-full text-left">ข้อมูลสังกัด</h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-4">
                                <div class="border border-gray-200 rounded-sm overflow-hidden flex flex-col md:flex-row">
                                    <div class="w-full md:w-[150px] bg-gray-50 p-2 flex items-center justify-start border-r border-gray-200">
                                        <label for="status" class="font-bold text-gray-600 text-sm pl-2">สถานะผู้เข้าร่วม :</label>
                                    </div>
                                    <div class="p-2 bg-white flex items-center justify-start flex-1">
                                        <select id="status" name="status" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-yellow-400 focus:border-yellow-400 block w-full p-2">
                                            <option selected disabled>เลือกสถานะ</option>
                                            <option value="student">นิสิต</option>
                                            <option value="staff">บุคลากร</option>
                                            <option value="outsider">บุคคลภายนอก</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="border border-gray-200 rounded-sm overflow-hidden flex flex-col md:flex-row">
                                    <div class="w-full md:w-[150px] bg-gray-50 p-2 flex items-center justify-start border-r border-gray-200">
                                        <label for="faculty" class="font-bold text-gray-600 text-xs pl-2">คณะ/หน่วยงาน :<br><span class="font-normal text-[10px]">(สำหรับนิสิต/บุคลากร)</span></label>
                                    </div>
                                    <div class="p-2 bg-white flex items-center justify-start flex-1">
                                        <input type="text" id="faculty" name="faculty" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-yellow-400 focus:border-yellow-400 block w-full p-2" placeholder="ระบุคณะหรือหน่วยงาน">
                                    </div>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="border border-gray-200 rounded-sm overflow-hidden flex flex-col md:flex-row">
                                    <div class="w-full md:w-[150px] bg-gray-50 p-2 flex items-center justify-start border-r border-gray-200">
                                        <label for="major" class="font-bold text-gray-600 text-xs pl-2">หลักสูตร/สาขา :<br><span class="font-normal text-[10px]">(สำหรับนิสิต/บุคลากร)</span></label>
                                    </div>
                                    <div class="p-2 bg-white flex items-center justify-start flex-1">
                                        <input type="text" id="major" name="major" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-yellow-400 focus:border-yellow-400 block w-full p-2" placeholder="ระบุหลักสูตร/สาขา">
                                    </div>
                                </div>
                                <div class="border border-gray-200 rounded-sm overflow-hidden flex flex-col md:flex-row">
                                    <div class="w-full md:w-[150px] bg-gray-50 p-2 flex items-center justify-start border-r border-gray-200">
                                        <label for="organization" class="font-bold text-gray-600 text-xs pl-2">ชื่อองค์กร/สถาบัน :<br><span class="font-normal text-[10px]">(สำหรับบุคคลภายนอก)</span></label>
                                    </div>
                                    <div class="p-2 bg-white flex items-center justify-start flex-1">
                                        <input type="text" id="organization" name="organization" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-yellow-400 focus:border-yellow-400 block w-full p-2" placeholder="ระบุชื่อองค์กร (สำหรับบุคคลภายนอก)">
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>

                <div class="flex justify-center gap-4 mt-auto pt-8 shrink-0">
                    <button type="submit" 
                        class="text-gray-900 bg-blue-400 font-bold rounded-lg text-lg px-8 py-2 text-center shadow-md transition-all hover:bg-blue-500">
                        บันทึก
                    </button>
                    
                    <a href="{{ route('user_manage') }}" 
                        class="text-gray-600 bg-red-400 font-bold rounded-lg text-lg px-8 py-2 text-center shadow-md transition-all hover:bg-red-500">
                        ยกเลิก
                    </a>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection