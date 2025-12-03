@extends('layouts.main')
@section('content')
<div id="content-header"
    class="fixed top-16 left-4 lg:left-64 right-0 z-30 bg-gray-900 px-4 py-3 shadow-md transition-all duration-300 mt-4">
    <div class="text-md font-medium text-white">
        <a href="{{ route('home') }}" class="text-gray-400">หน้าแรก / </a>
        <a href="{{ route('detailcourse') }}" class="text-white">รายละเอียดการอบรม</a>
    </div>
</div>
{{-- ส่วนของการ์ด รายละเอียดการอบรม --}}

<div class="mt-20 px-4 lg:px-6 pb-8"> 

    {{-- กล่องหลักที่มีรายละเอียด --}}
    <div class="bg-white p-6 md:p-8 rounded-lg shadow-lg">
        <div class="text-xl font-semibold text-gray-800 mb-6 border-b pb-4">
            รายละเอียดการอบรม
        </div>

        {{-- โครงสร้างตารางรายละเอียด (Detail Grid/Table Structure) --}}
        {{-- 1. ปรับลด space-y-4 เป็น space-y-2 --}}
        <div class="space-y-2"> 
            
            {{-- แถว: ชื่อหลักสูตร --}}
            {{-- 2. ปรับลด py-3 เป็น py-2 --}}
            <div class="grid grid-cols-1 md:grid-cols-[150px_1fr] border-b py-2 items-start"> 
                <div class="text-gray-500 font-medium pr-4 mb-1 md:mb-0">ชื่อหลักสูตร :</div>
                <div class="text-gray-800 font-medium">การใช้ CINAHL และ Sport Discus</div> {{-- 3. ปรับ font-bold เป็น font-medium --}}
            </div>

            {{-- แถว: รายละเอียด (มีความยาวมากกว่าแถวอื่น) --}}
            <div class="grid grid-cols-1 md:grid-cols-[150px_1fr] border-b py-2 items-start">
                <div class="text-gray-500 font-medium pr-4 mb-1 md:mb-0">รายละเอียด :</div>
                <div class="text-gray-700">การอบรมนี้จัดขึ้นเพื่อให้นิสิตเรียนรู้และเข้าใจเกี่ยวกับการสืบค้นฐานข้อมูล CINAHL และ Sport Discus...</div>
            </div>

            {{-- แถว: สถานที่ และ สิ่งที่ควรอบรม (แบ่งเป็น 2 คอลัมน์ย่อย) --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-y-2 border-b py-2"> {{-- ปรับ gap-y-4 เป็น gap-y-2 --}}
                <div class="flex items-center">
                    <div class="text-gray-500 font-medium w-[150px]">สถานที่ :</div>
                    <div class="text-gray-700 flex items-center">
                        <svg class="w-4 h-4 mr-1 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.899l-4.243-4.242A8 8 0 1117.657 16.657z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        Cyber Zone I ชั้น 6
                    </div>
                </div>
                <div class="flex items-center">
                    <div class="text-gray-500 font-medium w-[150px]">ลิ้งค์อบรม :</div>
                    <div class="text-gray-700">-</div>
                </div>
            </div>
            
            {{-- แถว: วันที่เริ่มต้น และ วันที่สิ้นสุด (แบ่งเป็น 2 คอลัมน์ย่อย) --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-y-2 border-b py-2"> {{-- ปรับ gap-y-4 เป็น gap-y-2 --}}
                <div class="flex items-center">
                    <div class="text-gray-500 font-medium w-[150px]">วันที่เริ่มต้น :</div>
                    <div class="text-gray-700 flex items-center">
                        <svg class="w-4 h-4 mr-1 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        31 พฤศจิกายน 2568 13.00 น.
                    </div>
                </div>
                <div class="flex items-center">
                    <div class="text-gray-500 font-medium w-[150px]">วันที่สิ้นสุด :</div>
                    <div class="text-gray-700 flex items-center">
                        <svg class="w-4 h-4 mr-1 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        31 พฤศจิกายน 2568 15.30 น.
                    </div>
                </div>
            </div>

            {{-- แถว: วันที่เปิดลงทะเบียน และ วันที่ปิดลงทะเบียน (แบ่งเป็น 2 คอลัมน์ย่อย) --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-y-2 border-b py-2"> {{-- ปรับ gap-y-4 เป็น gap-y-2 --}}
                <div class="flex items-center">
                    <div class="text-gray-500 font-medium w-[150px]">วันที่เปิดลงทะเบียน :</div>
                    <div class="text-gray-700">11 พฤศจิกายน 2568 09.00 น.</div>
                </div>
                <div class="flex items-center">
                    <div class="text-gray-500 font-medium w-[150px]">วันที่ปิดลงทะเบียน :</div>
                    <div class="text-gray-700">25 พฤศจิกายน 2568 17.00 น.</div>
                </div>
            </div>

            {{-- แถว: จำนวนที่นั่ง --}}
            <div class="grid grid-cols-1 md:grid-cols-[150px_1fr] py-2 items-center">
                <div class="text-gray-500 font-medium pr-4 mb-1 md:mb-0">จำนวนที่นั่ง/เหลือ :</div>
                <div class="text-gray-800">50/42</div>
            </div>

        </div>
        
        {{-- ปุ่มลงทะเบียน (Registration Button) --}}
        <div class="flex justify-center mt-6 pt-4"> {{-- ปรับ mt-8 เป็น mt-6 --}}
            <a href="/" class="bg-green-500 hover:bg-green-600 text-white font-bold py-2.5 px-8 rounded-lg transition duration-150 ease-in-out shadow-lg shadow-green-500/50">
                ลงทะเบียน
            </a>
        </div>
    </div>
</div>


@endsection