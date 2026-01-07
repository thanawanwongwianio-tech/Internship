@extends('layouts.main')

@section('content')
    <div id="content-header" class="bg-gray-900 px-4 py-3 shadow-md transition-all duration-300 flex-shrink-0 mt-4">
        <div class="text-md font-medium text-white">
            <span class="text-gray-400">การจัดการ / </span>
            <a href="{{ route('course-session.index') }}" class="text-gray-400 hover:text-white transition">รอบการอบรม /
            </a>
            <a href="{{ route('course-session.show', $session->course_session_id) }}"
                class="text-gray-400 hover:text-white transition">รายละเอียดรอบการอบรม / </a>
            <span class="text-white">เช็คชื่อ</span>
        </div>
    </div>

    <div class="px-4 lg:px-6">
        <div class="flex flex-col md:flex-row items-center justify-between gap-4 mb-4 mt-4">
            <a href="{{ route('course-session.show', $session->course_session_id) }}"
                class="flex items-center gap-2 bg-white border border-red-500 text-red-500 hover:bg-red-50 font-medium rounded-lg text-sm px-4 py-2 transition shadow-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18">
                    </path>
                </svg>
                ย้อนกลับ
            </a>

            <div class="flex flex-wrap items-center gap-2">
                {{-- <button data-modal-toggle="create-checkpoint-modal"
                    class="flex items-center gap-2 bg-white border border-blue-500 text-blue-500 hover:bg-blue-50 font-medium rounded-lg text-sm px-4 py-2 transition shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                        </path>
                    </svg>
                    สร้างจุดเช็คชื่อ
                </button> --}}

                <button type="button" data-modal-target="create-qr-modal" data-modal-toggle="create-qr-modal"
                    class="flex items-center gap-2 bg-white border border-blue-500 text-blue-500 hover:bg-blue-50 font-medium rounded-lg text-sm px-4 py-2 transition shadow-sm">
                    <svg class="w-6 h-6 text-blue-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24"
                        height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M14 17h6m-3 3v-6M4.857 4h4.286c.473 0 .857.384.857.857v4.286a.857.857 0 0 1-.857.857H4.857A.857.857 0 0 1 4 9.143V4.857C4 4.384 4.384 4 4.857 4Zm10 0h4.286c.473 0 .857.384.857.857v4.286a.857.857 0 0 1-.857.857h-4.286A.857.857 0 0 1 14 9.143V4.857c0-.473.384-.857.857-.857Zm-10 10h4.286c.473 0 .857.384.857.857v4.286a.857.857 0 0 1-.857.857H4.857A.857.857 0 0 1 4 19.143v-4.286c0-.473.384-.857.857-.857Z" />
                    </svg>
                    สร้าง QR โค้ดเช็คชื่อ
                </button>
                <a href="#"
                    class="flex items-center gap-2 bg-white border border-blue-500 text-blue-500 hover:bg-blue-50 font-medium rounded-lg text-sm px-4 py-2 transition shadow-sm">
                    <svg class="w-6 h-6 text-blue-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24"
                        height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linejoin="round" stroke-width="2"
                            d="M4 4h6v6H4V4Zm10 10h6v6h-6v-6Zm0-10h6v6h-6V4Zm-4 10h.01v.01H10V14Zm0 4h.01v.01H10V18Zm-3 2h.01v.01H7V20Zm0-4h.01v.01H7V16Zm-3 2h.01v.01H4V18Zm0-4h.01v.01H4V14Z" />
                        <path stroke="currentColor" stroke-linejoin="round" stroke-width="2"
                            d="M7 7h.01v.01H7V7Zm10 10h.01v.01H17V17Z" />
                    </svg>
                    ดู QR โค้ดเช็คชื่อ
                </a>
            </div>
        </div>

        <div class="px-4 py-3 mb-4 bg-white rounded-lg shadow-md flex items-center justify-between">
            <h2 class="text-gray-800 text-lg font-bold hidden md:block">เช็คชื่อผู้เข้าอบรม หลักสูตร
                {{ $session->course->course_name_th }}
            </h2>
        </div>

        <!-- Livewire Component: ตารางเช็คชื่อ -->
        <div>
            <livewire:attendance-table :courseSessionId="$session->course_session_id" />
        </div>

        @include('components.Attendance.create-qr-modal', ['courseSessionId' => $session->course_session_id])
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