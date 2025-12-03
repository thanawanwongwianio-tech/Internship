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
    <div class="inline-block bg-gray-200 text-sm font-medium px-4 py-2 rounded-t-lg shadow-sm">ข้อมูลการอบรม</div>

    <div class="bg-gray-200 p-8 rounded-lg mt-1"> <!-- ภายนอกเป็นพื้นสีเทาอ่อน -->
        <!-- หัวข้อแท็บเล็ก -->
            <div class="border-b px-1 -mt-3 mb-4">
                <div class="text-xl font-semibold text-gray-800">รายละเอียดการอบรม</div>
            </div>
        <div class="bg-white rounded-b-lg shadow overflow-hidden pb-6">


<div class="flex flex-col text-sm text-gray-800 bg-white border border-gray-200 rounded-sm overflow-hidden shadow-sm">
                
                <div class="flex flex-col md:flex-row bg-white border-b border-gray-200">
                    <div class="w-full md:w-[200px] p-3 md:text-right font-bold text-gray-600 flex items-center justify-start md:justify-end">
                        ชื่อหลักสูตร :
                    </div>
                    <div class="flex-1 p-3 flex items-center">
                        การใช้ CINAHL และ Sport Disscuss
                    </div>
                </div>

                <div class="flex flex-col md:flex-row bg-gray-50 border-b border-gray-200">
                    <div class="w-full md:w-[200px] p-3 md:text-right font-bold text-gray-600 flex items-start justify-start md:justify-end">
                        รายละเอียด :
                    </div>
                    <div class="flex-1 p-3 flex items-start">
                        การอบรมนี้จัดขึ้นเพื่อให้บัณฑิตเรียนรู้และเข้าใจกับ... (ตัวอย่าง)
                    </div>
                </div>

                <div class="flex flex-col md:flex-row bg-white border-b border-gray-200">
                    <div class="flex-1 flex flex-col md:flex-row">
                        <div class="w-full md:w-[200px] p-3 md:text-right font-bold text-gray-600 flex items-center justify-start md:justify-end">
                            สถานที่ :
                        </div>
                        <div class="flex-1 p-3 flex items-center font-medium">
                            <svg class="w-4 h-4 text-gray-800 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            Cyber Zone I ชั้น 6
                        </div>
                    </div>
                    <div class="flex-1 flex flex-col md:flex-row border-t md:border-t-0 md:border-l border-gray-100">
                        <div class="w-full md:w-[150px] p-3 md:text-right font-bold text-gray-600 flex items-center justify-start md:justify-end">
                            ลิงค์อบรม :
                        </div>
                        <div class="flex-1 p-3 flex items-center text-gray-400">
                           
                        </div>
                    </div>
                </div>

                <div class="flex flex-col md:flex-row bg-gray-50 border-b border-gray-200">
                    <div class="flex-1 flex flex-col md:flex-row">
                        <div class="w-full md:w-[200px] p-3 md:text-right font-bold text-gray-600 flex items-center justify-start md:justify-end">
                            วันที่เริ่มต้น :
                        </div>
                        <div class="flex-1 p-3 flex items-center">
                            <svg class="w-4 h-4 text-gray-700 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            31 พฤศจิกายน 2568 13.00 น.
                        </div>
                    </div>
                    <div class="flex-1 flex flex-col md:flex-row border-t md:border-t-0 md:border-l border-gray-200">
                        <div class="w-full md:w-[150px] p-3 md:text-right font-bold text-gray-600 flex items-center justify-start md:justify-end">
                            วันที่สิ้นสุด :
                        </div>
                        <div class="flex-1 p-3 flex items-center">
                            <svg class="w-4 h-4 text-gray-700 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            31 พฤศจิกายน 2568 15.30 น.
                        </div>
                    </div>
                </div>

                <div class="flex flex-col md:flex-row bg-white border-b border-gray-200">
                    <div class="flex-1 flex flex-col md:flex-row">
                        <div class="w-full md:w-[200px] p-3 md:text-right font-bold text-gray-600 flex items-center justify-start md:justify-end">
                            วันที่เปิดลงทะเบียน :
                        </div>
                        <div class="flex-1 p-3 flex items-center">
                            <svg class="w-4 h-4 text-gray-700 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            11 พฤศจิกายน 2568 09.00 น.
                        </div>
                    </div>
                    <div class="flex-1 flex flex-col md:flex-row border-t md:border-t-0 md:border-l border-gray-100">
                        <div class="w-full md:w-[150px] p-3 md:text-right font-bold text-gray-600 flex items-center justify-start md:justify-end">
                            วันที่ปิดลงทะเบียน :
                        </div>
                        <div class="flex-1 p-3 flex items-center">
                            <svg class="w-4 h-4 text-gray-700 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            25 พฤศจิกายน 2568 17.00 น.
                        </div>
                    </div>
                </div>

                <div class="flex flex-col md:flex-row bg-gray-50">
                    <div class="w-full md:w-[200px] p-3 md:text-right font-bold text-gray-600 flex items-center justify-start md:justify-end">
                        จำนวนที่นั่ง/เหลือ :
                    </div>
                    <div class="flex-1 p-3 flex items-center">
                        50 / 42
                    </div>
                </div>
            </div>

         <div class="flex justify-center mt-6 pt-4"> {{-- ปรับ mt-8 เป็น mt-6 --}}
            <a href="{{ route('home') }}" class="bg-green-500 hover:bg-green-600 text-white font-bold py-2.5 px-8 rounded-lg transition duration-150 ease-in-out shadow-lg shadow-green-500/50">
                ลงทะเบียน
            </a>
        </div>

        </div>
        </div>
    </div>


@endsection