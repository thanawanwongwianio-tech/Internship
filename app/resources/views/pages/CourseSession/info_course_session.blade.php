@extends('layouts.main')

@section('content')
<div id="content-header"
    class="fixed top-16 left-4 lg:left-64 right-0 z-30 bg-gray-900 px-4 py-3 shadow-md transition-all duration-300 mt-4">
    <div class="text-md font-medium text-white">
        <span class="text-gray-400">การจัดการ / รอบการอบรม / </span>
        <span class="text-white">รายละเอียดรอบการอบรม</span>
    </div>
</div>

<div class="mt-20 px-4 lg:px-6 pb-8">
    
    {{-- ปุ่มควบคุมด้านบน (Top Actions) --}}
    <div class="flex flex-wrap items-center justify-end gap-2 mb-4">
        {{-- ย้อนกลับ --}}
        <a href="{{ route('course-session.index') }}" class="flex items-center gap-1 bg-gray-400 hover:bg-gray-500 text-white font-medium rounded-lg text-sm px-4 py-2 shadow-md transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            ย้อนกลับ
        </a>

        {{-- แก้ไขรอบการอบรม --}}
        <a href="#" class="flex items-center gap-1 bg-yellow-400 hover:bg-yellow-500 text-gray-900 font-bold rounded-lg text-sm px-4 py-2 shadow-md transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
            แก้ไขรอบการอบรม
        </a>

        {{-- จัดการรายชื่อผู้เข้าร่วม --}}
        <a href="#" class="flex items-center gap-1 bg-blue-500 hover:bg-blue-600 text-white font-medium rounded-lg text-sm px-4 py-2 shadow-md transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
            จัดการรายชื่อผู้เข้าร่วม
        </a>

        {{-- เช็คชื่อผู้เข้าอบรม --}}
        <a href="#" class="flex items-center gap-1 bg-blue-500 hover:bg-blue-600 text-white font-medium rounded-lg text-sm px-4 py-2 shadow-md transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
            เช็คชื่อผู้เข้าอบรม
        </a>

        {{-- อนุมัติวุฒิบัตร --}}
        <a href="#" class="flex items-center gap-1 bg-green-500 hover:bg-green-600 text-white font-medium rounded-lg text-sm px-4 py-2 shadow-md transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            อนุมัติวุฒิบัตร
        </a>
    </div>

    {{-- การ์ดแสดงรายละเอียด --}}
    <div class="bg-gray-200 p-8 rounded-lg mt-1"> 
        <div class="border-b px-1 -mt-3 mb-4 flex justify-between items-end">
            <div class="text-xl font-semibold text-gray-800">รายละเอียดรอบการอบรม</div>
        </div>
        
        <div class="bg-white rounded-b-lg shadow overflow-hidden pb-6 text-sm text-gray-800">
            
            {{-- ชื่อหลักสูตร --}}
            <div class="flex flex-col md:flex-row bg-white border-b border-gray-200">
                <div class="w-full md:w-[200px] p-3 md:text-right font-bold text-gray-600 bg-gray-50">
                    ชื่อหลักสูตร :
                </div>
                <div class="flex-1 p-3">
                    {{ $courseSession->course->course_name_th ?? '-' }}
                    @if($courseSession->course->course_name_en)
                        <div class="text-xs text-gray-500">({{ $courseSession->course->course_name_en }})</div>
                    @endif
                </div>
            </div>

            {{-- ชื่อวิทยากร --}}
            <div class="flex flex-col md:flex-row bg-white border-b border-gray-200">
                <div class="w-full md:w-[200px] p-3 md:text-right font-bold text-gray-600 bg-gray-50">
                    ชื่อวิทยากร :
                </div>
                <div class="flex-1 p-3">
                    {{ $courseSession->lecturer_name ?? '-' }}
                </div>
            </div>

            {{-- สถานที่ --}}
            <div class="flex flex-col md:flex-row bg-white border-b border-gray-200">
                <div class="w-full md:w-[200px] p-3 md:text-right font-bold text-gray-600 bg-gray-50">
                    สถานที่ :
                </div>
                <div class="flex-1 p-3">
                    @forelse($courseSession->locations as $location)
                        <div>{{ $location->room_name }} {{ $location->floor ? 'ชั้น ' . $location->floor : '' }}</div>
                    @empty
                        -
                    @endforelse
                </div>
            </div>

            {{-- ลิงก์อบรม --}}
            <div class="flex flex-col md:flex-row bg-white border-b border-gray-200">
                <div class="w-full md:w-[200px] p-3 md:text-right font-bold text-gray-600 bg-gray-50">
                    ลิ้งค์อบรม :
                </div>
                <div class="flex-1 p-3 text-blue-600">
                    @if($courseSession->online_link)
                        <a href="{{ $courseSession->online_link }}" target="_blank" class="hover:underline">{{ $courseSession->online_link }}</a>
                    @else
                        -
                    @endif
                </div>
            </div>

            {{-- วันที่เริ่มต้น - สิ้นสุด --}}
            @php
                // ฟังก์ชันแปลงวันที่เป็นภาษาไทย (ตัวอย่าง: 31-11-2568 13:00)
                function formatDateThai($date) {
                    if (!$date) return '-';
                    return \Carbon\Carbon::parse($date)->addYears(543)->translatedFormat('d-m-Y H:i');
                }
            @endphp

            <div class="flex flex-col md:flex-row bg-white border-b border-gray-200">
                <div class="w-full md:w-[200px] p-3 md:text-right font-bold text-gray-600 bg-gray-50">
                    วันที่เริ่มต้น :
                </div>
                <div class="flex-1 p-3">
                    {{ formatDateThai($courseSession->session_start_datetime) }}
                </div>
            </div>

            <div class="flex flex-col md:flex-row bg-white border-b border-gray-200">
                <div class="w-full md:w-[200px] p-3 md:text-right font-bold text-gray-600 bg-gray-50">
                    วันที่สิ้นสุด :
                </div>
                <div class="flex-1 p-3">
                    {{ formatDateThai($courseSession->session_end_datetime) }}
                </div>
            </div>

            {{-- วันที่เปิด-ปิด รับลงทะเบียน --}}
            <div class="flex flex-col md:flex-row bg-white border-b border-gray-200">
                <div class="w-full md:w-[200px] p-3 md:text-right font-bold text-gray-600 bg-gray-50">
                    วันที่เปิดลงทะเบียน :
                </div>
                <div class="flex-1 p-3">
                    {{ formatDateThai($courseSession->registration_start_datetime) }}
                </div>
            </div>

            <div class="flex flex-col md:flex-row bg-white border-b border-gray-200">
                <div class="w-full md:w-[200px] p-3 md:text-right font-bold text-gray-600 bg-gray-50">
                    วันที่ปิดลงทะเบียน :
                </div>
                <div class="flex-1 p-3">
                    {{ formatDateThai($courseSession->registration_end_datetime) }}
                </div>
            </div>

            {{-- จำนวนที่นั่ง --}}
            <div class="flex flex-col md:flex-row bg-white border-b border-gray-200">
                <div class="w-full md:w-[200px] p-3 md:text-right font-bold text-gray-600 bg-gray-50">
                    จำนวนที่นั่ง/เหลือ :
                </div>
                <div class="flex-1 p-3">
                    @php
                        // สมมติ logic คำนวณที่นั่งเหลือ (Total - Enrollments)
                        // ต้องมี relation enrollments ใน Controller
                        $usedSeats = $courseSession->enrollments->count() ?? 0;
                        $remaining = $courseSession->seats_total - $usedSeats;
                    @endphp
                    {{ $courseSession->seats_total }} / {{ $remaining }}
                </div>
            </div>

            {{-- การเช็คชื่อ --}}
            <div class="flex flex-col md:flex-row bg-white border-b border-gray-200">
                <div class="w-full md:w-[200px] p-3 md:text-right font-bold text-gray-600 bg-gray-50">
                    การเช็คชื่อ :
                </div>
                <div class="flex-1 p-3">
                    @if($courseSession->attendance_check)
                        <span class="text-green-600 font-bold flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            เช็คชื่อ
                        </span>
                    @else
                        <span class="text-gray-500">ไม่เช็คชื่อ</span>
                    @endif
                </div>
            </div>

            {{-- จำนวนครั้งที่เช็คชื่อ --}}
            <div class="flex flex-col md:flex-row bg-white">
                <div class="w-full md:w-[200px] p-3 md:text-right font-bold text-gray-600 bg-gray-50">
                    จำนวนครั้งที่เช็คชื่อ :
                </div>
                <div class="flex-1 p-3">
                    {{-- ดึงจาก Database ถ้ามี หรือใช้ Placeholder --}}
                    {{-- สมมติใช้ relation sessionCheckPoints หรือ field ใหม่ --}}
                    3 {{-- Placeholder ตาม PDF (เนื่องจากยังไม่มี field นี้ใน DB ที่แน่นอน) --}}
                </div>
            </div>

        </div>
    </div>
</div>
@endsection