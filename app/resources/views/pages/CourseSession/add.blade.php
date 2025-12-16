@extends('layouts.main')

@section('content')
<div id="content-header"
    class="fixed top-16 left-4 lg:left-64 right-0 z-30 bg-gray-900 px-4 py-3 shadow-md transition-all duration-300 mt-4">
    <div class="text-md font-medium text-white">
        <span class="text-gray-400">การจัดการ / </span>
        <a href="{{ route('course-session.index') }}" class="text-gray-400 hover:text-white transition">รอบการอบรม / </a>
        <span class="text-white">เพิ่มรอบการอบรม</span>
    </div>
</div>

{{-- ส่วนของการ์ด เพิ่มรอบการอบรม --}}
<div class="mt-20 px-4 lg:px-6 pb-8">            
    <div class="bg-gray-200 p-8 rounded-lg mt-1"> 
        <div class="border-b px-1 -mt-3 mb-4 flex justify-between items-end">
            <div class="text-xl font-semibold text-gray-800">เพิ่มรอบการอบรม</div>
        </div>
<!-- ส่วนกรอกข้อมูล -->
        <div class="bg-white rounded-b-lg shadow overflow-hidden pb-6">
            
            <form action="#" method="POST">
                @csrf
                <div class="flex flex-col text-sm text-gray-800 bg-white border border-gray-200 rounded-sm overflow-hidden shadow-sm">
                    
                    <div class="flex flex-col md:flex-row bg-white border-b border-gray-200">
                        <div class="w-full md:w-[200px] p-3 md:text-right font-bold text-gray-600 flex items-center justify-start md:justify-end bg-gray-50">
                            ชื่อหลักสูตร :
                        </div>
                        <div class="flex-1 p-2 flex items-center">
                            <input type="text" name="course_name" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-yellow-400 focus:border-yellow-400 block w-full p-2.5" placeholder="กรอกชื่อหลักสูตรอบรม" required>
                        </div>
                    </div>

                    <div class="flex flex-col md:flex-row bg-white border-b border-gray-200">
                        <div class="w-full md:w-[200px] p-3 md:text-right font-bold text-gray-600 flex items-start justify-start md:justify-end bg-gray-50">
                            รายละเอียด :
                        </div>
                        <div class="flex-1 p-2 flex items-start">
                            <textarea name="description" rows="3" class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-yellow-400 focus:border-yellow-400" placeholder="กรอกรายละเอียดหลักสูตรอบรม"></textarea>
                        </div>
                    </div>

                    <div class="flex flex-col md:flex-row bg-white border-b border-gray-200">
                        <div class="flex-1 flex flex-col md:flex-row">
                            <div class="w-full md:w-[200px] p-3 md:text-right font-bold text-gray-600 flex items-center justify-start md:justify-end bg-gray-50">
                                สถานที่ :
                            </div>
                            <div class="flex-1 p-2 flex items-center font-medium">
                                <button type="button" data-modal-target="select-location-modal" data-modal-toggle="select-location-modal" class="w-full">
                                <a href="#" class="flex items-center w-full bg-gray-50 border border-gray-300 text-gray-500 text-sm rounded-lg focus:ring-yellow-400 focus:border-yellow-400 p-2.5 hover:bg-gray-100 transition">
                                    <svg class="w-4 h-4 mr-2 text-gray-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24">
                                        <path fill-rule="evenodd" d="M11.906 1.994a8.002 8.002 0 0 1 8.09 8.421 7.996 7.996 0 0 1-1.297 3.957.996.996 0 0 1-.133.204l-.108.129c-.178.243-.37.477-.573.699l-5.112 6.224a1 1 0 0 1-1.545 0L5.982 15.26l-.002-.002a18.146 18.146 0 0 1-.309-.38l-.133-.163a.999.999 0 0 1-.13-.202 7.995 7.995 0 0 1 6.498-12.518ZM15 9.997a3 3 0 1 1-5.999 0 3 3 0 0 1 5.999 0Z" clip-rule="evenodd"/>
                                    </svg>
                                    เลือกสถานที่
                                </a>
                                <input type="hidden" name="location" id="location_id">
                                </button>
                            </div>
                        </div>
                        
                        <div class="flex-1 flex flex-col md:flex-row border-t md:border-t-0 md:border-l border-gray-100">
                            <div class="w-full md:w-[150px] p-3 md:text-right font-bold text-gray-600 flex items-center justify-start md:justify-end bg-gray-50">
                                ลิ้งค์อบรม :
                            </div>
                            <div class="flex-1 p-2 flex items-center">
                                <input type="url" name="online_link" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-yellow-400 focus:border-yellow-400 block w-full p-2.5" placeholder="กรอกลิ้งค์อบรมออนไลน์">
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col md:flex-row bg-white border-b border-gray-200">
                        <div class="flex-1 flex flex-col md:flex-row">
                            <div class="w-full md:w-[200px] p-3 md:text-right font-bold text-gray-600 flex items-center justify-start md:justify-end bg-gray-50">
                                วันที่เริ่มต้น :
                            </div>
                            <div class="flex-1 p-2 flex items-center">
                                <div class="relative w-full">
                                    <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                                        <svg class="w-4 h-4 text-gray-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M20 4a2 2 0 0 0-2-2h-2V1a1 1 0 0 0-2 0v1h-3V1a1 1 0 0 0-2 0v1H6V1a1 1 0 0 0-2 0v1H2a2 2 0 0 0-2 2v2h20V4ZM0 18a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8H0v10Zm5-8h10a1 1 0 0 1 0 2H5a1 1 0 0 1 0-2Z"/>
                                        </svg>
                                    </div>
                                    <input type="datetime-local" name="start_date" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full ps-10 p-2.5" placeholder="เลือกวันที่">
                                </div>
                            </div>
                        </div>
                        <div class="flex-1 flex flex-col md:flex-row border-t md:border-t-0 md:border-l border-gray-100">
                            <div class="w-full md:w-[150px] p-3 md:text-right font-bold text-gray-600 flex items-center justify-start md:justify-end bg-gray-50">
                                วันที่สิ้นสุด :
                            </div>
                            <div class="flex-1 p-2 flex items-center">
                                <div class="relative w-full">
                                    <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                                        <svg class="w-4 h-4 text-gray-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M20 4a2 2 0 0 0-2-2h-2V1a1 1 0 0 0-2 0v1h-3V1a1 1 0 0 0-2 0v1H6V1a1 1 0 0 0-2 0v1H2a2 2 0 0 0-2 2v2h20V4ZM0 18a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8H0v10Zm5-8h10a1 1 0 0 1 0 2H5a1 1 0 0 1 0-2Z"/>
                                        </svg>
                                    </div>
                                    <input type="datetime-local" name="end_date" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full ps-10 p-2.5" placeholder="เลือกวันที่">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col md:flex-row bg-white border-b border-gray-200">
                        <div class="flex-1 flex flex-col md:flex-row">
                            <div class="w-full md:w-[200px] p-3 md:text-right font-bold text-gray-600 flex items-center justify-start md:justify-end bg-gray-50">
                                วันที่เปิดลงทะเบียน :
                            </div>
                            <div class="flex-1 p-2 flex items-center">
                                <div class="relative w-full">
                                    <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                                        <svg class="w-4 h-4 text-gray-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M20 4a2 2 0 0 0-2-2h-2V1a1 1 0 0 0-2 0v1h-3V1a1 1 0 0 0-2 0v1H6V1a1 1 0 0 0-2 0v1H2a2 2 0 0 0-2 2v2h20V4ZM0 18a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8H0v10Zm5-8h10a1 1 0 0 1 0 2H5a1 1 0 0 1 0-2Z"/>
                                        </svg>
                                    </div>
                                    <input type="datetime-local" name="reg_start_date" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full ps-10 p-2.5" placeholder="เลือกวันที่">
                                </div>
                            </div>
                        </div>
                        <div class="flex-1 flex flex-col md:flex-row border-t md:border-t-0 md:border-l border-gray-100">
                            <div class="w-full md:w-[150px] p-3 md:text-right font-bold text-gray-600 flex items-center justify-start md:justify-end bg-gray-50">
                                วันที่ปิดลงทะเบียน :
                            </div>
                            <div class="flex-1 p-2 flex items-center">
                                <div class="relative w-full">
                                    <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                                        <svg class="w-4 h-4 text-gray-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M20 4a2 2 0 0 0-2-2h-2V1a1 1 0 0 0-2 0v1h-3V1a1 1 0 0 0-2 0v1H6V1a1 1 0 0 0-2 0v1H2a2 2 0 0 0-2 2v2h20V4ZM0 18a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8H0v10Zm5-8h10a1 1 0 0 1 0 2H5a1 1 0 0 1 0-2Z"/>
                                        </svg>
                                    </div>
                                    <input type="datetime-local" name="reg_end_date" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full ps-10 p-2.5" placeholder="เลือกวันที่">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col md:flex-row bg-white border-b border-gray-200">
                        <div class="flex-1 flex flex-col md:flex-row">
                            <div class="w-full md:w-[200px] p-3 md:text-right font-bold text-gray-600 flex items-center justify-start md:justify-end bg-gray-50">
                                จำนวนที่นั่ง :
                            </div>
                            <div class="flex-1 p-2 flex items-center">
                                <input type="number" name="capacity" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-yellow-400 focus:border-yellow-400 block w-full p-2.5" placeholder="กรอกจำนวนที่นั่ง" required>
                            </div>
                        </div>
                        <div class="flex-1 flex flex-col justify-center border-t md:border-t-0 md:border-l border-gray-100 bg-white">
                             <label class="p-3 inline-flex items-center cursor-pointer">
                                <input type="checkbox" value="" class="sr-only peer" checked>
                                <div class="relative w-9 h-5 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-green-600"></div>
                                <span class="ms-3 text-sm font-medium text-gray-900">ปิดรับลงทะเบียนอัตโนมัติเมื่อที่นั่งเต็ม</span>
                            </label>
                            <label class="p-3 inline-flex items-center cursor-pointer">
                                <input type="checkbox" value="" class="sr-only peer">
                                <div class="relative w-9 h-5 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-green-600"></div>
                                <span class="ms-3 text-sm font-medium text-gray-900">อนุมัติการลงทะเบียนอัตโนมัติ</span>
                            </label>
                        </div>
                    </div>

                </div>

                <div class="flex justify-center mt-6 pt-4 gap-4">
                    <!-- <button type="submit" class="text-gray-900 bg-blue-400 focus:ring-4 focus:outline-none font-bold rounded-lg text-lg px-8 py-2.5 text-center shadow-md transition-all">
                        ยืนยัน
                    </button> -->
                    <a href="{{ route('course-session.index') }}" class="text-gray-900 bg-blue-400 focus:ring-4 focus:outline-none font-bold rounded-lg text-lg px-8 py-2.5 text-center shadow-md transition-all">
                        ยืนยัน
                    </a>
                    <a href="{{ route('course-session.index') }}" class="text-gray-900 bg-red-400 focus:ring-4 focus:outline-none font-bold rounded-lg text-lg px-8 py-2.5 text-center shadow-md transition-all">
                        ยกเลิก
                    </a>
                </div>

            </form>

        </div>
    </div>
</div>

@include('components.CourseSession.select-location-modal')

@endsection