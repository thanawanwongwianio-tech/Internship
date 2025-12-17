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
    <div class="flex flex-wrap items-center justify-end gap-2 mb-4">
        <a href="{{ route('course-session.index') }}" class="flex items-center gap-1 bg-gray-400 hover:bg-gray-500 text-white font-medium rounded-lg text-sm px-4 py-2 shadow-md transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            ย้อนกลับ
        </a>

        <a href="#" class="flex items-center gap-1 bg-yellow-300 hover:bg-yellow-400 text-gray-900 font-bold rounded-lg text-sm px-4 py-2 shadow-md transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
            แก้ไขรอบการอบรม
        </a>

        <a href="#" class="flex items-center gap-1 bg-blue-500 hover:bg-blue-600 text-white font-medium rounded-lg text-sm px-4 py-2 shadow-md transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
            จัดการรายชื่อผู้เข้าร่วม
        </a>

        <a href="#" class="flex items-center gap-1 bg-blue-500 hover:bg-blue-600 text-white font-medium rounded-lg text-sm px-4 py-2 shadow-md transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            เช็คชื่อผู้เข้าอบรม
        </a>

        <a href="#" class="flex items-center gap-1 bg-green-500 hover:bg-green-600 text-white font-medium rounded-lg text-sm px-4 py-2 shadow-md transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path></svg>
            อนุมัติวุฒิบัตร
        </a>
    </div>

    <div class="bg-gray-200 p-8 rounded-lg mt-1"> 
        <div class="border-b px-1 -mt-3 mb-4 flex justify-between items-end">
            <div class="text-xl font-semibold text-gray-800">รายละเอียดรอบการอบรม</div>
        </div>
        
        <div class="bg-white rounded-b-lg shadow overflow-hidden pb-6 text-sm text-gray-800 border border-gray-200">
            
            <div class="flex flex-col md:flex-row bg-white border-b border-gray-200">
                <div class="w-full md:w-[200px] p-3 md:text-right font-bold text-gray-600 bg-gray-50 border-r border-gray-200 flex items-center justify-start md:justify-end">
                    ชื่อหลักสูตร :
                </div>
                <div class="flex-1 p-3 flex items-center font-medium">
                    {{ $courseSession->course->course_name_th ?? '-' }}
                    @if(!empty($courseSession->course->course_name_en))
                        <span class="text-gray-500 ml-1">({{ $courseSession->course->course_name_en }})</span>
                    @endif
                </div>
            </div>

            <div class="flex flex-col md:flex-row bg-white border-b border-gray-200">
                <div class="w-full md:w-[200px] p-3 md:text-right font-bold text-gray-600 bg-gray-50 border-r border-gray-200 flex items-center justify-start md:justify-end">
                    ชื่อวิทยากร :
                </div>
                <div class="flex-1 p-3 flex items-center">
                    {{ $courseSession->lecturer_name ?? '-' }}
                </div>
            </div>

            <div class="flex flex-col md:flex-row bg-white border-b border-gray-200">
                <div class="w-full md:w-[200px] p-3 md:text-right font-bold text-gray-600 bg-gray-50 border-r border-gray-200 flex items-center justify-start md:justify-end">
                    สถานที่ :
                </div>
                <div class="flex-1 p-3 flex items-center">
                    @forelse($courseSession->locations as $location)
                        <span>{{ $location->room_name }} {{ $location->floor ? 'ชั้น ' . $location->floor : '' }}</span><br>
                    @empty
                        -
                    @endforelse
                </div>
            </div>

            <div class="flex flex-col md:flex-row bg-white border-b border-gray-200">
                <div class="w-full md:w-[200px] p-3 md:text-right font-bold text-gray-600 bg-gray-50 border-r border-gray-200 flex items-center justify-start md:justify-end">
                    ลิ้งค์อบรม :
                </div>
                <div class="flex-1 p-3 flex items-center text-blue-600">
                    @if($courseSession->online_link)
                        <a href="{{ $courseSession->online_link }}" target="_blank" class="hover:underline">{{ $courseSession->online_link }}</a>
                    @else
                        -
                    @endif
                </div>
            </div>

            @php
                function formatDateThai($date) {
                    if (!$date) return '-';
                    return \Carbon\Carbon::parse($date)->addYears(543)->translatedFormat('d-m-Y H:i');
                }
            @endphp

            <div class="flex flex-col md:flex-row bg-white border-b border-gray-200">
                <div class="w-full md:w-[200px] p-3 md:text-right font-bold text-gray-600 bg-gray-50 border-r border-gray-200 flex items-center justify-start md:justify-end">
                    วันที่เริ่มต้น :
                </div>
                <div class="flex-1 p-3 flex items-center">
                    {{ formatDateThai($courseSession->session_start_datetime) }}
                </div>
            </div>

            <div class="flex flex-col md:flex-row bg-white border-b border-gray-200">
                <div class="w-full md:w-[200px] p-3 md:text-right font-bold text-gray-600 bg-gray-50 border-r border-gray-200 flex items-center justify-start md:justify-end">
                    วันที่สิ้นสุด :
                </div>
                <div class="flex-1 p-3 flex items-center">
                    {{ formatDateThai($courseSession->session_end_datetime) }}
                </div>
            </div>

            <div class="flex flex-col md:flex-row bg-white border-b border-gray-200">
                <div class="w-full md:w-[200px] p-3 md:text-right font-bold text-gray-600 bg-gray-50 border-r border-gray-200 flex items-center justify-start md:justify-end">
                    วันที่เปิดลงทะเบียน :
                </div>
                <div class="flex-1 p-3 flex items-center">
                    {{ formatDateThai($courseSession->registration_start_datetime) }}
                </div>
            </div>

            <div class="flex flex-col md:flex-row bg-white border-b border-gray-200">
                <div class="w-full md:w-[200px] p-3 md:text-right font-bold text-gray-600 bg-gray-50 border-r border-gray-200 flex items-center justify-start md:justify-end">
                    วันที่ปิดลงทะเบียน :
                </div>
                <div class="flex-1 p-3 flex items-center">
                    {{ formatDateThai($courseSession->registration_end_datetime) }}
                </div>
            </div>

            <div class="flex flex-col md:flex-row bg-white border-b border-gray-200">
                <div class="w-full md:w-[200px] p-3 md:text-right font-bold text-gray-600 bg-gray-50 border-r border-gray-200 flex items-center justify-start md:justify-end">
                    จํานวนที่นั่ง/เหลือ :
                </div>
                <div class="flex-1 p-3 flex items-center">
                    @php
                        // ใช้ Relation enrollments ใน Model
                        $usedSeats = $courseSession->enrollments->count(); 
                        $remaining = $courseSession->seats_total - $usedSeats;
                    @endphp
                    {{ $courseSession->seats_total }} / {{ $remaining }}
                </div>
            </div>

            <div class="flex flex-col md:flex-row bg-white border-b border-gray-200">
                <div class="w-full md:w-[200px] p-3 md:text-right font-bold text-gray-600 bg-gray-50 border-r border-gray-200 flex items-center justify-start md:justify-end">
                    การเช็คชื่อ :
                </div>
                <div class="flex-1 p-3 flex items-center">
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

            <div class="flex flex-col md:flex-row bg-white">
                <div class="w-full md:w-[200px] p-3 md:text-right font-bold text-gray-600 bg-gray-50 border-r border-gray-200 flex items-center justify-start md:justify-end">
                    จํานวนครั้งที่เช็คชื่อ :
                </div>
                <div class="flex-1 p-3 flex items-center">
                    3 {{-- Placeholder ยังไม่มี field ใน DB --}}
                </div>
            </div>

        </div>

        <div class="mt-4">
            <label class="inline-flex items-center cursor-pointer">
                <input type="checkbox" id="statusSwitch" class="sr-only peer" 
                    onchange="updateStatus(this)"
                    {{ $courseSession->session_status === 'open' ? 'checked' : '' }}>
                
                <div class="relative w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-green-600"></div>
                
                <span id="statusLabel" class="ms-3 text-base font-medium text-gray-900">
                    {{ $courseSession->session_status === 'open' ? 'เปิดรับลงทะเบียน' : 'ปิดรับลงทะเบียน' }}
                </span>
            </label>
        </div>

    </div>
</div>

<script>
    function updateStatus(checkbox) {
        const label = document.getElementById('statusLabel');
        const isChecked = checkbox.checked;
        
        label.textContent = isChecked ? 'เปิดรับลงทะเบียน' : 'ปิดรับลงทะเบียน';

        fetch("{{ route('course-session.toggle-status', $courseSession->course_session_id) }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify({
                status: isChecked //  true/false 
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                console.log("Status updated to: " + data.new_status);
            } else {
                alert("เกิดข้อผิดพลาดในการบันทึกสถานะ");
                checkbox.checked = !isChecked;
                label.textContent = !isChecked ? 'เปิดรับลงทะเบียน' : 'ปิดรับลงทะเบียน';
            }
        })
        .catch(error => {
            console.error("Error:", error);
            alert("เชื่อมต่อ Server ไม่ได้");
            checkbox.checked = !isChecked;
            label.textContent = !isChecked ? 'เปิดรับลงทะเบียน' : 'ปิดรับลงทะเบียน';
        });
    }
</script>
@endsection