@extends('layouts.main')

@section('content')
<div id="content-header"
    class="bg-gray-900 px-4 py-3 shadow-md transition-all duration-300 flex-shrink-0 mt-4">
    <div class="text-md font-medium text-white">
        <span class="text-gray-400">การจัดการ / </span>
        <a href="{{ route('course-session.index') }}" class="text-gray-400 hover:text-white transition">รอบการอบรม / </a>
        <a href="{{ route('course-session.show', $session->course_session_id) }}" class="text-gray-400 hover:text-white transition">รายละเอียดรอบการอบรม / </a>
        <span class="text-white">เช็คชื่อ</span>
    </div>
</div>

<div class="px-4 lg:px-6">
    <div class="flex flex-col md:flex-row items-center justify-between gap-4 mb-4 mt-4">
        <a href="{{ route('course-session.show', $session->course_session_id) }}" 
            class="flex items-center gap-2 bg-white border border-red-500 text-red-500 hover:bg-red-50 font-medium rounded-lg text-sm px-4 py-2 transition shadow-sm">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            ย้อนกลับ
        </a>

        <div class="flex flex-wrap items-center gap-2">
            <a href="#" class="flex items-center gap-2 bg-white border border-blue-500 text-blue-500 hover:bg-blue-50 font-medium rounded-lg text-sm px-4 py-2 transition shadow-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                สร้างจุดเช็คชื่อ
            </a>

            <a href="#" class="flex items-center gap-2 bg-white border border-blue-500 text-blue-500 hover:bg-blue-50 font-medium rounded-lg text-sm px-4 py-2 transition shadow-sm">
                <svg class="w-6 h-6 text-blue-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 17h6m-3 3v-6M4.857 4h4.286c.473 0 .857.384.857.857v4.286a.857.857 0 0 1-.857.857H4.857A.857.857 0 0 1 4 9.143V4.857C4 4.384 4.384 4 4.857 4Zm10 0h4.286c.473 0 .857.384.857.857v4.286a.857.857 0 0 1-.857.857h-4.286A.857.857 0 0 1 14 9.143V4.857c0-.473.384-.857.857-.857Zm-10 10h4.286c.473 0 .857.384.857.857v4.286a.857.857 0 0 1-.857.857H4.857A.857.857 0 0 1 4 19.143v-4.286c0-.473.384-.857.857-.857Z"/>
                </svg>
                สร้าง QR โค้ดเช็คชื่อ
            </a>
            <a href="#" class="flex items-center gap-2 bg-white border border-blue-500 text-blue-500 hover:bg-blue-50 font-medium rounded-lg text-sm px-4 py-2 transition shadow-sm">
                <svg class="w-6 h-6 text-blue-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linejoin="round" stroke-width="2" d="M4 4h6v6H4V4Zm10 10h6v6h-6v-6Zm0-10h6v6h-6V4Zm-4 10h.01v.01H10V14Zm0 4h.01v.01H10V18Zm-3 2h.01v.01H7V20Zm0-4h.01v.01H7V16Zm-3 2h.01v.01H4V18Zm0-4h.01v.01H4V14Z"/>
                    <path stroke="currentColor" stroke-linejoin="round" stroke-width="2" d="M7 7h.01v.01H7V7Zm10 10h.01v.01H17V17Z"/>
                </svg>
                ดู QR โค้ดเช็คชื่อ
            </a>
        </div>
    </div>

    <div class="px-4 py-3 mb-4 bg-white rounded-lg shadow-md flex items-center justify-between">
        <h2 class="text-gray-800 text-lg font-bold hidden md:block">เช็คชื่อ</h2>
    </div>

    <div class="bg-white rounded-lg shadow-md">            
        <div class="overflow-x-auto shadow-md sm:rounded-lg">
            <table class="w-full text-sm text-left text-gray-500">
                <thead class="text-sm text-body bg-yellow-300 border-b border-default-medium">
                    <tr>
                        <th class="p-4 w-10 text-center">#</th>
                        <th class="px-6 py-3">รายชื่อผู้เข้าร่วมการอบรม</th>
                        <th class="px-6 py-3 text-center">ความคืบหน้า</th>
                        <th class="px-6 py-3 text-right">การจัดการ</th>
                    </tr>
                </thead>

                @forelse($session->enrollments as $enrollment)
                    <tbody x-data="{ expanded: false, checkedCount: {{ $enrollment->attendances->count() }} }" class="border-b border-gray-200">
                        {{-- 1. แถวข้อมูลหลัก --}}
                        <tr class="hover:bg-gray-50 transition-colors bg-white">
                            <td class="p-4 text-center">
                                <button @click="expanded = !expanded" type="button" class="focus:outline-none p-1">
                                    <svg class="w-5 h-5 text-gray-400 transition-transform duration-200" 
                                        :class="expanded ? 'rotate-180' : ''" 
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </button>
                            </td>
                            <td class="px-6 py-4 font-medium text-gray-900">
                                <div class="flex flex-col">
                                    <span class="text-sm">{{ $enrollment->user->information->title->title_name ?? '' }} {{ $enrollment->user->information->firstname }} {{ $enrollment->user->information->lastname }}</span>
                                    <span class="text-[10px] text-gray-500">{{ $enrollment->username }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="bg-blue-100 text-blue-800 text-[14px] font-semibold px-2 py-0.5 rounded-full">
                                    เช็คแล้ว <span x-text="checkedCount"></span> / {{ $session->checkPoints->count() }} ครั้ง
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <button @click="expanded = !expanded" type="button" class="text-blue-600 hover:text-blue-900 text-base font-bold underline">
                                    จัดการเช็คชื่อ
                                </button>
                            </td>
                        </tr>

                        {{-- 2. แถวขยาย --}}
                        <tr x-show="expanded" x-cloak x-transition class="bg-gray-50 border-t border-gray-100">
                            <td colspan="4" class="p-4">
                                <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                                    @forelse($session->checkPoints as $cp)
                                        @php
                                            $attendance = $enrollment->attendances->where('check_point_id', $cp->check_point_id)->first();
                                        @endphp
                                        
                                        <div class="relative p-3 bg-white border rounded-lg shadow-sm flex flex-col justify-between h-24">
                                            <div class="flex justify-between items-start">
                                                <h4 class="text-[12px] font-bold text-gray-400 uppercase">ครั้งที่ {{ $cp->sequence_number }}</h4>
                                                @if($attendance)
                                                    <span class="text-green-500">
                                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                                                    </span>
                                                @endif
                                            </div>

                                            @if($attendance)
                                                <div class="mt-1 text-[14px] text-gray-600 leading-tight">
                                                    <p>เวลา: <span class="font-bold">{{ \Carbon\Carbon::parse($attendance->timestamp)->format('H:i:s') }}</span></p>
                                                    <p class="text-green-600 font-bold">สถานะ: {{ $attendance->check_status }}</p>
                                                </div>
                                            @else
                                                <button type="button" 
                                                        onclick="submitAttendance(this, {{ $enrollment->enrollment_id }}, {{ $cp->check_point_id }})"
                                                        class="mt-2 w-full bg-blue-600 text-white text-[12px] py-1 rounded hover:bg-blue-700 transition shadow-sm font-bold">
                                                    เช็คชื่อ
                                                </button>
                                            @endif
                                        </div>
                                    @empty
                                        <div class="col-span-4 text-center text-gray-500">
                                            ยังไม่มีจุดเช็คชื่อในรอบการอบรมนี้
                                        </div>
                                    @endforelse
                                </div>
                            </td>
                        </tr>
                    </tbody>
                @empty
                    <tbody>
                        <tr>
                            <td colspan="4" class="px-6 py-4 text-center text-gray-500">
                                ไม่มีผู้เข้าร่วมการอบรมในรอบนี้
                            </td>
                        </tr>
                    </tbody>
                @endforelse
            </table>
        </div>
    </div>
</div>
<script>
function submitAttendance(button, enrollmentId, checkPointId) {
    const originalContent = button.innerHTML;
    button.disabled = true;
    button.innerHTML = '<span class="animate-pulse">กำลังบันทึก...</span>';

    fetch("{{ route('attendance.mark') }}", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: JSON.stringify({
            enrollment_id: enrollmentId,
            check_point_id: checkPointId
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // 1. เปลี่ยนปุ่มเป็นสถานะเช็คแล้ว
            const container = button.parentElement;
            container.innerHTML = `
                <div class="flex flex-col items-center text-green-600 animate-bounce">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                    <span class="text-[10px] font-bold">${data.attendance.timestamp}</span>
                </div>
            `;

            // 2. อัปเดต Progress ใน Alpine.js ทันที
            // หา element ที่มี x-data (คือ tbody) แล้วเข้าถึงตัวแปร checkedCount
            const alpineRoot = container.closest('[x-data]');
            if (alpineRoot && alpineRoot.__x) {
                alpineRoot.__x.$data.checkedCount = data.current_count;
            } else if (window.Alpine) {
                // สำหรับ Alpine v3
                Alpine.$data(alpineRoot).checkedCount = data.current_count;
            }
        } else {
            alert(data.message);
            button.disabled = false;
            button.innerHTML = originalContent;
        }
    })
    .catch(error => {
        console.error("Error:", error);
        alert("ไม่สามารถเชื่อมต่อกับ Server ได้");
        button.disabled = false;
        button.innerHTML = originalContent;
    });
}
</script>
@endsection