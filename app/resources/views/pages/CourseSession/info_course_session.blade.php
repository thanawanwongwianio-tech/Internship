@extends('layouts.main')

@php
    function formatDateTimeThai($date)
    {
        if (!$date) {
            return ['date' => '-', 'time' => '-'];
        }

        // แปลงเป็น Carbon object และตั้งค่าภาษาไทย
        $carbonDate = \Carbon\Carbon::parse($date)->locale('th');
        $carbonDate->addYears(543);

        return [
            'date' => $carbonDate->translatedFormat('d F Y'),
            'time' => $carbonDate->translatedFormat('H:i น.'),
        ];
    }
    $booked = $courseSession->enrollments->where('registration_status', 1)->count();

    $total = $courseSession->seats_total;
@endphp

@section('content')
    <div id="content-header"
        class="bg-gray-900 px-4 py-3 shadow-md transition-all duration-300 flex-shrink-0 mt-4">
        <div class="text-md font-medium text-white">
            <span class="text-gray-400">การจัดการ / </span>
            <a href="{{ route('course-session.index') }}" class="text-gray-400 hover:text-white transition">การอบรม / </a>
            <a href="{{ route('course-session.show', $courseSession->course_session_id) }}"
                class="text-white hover:text-white transition">รายละเอียดการอบรม</a>
        </div>
    </div>

    <div class="px-4 lg:px-6 pb-8">
        <div class="flex flex-col md:flex-row items-center justify-between gap-4 mb-4 mt-6">
            <a href="{{ route('course-session.index') }}"
                class="flex items-center gap-2 bg-white border border-red-500 text-red-500 hover:bg-red-50 font-medium rounded-lg text-sm px-4 py-2 transition shadow-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18">
                    </path>
                </svg>
                ย้อนกลับ
            </a>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('course-session.edit', $courseSession->course_session_id) }}"
                    class="flex items-center gap-2 bg-white border border-blue-500 text-blue-500 hover:bg-blue-50 font-medium rounded-lg text-sm px-4 py-2 transition shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                        </path>
                    </svg>
                    แก้ไขรอบการอบรม
                </a>

                <a href="{{ route('course-session.participants', $courseSession->course_session_id) }}"
                    class="flex items-center gap-2 bg-white border border-blue-500 text-blue-500 hover:bg-blue-50 font-medium rounded-lg text-sm px-4 py-2 transition shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                        </path>
                    </svg>
                    จัดการรายชื่อผู้เข้าร่วม
                </a>

                <a href="{{ route('course-session.attendance-check', $courseSession->course_session_id) }}"
                    class="flex items-center gap-2 bg-white border border-blue-500 text-blue-500 hover:bg-blue-50 font-medium rounded-lg text-sm px-4 py-2 transition shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                        <circle cx="8.5" cy="7" r="4" stroke-width="2" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 11l2 2 4-4" />
                    </svg>
                    เช็คชื่อผู้เข้าอบรม
                </a>

                <a href="{{ route('course-session.completion-approval', $courseSession->course_session_id) }}"
                    class="flex items-center gap-2 bg-white border border-blue-500 text-blue-500 hover:bg-blue-50 font-medium rounded-lg text-sm px-4 py-2 transition shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2" stroke-width="2">
                        </rect>
                        <path d="M9 12l2 2 4-4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                    จัดการผลการอบรม
                </a>

                <a href="{{ route('course-session.certificate-approval', $courseSession->course_session_id) }}"
                    class="flex items-center gap-2 bg-white border border-blue-500 text-blue-500 hover:bg-blue-50 font-medium rounded-lg text-sm px-4 py-2 transition shadow-sm">
                    <svg class="w-6 h-6" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m8.032 12 1.984 1.984 4.96-4.96m4.55 5.272.893-.893a1.984 1.984 0 0 0 0-2.806l-.893-.893a1.984 1.984 0 0 1-.581-1.403V7.04a1.984 1.984 0 0 0-1.984-1.984h-1.262a1.983 1.983 0 0 1-1.403-.581l-.893-.893a1.984 1.984 0 0 0-2.806 0l-.893.893a1.984 1.984 0 0 1-1.403.581H7.04A1.984 1.984 0 0 0 5.055 7.04v1.262c0 .527-.209 1.031-.581 1.403l-.893.893a1.984 1.984 0 0 0 0 2.806l.893.893c.372.372.581.876.581 1.403v1.262a1.984 1.984 0 0 0 1.984 1.984h1.262c.527 0 1.031.209 1.403.581l.893.893a1.984 1.984 0 0 0 2.806 0l.893-.893a1.985 1.985 0 0 1 1.403-.581h1.262a1.984 1.984 0 0 0 1.984-1.984V15.7c0-.527.209-1.031.581-1.403Z"/>
                    </svg>
                    อนุมัติวุฒิบัตร
                </a>
            </div>
        </div>

        <div class="bg-gray-200 p-6 rounded-lg">
            <div class="mb-4">
                <h2 class="text-xl font-medium text-gray-800">รายละเอียดรอบการอบรม</h2>
            </div>

            <div class="bg-white rounded-lg shadow-sm border border-gray-200 text-sm text-gray-800 overflow-hidden">
                @if ($courseSession->image_path)
                    <div class="mb-6 flex justify-center">
                        <img src="{{ asset('storage/' . $courseSession->image_path) }}" alt="รูปภาพรอบการอบรม"
                            class="max-w-full h-auto max-h-[300px] object-cover rounded-lg shadow-md border">
                    </div>
                @endif

                <div class="flex border-b border-gray-200 min-h-[50px] bg-white">
                    <div
                        class="w-1/3 md:w-[200px] p-3 text-right font-bold text-gray-700 border-r border-gray-200 flex items-center justify-end">
                        ชื่อหลักสูตร :
                    </div>
                    <div class="flex-1 p-3 flex items-center text-gray-900 font-medium">
                        {{ $courseSession->course->course_name_th ?? '-' }}
                        @if (!empty($courseSession->course->course_name_en))
                            <span class="text-gray-500 ml-1">({{ $courseSession->course->course_name_en }})</span>
                        @endif
                    </div>
                </div>

                <div class="flex border-b border-gray-200 min-h-[50px] bg-gray-50">
                    <div
                        class="w-1/3 md:w-[200px] p-3 text-right font-bold text-gray-700 border-r border-gray-200 flex items-center justify-end">
                        ชื่อวิทยากร :
                    </div>
                    <div class="flex-1 p-3 flex items-center text-gray-900">
                        {{ $courseSession->lecturer_name ?? '-' }}
                    </div>
                </div>

                <div class="flex flex-col md:flex-row border-b border-gray-200 min-h-[50px] bg-white">
                    <div class="flex-1 flex">
                        <div
                            class="w-1/3 md:w-[200px] p-3 text-right font-bold text-gray-700 border-r border-gray-200 flex items-center justify-end">
                            สถานที่ :
                        </div>
                        <div class="flex-1 p-3 flex items-center gap-1">
                            <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                                </path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            @forelse($courseSession->locations as $location)
                                <span>{{ $location->room_name }}
                                    {{ $location->floor ? 'ชั้น ' . $location->floor : '' }}</span>
                            @empty
                                -
                            @endforelse
                        </div>
                    </div>
                    <div class="flex-1 flex">
                        <div
                            class="w-1/3 md:w-[150px] p-3 text-right font-bold text-gray-700 border-r border-gray-200 flex items-center justify-end">
                            ลิ้งค์อบรม :
                        </div>
                        <div class="flex-1 p-3 flex items-center">
                            @if ($courseSession->online_link)
                                <a href="{{ $courseSession->online_link }}" target="_blank"
                                    class="text-blue-600 hover:underline truncate">{{ $courseSession->online_link }}</a>
                            @else
                            @endif
                        </div>
                    </div>
                </div>

                <div class="flex flex-col md:flex-row border-b border-gray-200 min-h-[50px] bg-gray-50">
                    <div class="flex-1 flex">
                        <div
                            class="w-1/3 md:w-[200px] p-3 text-right font-bold text-gray-700 border-r border-gray-200 flex items-center justify-end">
                            วันที่เริ่มต้น :
                        </div>
                        <div class="flex-1 p-3 flex items-center gap-2">
                            <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                </path>
                            </svg>
                            @php
                                $start = formatDateTimeThai($courseSession->session_start_datetime);
                            @endphp
                            {{ $start['date'] }}
                            <span class="ml-2">{{ $start['time'] }}</span>
                        </div>
                    </div>
                    <div class="flex-1 flex ">
                        <div
                            class="w-1/3 md:w-[150px] p-3 text-right font-bold text-gray-700 border-r border-gray-200 flex items-center justify-end">
                            วันที่สิ้นสุด :
                        </div>
                        <div class="flex-1 p-3 flex items-center gap-2">
                            <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                </path>
                            </svg>
                            @php
                                $end = formatDateTimeThai($courseSession->session_end_datetime);
                            @endphp
                            {{ $end['date'] }}
                            <span class="ml-2">{{ $end['time'] }}</span>
                        </div>
                    </div>
                </div>

                <div class="flex flex-col md:flex-row border-b border-gray-200 min-h-[50px] bg-white">
                    <div class="flex-1 flex">
                        <div
                            class="w-1/3 md:w-[200px] p-3 text-right font-bold text-gray-700 border-r border-gray-200 flex items-center justify-end">
                            วันที่เปิดลงทะเบียน :
                        </div>
                        <div class="flex-1 p-3 flex items-center gap-2">
                            <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                </path>
                            </svg>
                            @php
                                $regis_start = formatDateTimeThai($courseSession->registration_start_datetime);
                            @endphp
                            {{ $regis_start['date'] }}
                            <span class="ml-2">{{ $regis_start['time'] }}</span>
                        </div>
                    </div>
                    <div class="flex-1 flex">
                        <div
                            class="w-1/3 md:w-[150px] p-3 text-right font-bold text-gray-700 border-r border-gray-200 flex items-center justify-end">
                            วันที่ปิดลงทะเบียน :
                        </div>
                        <div class="flex-1 p-3 flex items-center gap-2">
                            <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                </path>
                            </svg>
                            @php
                                $regis_end = formatDateTimeThai($courseSession->registration_end_datetime);
                            @endphp
                            {{ $regis_end['date'] }}
                            <span class="ml-2">{{ $regis_end['time'] }}</span>
                        </div>
                    </div>
                </div>

                <div class="flex flex-col md:flex-row border-b border-gray-200 min-h-[50px] bg-gray-50">
                    <div class="flex-1 flex">
                        <div
                            class="w-1/3 md:w-[200px] p-3 text-right font-bold text-gray-700 border-r border-gray-200 flex items-center justify-end">
                            จำนวนที่นั่ง (จองแล้ว/ทั้งหมด) :
                        </div>
                        <div class="flex-1 p-3 flex items-center">
                            @php
                                $usedSeats = $courseSession->enrollments->where('registration_status', '1')->count();
                                $remaining = $courseSession->seats_total - $usedSeats;
                            @endphp
                            {{ $usedSeats }} / {{ $courseSession->seats_total ?? '-' }}
                        </div>
                    </div>
                    <div class="flex-1 flex">
                        <div
                            class="w-1/3 md:w-[150px] p-3 text-right font-bold text-gray-700 border-r border-gray-200 flex items-center justify-end">
                            โค้ดสำหรับแบบประเมิน :
                        </div>
                        <div class="flex-1 p-3 flex items-center">
                            @if ($courseSession->uuid)
                                <a id="uuid" onclick="copyUuid('{{ $courseSession->uuid }}')"
                                    title="คลิกเพื่อคัดลอก UUID"
                                    class="cursor-pointer inline-flex items-center gap-1
           text-blue-600 hover:text-blue-800 hover:underline
           font-mono">
                                    {{ $courseSession->uuid }}
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 opacity-70" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 16h8M8 12h8m-2-8H6a2 2 0 00-2 2v12a2 2 0 002 2h12a2 2 0 002-2V8l-6-6z" />
                                    </svg>
                                </a>
                            @else
                                {{ '-' }}
                            @endif
                        </div>
                    </div>
                </div>

                <div class="flex flex-col md:flex-row min-h-[50px] bg-white">
                    <div class="flex-1 flex">
                        <div
                            class="w-1/3 md:w-[200px] p-3 text-right font-bold text-gray-700 border-r border-gray-200 flex items-center justify-end">
                            การเช็คชื่อ :
                        </div>
                        <div class="flex-1 p-3 flex items-center">
                            @if ($courseSession->attendance_check)
                                <span class="text-gray-900">เช็คชื่อ</span>
                            @else
                                <span class="text-gray-500">ไม่เช็คชื่อ</span>
                            @endif
                        </div>
                    </div>
                    <div class="flex-1 flex">
                        <div
                            class="w-1/3 md:w-[150px] p-3 text-right font-bold text-gray-700 border-r border-gray-200 flex items-center justify-end">
                            จํานวนครั้งที่เช็คชื่อ :
                        </div>
                        <div class="flex-1 p-3 flex items-center">
                            {{ $courseSession->check_num ?? '-' }}
                        </div>
                    </div>
                </div>

            </div>

            {{-- Switch AJAX --}}
            <div class="mt-4 flex items-center">
                <label class="inline-flex items-center cursor-pointer">
                    <input type="checkbox" id="statusSwitch" class="sr-only peer" onchange="updateStatus(this)"
                        {{ $courseSession->session_status === 'open' ? 'checked' : '' }}>
                    <div
                        class="relative w-9 h-5 bg-gray-200 rounded-full peer dark:bg-gray-700
                                                    peer-checked:after:translate-x-[100%] after:content-[''] after:absolute
                                                    after:top-[2px] after:left-[2px] after:bg-white after:rounded-full
                                                    after:h-4 after:w-4 after:transition-all peer-checked:bg-green-600">
                    </div>
                    <span id="statusLabel" class="ms-3 text-base font-medium text-gray-800">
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

        function copyUuid(uuid) {
            if (!uuid) return;

            navigator.clipboard.writeText(uuid).then(() => {
                alert('คัดลอก UUID แล้ว');
            });
        }
    </script>
@endsection
