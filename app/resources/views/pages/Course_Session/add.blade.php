@extends('layouts.main')

@section('content')
<div id="content-header"
    class="bg-gray-900 px-4 py-3 shadow-md transition-all duration-300 flex-shrink-0 mt-4">
    <div class="text-md font-medium text-white">
        <span class="text-gray-400">การจัดการ / </span>
        <a href="{{ route('course_session') }}" class="text-gray-400 hover:text-white transition">รอบการอบรม / </a>
        <span class="text-white">เพิ่มรอบการอบรม</span>
    </div>
</div>

<div class="p-4">
    <h2 class="text-gray-800 text-lg font-bold hidden md:block">เพิ่มรอบการอบรม</h2>
</div>

<div class="px-4 pb-8">
    <div class="bg-white rounded-lg shadow-md p-6 border border-gray-200">
        
        <form action="#" method="POST">
            @csrf
            
            <div class="grid gap-6 mb-6 md:grid-cols-2">
                
                <div class="col-span-2">
                    <label for="course_name" class="block mb-2 text-sm font-medium text-gray-900">ชื่อหลักสูตร :</label>
                    <input type="text" id="course_name" name="course_name" 
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-yellow-400 focus:border-yellow-400 block w-full p-2.5" 
                        placeholder="กรอกชื่อหลักสูตรอบรม" required>
                </div>

                <div class="col-span-2">
                    <label for="description" class="block mb-2 text-sm font-medium text-gray-900">รายละเอียด :</label>
                    <textarea id="description" name="description" rows="4" 
                        class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-yellow-400 focus:border-yellow-400" 
                        placeholder="กรอกรายละเอียดหลักสูตรอบรม"></textarea>
                </div>

                <div>
                    <label for="location" class="block mb-2 text-sm font-medium text-gray-900">สถานที่ :</label>
                    <select id="location" name="location" 
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-yellow-400 focus:border-yellow-400 block w-full p-2.5">
                        <option selected>เลือกสถานที่</option>
                        <option value="cyber_zone_1">Cyber Zone I ชั้น 6</option>
                        <option value="com_room_1">ห้องคอมพิวเตอร์ 1</option>
                        <option value="online">ออนไลน์ (Zoom/Google Meet)</option>
                    </select>
                </div>

                <div>
                    <label for="online_link" class="block mb-2 text-sm font-medium text-gray-900">ลิ้งค์อบรม :</label>
                    <input type="url" id="online_link" name="online_link" 
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-yellow-400 focus:border-yellow-400 block w-full p-2.5" 
                        placeholder="กรอกลิ้งค์อบรมออนไลน์">
                </div>

                <div>
                    <label for="start_date" class="block mb-2 text-sm font-medium text-gray-900">วันที่เริ่มต้น :</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                            <svg class="w-4 h-4 text-gray-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M20 4a2 2 0 0 0-2-2h-2V1a1 1 0 0 0-2 0v1h-3V1a1 1 0 0 0-2 0v1H6V1a1 1 0 0 0-2 0v1H2a2 2 0 0 0-2 2v2h20V4ZM0 18a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8H0v10Zm5-8h10a1 1 0 0 1 0 2H5a1 1 0 0 1 0-2Z"/>
                            </svg>
                        </div>
                        <input type="datetime-local" id="start_date" name="start_date" 
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-yellow-400 focus:border-yellow-400 block w-full ps-10 p-2.5" 
                            placeholder="เลือกวันที่">
                    </div>
                </div>

                <div>
                    <label for="end_date" class="block mb-2 text-sm font-medium text-gray-900">วันที่สิ้นสุด :</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                            <svg class="w-4 h-4 text-gray-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M20 4a2 2 0 0 0-2-2h-2V1a1 1 0 0 0-2 0v1h-3V1a1 1 0 0 0-2 0v1H6V1a1 1 0 0 0-2 0v1H2a2 2 0 0 0-2 2v2h20V4ZM0 18a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8H0v10Zm5-8h10a1 1 0 0 1 0 2H5a1 1 0 0 1 0-2Z"/>
                            </svg>
                        </div>
                        <input type="datetime-local" id="end_date" name="end_date" 
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-yellow-400 focus:border-yellow-400 block w-full ps-10 p-2.5" 
                            placeholder="เลือกวันที่">
                    </div>
                </div>

                <div>
                    <label for="reg_start_date" class="block mb-2 text-sm font-medium text-gray-900">วันที่เปิดลงทะเบียน :</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                            <svg class="w-4 h-4 text-gray-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M20 4a2 2 0 0 0-2-2h-2V1a1 1 0 0 0-2 0v1h-3V1a1 1 0 0 0-2 0v1H6V1a1 1 0 0 0-2 0v1H2a2 2 0 0 0-2 2v2h20V4ZM0 18a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8H0v10Zm5-8h10a1 1 0 0 1 0 2H5a1 1 0 0 1 0-2Z"/>
                            </svg>
                        </div>
                        <input type="datetime-local" id="reg_start_date" name="reg_start_date" 
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-yellow-400 focus:border-yellow-400 block w-full ps-10 p-2.5" 
                            placeholder="เลือกวันที่">
                    </div>
                </div>

                <div>
                    <label for="reg_end_date" class="block mb-2 text-sm font-medium text-gray-900">วันที่ปิดลงทะเบียน :</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                            <svg class="w-4 h-4 text-gray-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M20 4a2 2 0 0 0-2-2h-2V1a1 1 0 0 0-2 0v1h-3V1a1 1 0 0 0-2 0v1H6V1a1 1 0 0 0-2 0v1H2a2 2 0 0 0-2 2v2h20V4ZM0 18a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8H0v10Zm5-8h10a1 1 0 0 1 0 2H5a1 1 0 0 1 0-2Z"/>
                            </svg>
                        </div>
                        <input type="datetime-local" id="reg_end_date" name="reg_end_date" 
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-yellow-400 focus:border-yellow-400 block w-full ps-10 p-2.5" 
                            placeholder="เลือกวันที่">
                    </div>
                </div>

                <div class="col-span-2">
                    <label for="capacity" class="block mb-2 text-sm font-medium text-gray-900">จำนวนที่นั่ง :</label>
                    <input type="number" id="capacity" name="capacity" min="1" 
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-yellow-400 focus:border-yellow-400 block w-full p-2.5" 
                        placeholder="กรอกจำนวนที่นั่ง" required>
                </div>

                <div class="col-span-2 space-y-4">
                    <label class="inline-flex items-center cursor-pointer">
                        <input type="checkbox" value="" class="sr-only peer" checked>
                        <div class="relative w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-green-600"></div>
                        <span class="ms-3 text-sm font-medium text-gray-900">ปิดรับลงทะเบียนอัตโนมัติเมื่อที่นั่งเต็ม</span>
                    </label>

                    <br>

                    <label class="inline-flex items-center cursor-pointer">
                        <input type="checkbox" value="" class="sr-only peer">
                        <div class="relative w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-green-600"></div>
                        <span class="ms-3 text-sm font-medium text-gray-900">อนุมัติการลงทะเบียนอัตโนมัติ</span>
                    </label>
                </div>

            </div>

            <div class="flex items-center justify-center gap-4 mt-8">
                <!-- <button type="submit" class="text-gray-900 bg-yellow-400 hover:bg-yellow-500 focus:ring-4 focus:outline-none focus:ring-yellow-300 font-bold rounded-lg text-lg px-8 py-2.5 text-center shadow-md transition-all">
                    ยืนยัน 
                </button>-->
                <a href="{{ route('course_session') }}" class="text-gray-900 bg-yellow-400 hover:bg-yellow-500 focus:ring-4 focus:outline-none focus:ring-yellow-300 font-bold rounded-lg text-lg px-8 py-2.5 text-center shadow-md transition-all">
                    ยืนยัน 
                </button>
                
                <a href="{{ route('course_session') }}" class="text-gray-600 bg-gray-200 hover:bg-gray-300 focus:ring-4 focus:outline-none focus:ring-gray-100 font-bold rounded-lg text-lg px-8 py-2.5 text-center shadow-md transition-all">
                    ยกเลิก
                </a>
            </div>

        </form>
    </div>
</div>
@endsection